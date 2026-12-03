<?php
/**
 * Everwell Nursing Tutor: one-time web installer for hosting without a terminal.
 *
 * 1. Fill in .env (database, mail, Stripe, ADMIN_EMAIL, ADMIN_PASSWORD) and set
 *    INSTALL_TOKEN to a long random string.
 * 2. Open https://your-domain/install.php, enter the token and press Install.
 * It generates APP_KEY, creates the database tables, loads the catalog and the
 * admin login, then locks itself and deletes this file.
 */

declare(strict_types=1);

// Find the Laravel app folder (the one holding artisan, .env, vendor/ and storage/).
// Works whether everwell-app sits next to the web root, inside it, or is the parent.
$appCandidates = [__DIR__.'/../everwell-app', __DIR__.'/everwell-app', __DIR__.'/..'];
$appPath = null;
foreach ($appCandidates as $candidate) {
    if (is_file($candidate.'/artisan') && is_dir($candidate.'/bootstrap')) {
        $appPath = realpath($candidate);
        break;
    }
}
if ($appPath === null) {
    http_response_code(500);
    $looked = implode('<br>', array_map(fn ($c) => htmlspecialchars($c), $appCandidates));
    exit('<!doctype html><meta charset="utf-8"><title>Installer</title><body style="font-family:sans-serif;max-width:640px;margin:40px auto;line-height:1.5">'
        .'<h1>Cannot find the everwell-app folder</h1>'
        .'<p>The installer looked in these places and found nothing:</p><p><code>'.$looked.'</code></p>'
        .'<p>Move the <b>everwell-app</b> folder so it sits next to your public_html folder (recommended), or inside it, then reload this page.</p></body>');
}

header('X-Robots-Tag: noindex');
header('Cache-Control: no-store');

$lock = $appPath.'/storage/installed.lock';
$envFile = $appPath.'/.env';
$log = [];
$errors = [];
$done = false;

function h(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

function envValue(string $file, string $key): string
{
    if (! is_readable($file)) {
        return '';
    }
    if (preg_match('/^'.preg_quote($key, '/').'=(.*)$/m', (string) file_get_contents($file), $m)) {
        return trim(trim($m[1]), "\"'");
    }

    return '';
}

if (file_exists($lock)) {
    @unlink(__FILE__);
    http_response_code(403);
    $errors[] = 'Everwell is already installed. This installer is locked'.(file_exists(__FILE__) ? '. Please delete install.php in File Manager.' : ' and has been deleted.');
} else {
    // ---- requirements ----
    if (version_compare(PHP_VERSION, '8.3.0', '<')) {
        $errors[] = 'PHP 8.3 or newer is required. This server runs PHP '.PHP_VERSION.'. Change it in your hosting panel (look for "Select PHP version" or "MultiPHP Manager").';
    }
    foreach (['pdo_mysql', 'mbstring', 'openssl', 'tokenizer', 'xml', 'ctype', 'json', 'fileinfo', 'curl'] as $ext) {
        if (! extension_loaded($ext)) {
            $errors[] = "The PHP extension \"{$ext}\" is not enabled. Turn it on in your hosting panel's PHP settings.";
        }
    }
    if (! file_exists($appPath.'/vendor/autoload.php')) {
        $errors[] = 'The vendor folder is missing from '.$appPath.'. Upload and extract the full deploy zip again, and check that everwell-app/vendor exists.';
    }
    if (! is_file($envFile)) {
        $errors[] = 'No .env file found in '.$appPath.'. In that folder, rename .env.example to .env and fill it in (turn on "Show hidden files" in File Manager).';
    } elseif (! is_writable($envFile)) {
        $errors[] = 'The .env file is not writable. Set its permissions to 644 or 664.';
    }
    foreach (['storage', 'storage/framework', 'storage/framework/sessions', 'storage/framework/views', 'storage/framework/cache', 'storage/logs', 'storage/app', 'bootstrap/cache'] as $dir) {
        if (! is_dir($appPath.'/'.$dir)) {
            @mkdir($appPath.'/'.$dir, 0775, true);
        }
        if (! is_writable($appPath.'/'.$dir)) {
            $errors[] = "The folder {$dir} must be writable. Set its permissions to 755 (or 775).";
        }
    }

    $token = envValue($envFile, 'INSTALL_TOKEN');
    if ($token === '' || strlen($token) < 16) {
        $errors[] = 'Set INSTALL_TOKEN in .env to a random string of at least 16 characters, then reload this page.';
    }

    if (! $errors && $_SERVER['REQUEST_METHOD'] === 'POST') {
        if (! hash_equals($token, (string) ($_POST['token'] ?? ''))) {
            sleep(2);
            $errors[] = 'That token does not match INSTALL_TOKEN in .env.';
        } else {
            try {
                require $appPath.'/vendor/autoload.php';
                $app = require $appPath.'/bootstrap/app.php';
                $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
                $kernel->bootstrap();
                $artisan = function (string $cmd, array $args = []) use ($kernel, &$log): int {
                    $code = $kernel->call($cmd, $args);
                    $log[] = '$ php artisan '.$cmd."\n".trim($kernel->output());

                    return $code;
                };

                if (envValue($envFile, 'APP_KEY') === '') {
                    $artisan('key:generate', ['--force' => true]);
                } else {
                    $log[] = 'APP_KEY already set, kept it.';
                }

                try {
                    Illuminate\Support\Facades\DB::connection()->getPdo();
                    $log[] = 'Connected to database "'.Illuminate\Support\Facades\DB::connection()->getDatabaseName().'".';
                } catch (Throwable $e) {
                    throw new RuntimeException('Could not connect to the database. Check DB_HOST, DB_DATABASE, DB_USERNAME and DB_PASSWORD in .env. ('.$e->getMessage().')');
                }

                if ($artisan('migrate', ['--force' => true]) !== 0) {
                    throw new RuntimeException('Creating the database tables failed. See the log below.');
                }
                $artisan('db:seed', ['--force' => true]);

                // Uploaded files are private, so the public storage link is optional.
                try {
                    $artisan('storage:link');
                } catch (Throwable $e) {
                    $log[] = 'storage:link skipped (not needed for this app): '.$e->getMessage();
                }

                $artisan('optimize:clear');

                file_put_contents($lock, 'Installed '.date('c')."\n");
                $done = true;
                $log[] = @unlink(__FILE__)
                    ? 'install.php deleted itself.'
                    : 'Could not delete install.php. Please delete it in File Manager.';
            } catch (Throwable $e) {
                $errors[] = $e->getMessage();
            }
        }
    }
}
?><!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
<title>Install Everwell Nursing Tutor</title>
<style>
body{margin:0;font:16px/1.6 system-ui,-apple-system,"Segoe UI",Arial,sans-serif;background:#FAF8F5;color:#10233B}
.box{max-width:640px;margin:48px auto;background:#fff;border:1px solid #EFEBE5;border-radius:18px;padding:32px;box-shadow:0 8px 24px rgba(16,35,59,.06)}
h1{margin:0 0 .25em;font-size:26px}.muted{color:#617385}
.err{background:#FDECEA;color:#B42318;border:1px solid #F1B8B2;border-radius:10px;padding:10px 14px;margin:10px 0}
.ok{background:#E7F6EE;color:#067647;border:1px solid #ABEFC6;border-radius:10px;padding:12px 14px;margin:10px 0}
input{width:100%;box-sizing:border-box;padding:12px;border:1.5px solid #E6E1D9;border-radius:10px;font:inherit;margin:6px 0 14px}
button{background:#0E7C7B;color:#fff;border:0;border-radius:999px;padding:12px 26px;font:inherit;font-weight:700;cursor:pointer}
pre{background:#10233B;color:#DCE6EE;padding:14px;border-radius:10px;overflow:auto;font-size:13px;white-space:pre-wrap}
</style></head><body><div class="box">
<h1>Install Everwell Nursing Tutor</h1>
<p class="muted">This one-time installer sets up the database and your admin login.</p>
<?php foreach ($errors as $e): ?><div class="err"><?= h($e) ?></div><?php endforeach; ?>
<?php if ($done): ?>
    <div class="ok"><strong>All done.</strong> The site is installed and this installer is locked.</div>
    <p><a href="./">Open the website</a> · <a href="./login">Log in as admin</a></p>
<?php elseif (! file_exists($lock) && ! array_filter($errors, fn ($e) => ! str_contains($e, 'token does not match'))): ?>
    <form method="post" autocomplete="off">
        <label for="token"><strong>Install token</strong> (the INSTALL_TOKEN value from your .env file)</label>
        <input type="password" id="token" name="token" required autofocus>
        <button type="submit">Install</button>
    </form>
<?php endif; ?>
<?php if ($log): ?><h3>Log</h3><pre><?= h(implode("\n\n", $log)) ?></pre><?php endif; ?>
</div></body></html>
