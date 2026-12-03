# Deploying Everwell Nursing Tutor with File Manager

This guide puts the site live at **https://everwellnursingtutor.com** using only your hosting control panel and its **File Manager**. You don't need a terminal, SSH or Composer. Everything the site needs is already inside `everwell-deploy.zip`.

It takes about 30 to 45 minutes. The menu names below are the usual cPanel ones. Other panels (Plesk, DirectAdmin, Hostinger hPanel) use similar names.

---

## What you need first

- Hosting with **PHP 8.3 or newer** and **MySQL or MariaDB**.
- The domain everwellnursingtutor.com pointing at that hosting.
- A **Stripe** account (https://dashboard.stripe.com).
- The file **everwell-deploy.zip**.

Inside the zip:

| Folder or file | What it is |
|---|---|
| `everwell-app/` | The application: code, settings template, libraries (`vendor/`), private storage |
| `public_html/` | The public web files, set up to sit in your hosting's `public_html` folder |
| `DEPLOY.md` | This guide |

---

## Step 1. Set PHP to 8.3

1. In your control panel, open **Select PHP Version**, **MultiPHP Manager** or **PHP Configuration**.
2. Choose **PHP 8.3** (or 8.4) for everwellnursingtutor.com.
3. Make sure these extensions are ticked: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`, `curl`. Most are on by default.
4. If you can change PHP options, set `upload_max_filesize` and `post_max_size` to at least **20M**, so clients can upload drafts up to 10 MB.

## Step 2. Create the database

1. Open **MySQL Databases** (or **Database Wizard**).
2. Create a database, for example `youruser_everwell`.
3. Create a user, for example `youruser_everwell`, with a strong password. Write the password down.
4. Add the user to the database with **All Privileges**.
5. Note the **database name**, **username**, **password** and **host**. The host is usually `localhost`, and your panel shows it if it's different.

## Step 3. Turn on HTTPS (SSL)

1. Open **SSL/TLS Status** or **Let's Encrypt** and issue a free certificate for `everwellnursingtutor.com` and `www.everwellnursingtutor.com`.
2. If your panel has **Force HTTPS Redirect** (often under **Domains**), switch it on.
3. Check that `https://everwellnursingtutor.com` loads with a padlock. Stripe needs HTTPS.

## Step 4. Upload and extract the files

1. Open **File Manager** and go to your **home folder**. That's the top level, usually `/home/youruser`, which contains `public_html`.
2. Click **Upload**, choose `everwell-deploy.zip` and wait until it reaches 100%.
3. Right-click the zip and choose **Extract**, extracting into the home folder.
4. Open **Settings** (top right) and tick **Show Hidden Files (dotfiles)**. You need this to see `.env` and `.htaccess`.

Now pick **one** of the three layouts below.

### Layout A: you can change the domain's document root (cleanest)

Use this if **Domains** lets you edit the "Document Root" of everwellnursingtutor.com.

1. Leave `everwell-app` in your home folder.
2. Set the domain's document root to `everwell-app/public`.
3. Delete the extracted `public_html` folder from the zip. Don't delete your real `public_html` if other sites use it.

### Layout B: the domain must use public_html (most common)

Use this when everwellnursingtutor.com is your main domain and its root is fixed to `public_html`.

1. Keep `everwell-app` in your home folder, **next to** `public_html` and not inside it:
   ```
   /home/youruser/everwell-app/
   /home/youruser/public_html/
   ```
2. Open your real `public_html`. Back up and remove any placeholder files, such as `index.html` or `default.php`.
3. Open the extracted zip folder `public_html`. Select **all** files, including the hidden `.htaccess`, and **Move** them into your real `public_html`.

These files already point to `../everwell-app`, so you don't need to edit anything.

### Layout C: your host won't let you use folders outside public_html

1. Move the `everwell-app` folder **inside** `public_html`, so you have `public_html/everwell-app/`. It contains an `.htaccess` that blocks web access to it.
2. Move the contents of the zip's `public_html` folder into your `public_html`, as in Layout B.
3. Edit `public_html/index.php` (right-click, then **Edit**) and change every `/../everwell-app/` to `/everwell-app/`. There are 3 places.
4. Edit `public_html/install.php`, find the line `$appPath = __DIR__.'/../everwell-app';`, and change it to `$appPath = __DIR__.'/everwell-app';`.
5. After installing, check that `https://everwellnursingtutor.com/everwell-app/.env` shows **403 Forbidden**. If it shows the file, stop and use Layout A or B instead.

## Step 5. Fill in the settings file (.env)

1. In `everwell-app`, right-click `.env.example`, choose **Rename**, and rename it to `.env`.
2. Right-click `.env` and choose **Edit**. Fill in every line marked `<-`:

| Setting | What to put |
|---|---|
| `INSTALL_TOKEN` | A long random password for the installer, such as 24 letters and numbers. It's only used once. |
| `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | From Step 2. Change `DB_HOST` only if your panel showed a different host. |
| `MAIL_*` | Create a mailbox such as `support@everwellnursingtutor.com` under **Email Accounts**, then copy its SMTP settings (**Connect Devices** shows them). Port 465 uses `MAIL_SCHEME=smtps`. |
| `ADMIN_EMAIL`, `ADMIN_PASSWORD` | Your admin login for the site. |
| `STRIPE_KEY`, `STRIPE_SECRET` | From Step 8. Start with the **test** keys (`pk_test_...`, `sk_test_...`). |
| `STRIPE_WEBHOOK_SECRET` | From Step 8 (`whsec_...`). You can fill it in after installing. |

Leave `APP_KEY` empty, because the installer creates it. Keep `APP_DEBUG=false`. Prices and booking rules are at the bottom and can be changed any time.

3. Save.

## Step 6. Check folder permissions

In `everwell-app`, right-click `storage` and choose **Change Permissions**. Set it to **755**, or **775** if your host recommends it, and apply it to subfolders if asked. Do the same for `bootstrap/cache`. Set `.env` to **644**.

## Step 7. Run the one-time installer

1. Visit **https://everwellnursingtutor.com/install.php**.
2. The installer first checks PHP, extensions, folders and `.env`. Fix anything it lists, then reload the page.
3. Enter your `INSTALL_TOKEN` and press **Install**. It will:
   - generate the secret `APP_KEY`
   - create the database tables
   - load the 50 subjects and create your admin login
   - lock itself and delete `install.php`
4. Click **Log in as admin** and sign in with `ADMIN_EMAIL` and `ADMIN_PASSWORD`.

If it says it couldn't delete `install.php`, delete that file yourself in File Manager. It's locked either way.

## Step 8. Connect Stripe

1. In the Stripe Dashboard, make sure **Test mode** is on (top right).
2. Go to **Developers > API keys** and copy the **Publishable key** into `STRIPE_KEY` and the **Secret key** into `STRIPE_SECRET`.
3. Go to **Developers > Webhooks > Add endpoint**:
   - Endpoint URL: `https://everwellnursingtutor.com/stripe/webhook`
   - Events: `checkout.session.completed`, `checkout.session.async_payment_succeeded`, `checkout.session.async_payment_failed`, `checkout.session.expired`
   - Save, then click **Reveal** under **Signing secret** and copy it into `STRIPE_WEBHOOK_SECRET`.
4. Save `.env`. Changes take effect straight away.
5. Test it: log out, create a client account, book a session, and pay with card **4242 4242 4242 4242**, any future date and any CVC. The booking should show **Paid**, and the webhook in Stripe should show a **200** response.
6. When everything works, complete Stripe's account activation. Describe the business honestly as *one-on-one tutoring, exam prep and feedback on students' own written work*, with the website everwellnursingtutor.com. Then switch off Test mode, create a **live** webhook the same way, and replace the three Stripe values with the live ones.

## Step 9. Housekeeping without a terminal (cron and queue)

- **Queue:** no setup needed. Emails are sent immediately (`QUEUE_CONNECTION=sync`).
- **Scheduled task:** the site has one hourly job, which frees time slots held by bookings that were never paid. Choose one option:
  1. **Your panel has Cron Jobs:** add a job that runs **once an hour**:
     ```
     /usr/local/bin/php /home/youruser/everwell-app/artisan schedule:run >/dev/null 2>&1
     ```
     Your panel shows the right PHP path, and it's sometimes `/opt/cpanel/ea-php83/root/usr/bin/php`.
  2. **No cron:** do nothing. With `WEB_CRON=true` (the default), the job runs on normal site visits, at most once an hour.
  3. **No cron, but you want it on time:** put a long random value in `CRON_TOKEN`, then use a free service such as cron-job.org to open `https://everwellnursingtutor.com/cron/YOUR_CRON_TOKEN` every hour.

## Step 10. Final checks

- [ ] `https://everwellnursingtutor.com` loads with a padlock
- [ ] `https://everwellnursingtutor.com/install.php` shows "Not Found" (deleted)
- [ ] `APP_DEBUG=false` in `.env`
- [ ] A test booking and a test feedback request both reach **Paid**
- [ ] You received the "new booking" admin email
- [ ] Policies page wording and refund terms reviewed (they're placeholders)
- [ ] Tutors added under **Admin > Tutors**

---

## Updating the site later

1. Download a new `everwell-deploy.zip` and extract it into a temporary folder.
2. Copy the new `everwell-app` files over the old ones, but **don't overwrite** `.env` or the `storage` folder. Copy the new `public_html` files over yours.
3. If the update includes database changes, delete `everwell-app/storage/installed.lock`, then visit `/install.php` again and enter your token. It keeps your `APP_KEY`, your data and your admin password, and only adds what's new.

## Troubleshooting

| What you see | Fix |
|---|---|
| **500 error** or a blank page | Open `everwell-app/storage/logs/` and read the newest `laravel-*.log`. Most often it's a typo in `.env` or the wrong PHP version. |
| "Composer detected issues in your platform" | PHP is older than 8.3. Redo Step 1. |
| "No application encryption key" | The installer hasn't run. Do Step 7. |
| **419 Page Expired** after logging in | Make sure the site opens on `https://` and that `APP_URL` starts with `https://`. |
| Booking stays "Awaiting payment" after paying | The webhook isn't working. Check that the URL is exactly `/stripe/webhook` and that `STRIPE_WEBHOOK_SECRET` matches the endpoint's signing secret. Stripe shows the error for each attempt. |
| Emails not arriving | Re-check the `MAIL_*` values against the mailbox's SMTP settings, and look in spam. |
| Uploads fail on larger files | Raise `upload_max_filesize` and `post_max_size` (Step 1). |
| Installer says a folder isn't writable | Set `storage` and `bootstrap/cache` to 755 or 775 (Step 6). |

## Keep it safe

- Never put `.env` inside a folder the public can open. Layouts A and B keep it outside `public_html`.
- Keep `APP_DEBUG=false` on the live site.
- Client uploads are stored in `everwell-app/storage/app/private`, which isn't reachable from the web. Include it in your hosting backups.
