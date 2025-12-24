<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BackupFile extends Model
{
    protected $table = 'backup_files';

    protected $fillable = [
        'source_type',
        'source_id',
        'original_name',
        'original_url',
        'relative_path',
        'filename',
        'encrypted_name',
        'file_id',
        'drive_folder_id',
        'iv',
        'size',
        'file_size',
        'encrypted_size',
        'checksum',
        'status',
        'error_message',
        'retry_count',
        'downloaded_at',
        'encrypted_at',
        'uploaded_at',
        'restored_at',
        'meta'
    ];

    protected $casts = [
        'size' => 'integer',
        'file_size' => 'integer',
        'encrypted_size' => 'integer',
        'retry_count' => 'integer',
        'downloaded_at' => 'datetime',
        'encrypted_at' => 'datetime',
        'uploaded_at' => 'datetime',
        'restored_at' => 'datetime',
        'meta' => 'array'
    ];

    // Status constants
    const STATUS_PENDING = 'pending';
    const STATUS_DOWNLOADING = 'downloading';
    const STATUS_DOWNLOADED = 'downloaded';
    const STATUS_ENCRYPTING = 'encrypting';
    const STATUS_ENCRYPTED = 'encrypted';
    const STATUS_UPLOADING = 'uploading';
    const STATUS_UPLOADED = 'uploaded';
    const STATUS_RESTORING = 'restoring';
    const STATUS_RESTORED = 'restored';
    const STATUS_FAILED = 'failed';
    const STATUS_VERIFIED = 'verified';

    // Source type constants
    const SOURCE_COVER_STICKER = 'cover_sticker';
    const SOURCE_COVER_THUMB = 'cover_thumb';
    const SOURCE_STICKER = 'sticker';
    const SOURCE_STICKER_THUMB = 'sticker_thumb';

    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeFailed($query)
    {
        return $query->where('status', self::STATUS_FAILED);
    }

    public function scopeUploaded($query)
    {
        return $query->where('status', self::STATUS_UPLOADED);
    }

    public function scopeRetryable($query, $maxRetries = 3)
    {
        return $query->where('status', self::STATUS_FAILED)
                     ->where('retry_count', '<', $maxRetries);
    }

    public function markAs($status, $additionalData = [])
    {
        $data = array_merge(['status' => $status], $additionalData);

        switch ($status) {
            case self::STATUS_DOWNLOADED:
                $data['downloaded_at'] = now();
                break;
            case self::STATUS_ENCRYPTED:
                $data['encrypted_at'] = now();
                break;
            case self::STATUS_UPLOADED:
                $data['uploaded_at'] = now();
                break;
            case self::STATUS_RESTORED:
                $data['restored_at'] = now();
                break;
            case self::STATUS_FAILED:
                $data['retry_count'] = $this->retry_count + 1;
                break;
        }

        return $this->update($data);
    }

    public function getFullServerPath()
    {
        return public_path($this->relative_path);
    }

    // Relationship to collection table
    public function collection()
    {
        if (in_array($this->source_type, [self::SOURCE_COVER_STICKER, self::SOURCE_COVER_THUMB])) {
            return $this->belongsTo(\App\Models\Collection::class, 'source_id');
        }
        return null;
    }

    // Relationship to stickers table
    public function sticker()
    {
        if (in_array($this->source_type, [self::SOURCE_STICKER, self::SOURCE_STICKER_THUMB])) {
            return $this->belongsTo(\App\Models\Sticker::class, 'source_id');
        }
        return null;
    }
}
