<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Document extends Model
{
    public const ROLES = [
        'draft' => 'Your draft',
        'brief' => 'Assignment brief or rubric',
        'feedback' => 'Feedback from Everwell',
    ];

    protected $fillable = ['uploaded_by', 'role', 'original_name', 'path', 'mime', 'size'];

    protected static function booted(): void
    {
        static::deleting(fn (Document $doc) => Storage::disk('local')->delete($doc->path));
    }

    public function attachable(): MorphTo
    {
        return $this->morphTo();
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    /** Store an upload privately and attach it to a request or booking. */
    public static function store(Model $attachable, UploadedFile $file, string $role, ?User $by): self
    {
        $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'bin');
        $path = $file->storeAs('documents/'.now()->format('Y/m'), Str::uuid().'.'.$ext, 'local');

        return $attachable->documents()->create([
            'uploaded_by' => $by?->id,
            'role' => $role,
            'original_name' => Str::limit($file->getClientOriginalName(), 180, ''),
            'path' => $path,
            'mime' => $file->getClientMimeType(),
            'size' => $file->getSize(),
        ]);
    }

    public function roleLabel(): string
    {
        return self::ROLES[$this->role] ?? ucfirst($this->role);
    }

    public function humanSize(): string
    {
        return $this->size >= 1048576
            ? number_format($this->size / 1048576, 1).' MB'
            : max(1, (int) round($this->size / 1024)).' KB';
    }
}
