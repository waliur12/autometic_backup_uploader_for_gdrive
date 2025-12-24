# Sticker Backup System - Complete Setup Guide

## Overview

This system backs up stickers from your `collection` and `stickers` tables to Google Drive with encryption. It uses your existing `backup_files` table.

---

## Database Schema

### Your Existing Tables

**collection table:**
- `id`
- `cover_sticker` - e.g., "uploads/sticker/thumb/1643112733nMotS9rHpM.png"
- `cover_sticker_thumb` - e.g., "uploads/sticker/thumb/thumb_xyz.png"

**stickers table:**
- `id`
- `collection_id`
- `url` - e.g., "uploads/sticker/1643112733nMotS9rHpM.png"
- `thumb_url` - e.g., "uploads/sticker/thumb/1643112733nMotS9rHpM.png"

**backup_files table (existing):**
- `id`
- `original_name`
- `encrypted_name`
- `file_id` - Google Drive file ID
- `iv` - Encryption IV
- `size` - File size
- `status` - Backup status
- `meta`

---

## Step-by-Step Installation

### 1. Install Google Client Library

```bash
composer require google/apiclient:"^2.0"
```

### 2. Generate Encryption Key

```bash
php artisan tinker
>>> echo base64_encode(random_bytes(32));
# Copy the output
```

Add to `.env`:

```env
ENCRYPTION_KEY=your_generated_key_here

# Your app URL (for building full URLs from relative paths)
APP_URL=https://yourdomain.com

# Google Drive credentials
GOOGLE_CLIENT_ID=your_client_id
GOOGLE_CLIENT_SECRET=your_client_secret
GOOGLE_REDIRECT_URI=https://yourdomain.com/google/callback
GOOGLE_DRIVE_FOLDER_ID=root
```

### 3. Run Migration

This will add new columns to your existing `backup_files` table:

```bash
php artisan migrate
```

New columns added:
- `source_type` - 'cover_sticker', 'cover_thumb', 'sticker', 'sticker_thumb'
- `source_id` - collection.id or stickers.id
- `original_url` - Full URL of the file
- `relative_path` - "uploads/sticker/thumb/1643112733nMotS9rHpM.png"
- `filename` - "1643112733nMotS9rHpM.png"
- `file_size` - Original file size
- `checksum` - SHA256 hash
- `encrypted_size` - Encrypted file size
- `drive_folder_id` - Google Drive folder ID
- `error_message` - Error details if failed
- `retry_count` - Number of retry attempts
- `downloaded_at`, `encrypted_at`, `uploaded_at`, `restored_at`

### 4. Setup Google Drive Authentication

#### Visit the auth URL:

```
https://yourdomain.com/google/auth
```

This will:
1. Redirect to Google
2. Ask for permissions
3. Store the token in `google_tokens` table
4. Redirect back to your app

### 5. Add Routes

Add to your `routes/web.php`:

```php
use App\Http\Controllers\BackupDashboardController;
use App\Http\Controllers\GoogleOAuthController;

// Google OAuth
Route::get('google/auth', [GoogleOAuthController::class, 'redirectToGoogle'])->name('google.auth');
Route::get('google/callback', [GoogleOAuthController::class, 'handleGoogleCallback'])->name('google.callback');

// Backup Dashboard (add auth middleware in production)
Route::prefix('backup')->group(function () {
    Route::get('/', [BackupDashboardController::class, 'index'])->name('backup.dashboard');
    Route::get('/search', [BackupDashboardController::class, 'search'])->name('backup.search');
    Route::get('/{id}', [BackupDashboardController::class, 'show'])->name('backup.show');
    Route::post('/trigger-queue', [BackupDashboardController::class, 'triggerQueue'])->name('backup.trigger-queue');
    Route::post('/trigger-process', [BackupDashboardController::class, 'triggerProcess'])->name('backup.trigger-process');
    Route::post('/retry-failed', [BackupDashboardController::class, 'retryFailed'])->name('backup.retry-failed');
    Route::post('/{id}/restore', [BackupDashboardController::class, 'restore'])->name('backup.restore');
    Route::get('/api/stats', [BackupDashboardController::class, 'apiStats'])->name('backup.api-stats');
});
```

### 6. Register Commands

Commands are auto-discovered, but verify in `app/Console/Kernel.php`:

```php
protected function commands(): void
{
    $this->load(__DIR__.'/Commands');
}
```

### 7. Setup Cron (Production)

Add to crontab:

```bash
crontab -e

# Add this line
* * * * * cd /path/to/your/project && php artisan schedule:run >> /dev/null 2>&1
```

The scheduler will automatically:
- Process backups every 10 minutes
- Populate queue daily at 2 AM
- Clean up temp files daily
- Generate weekly stats reports

---

## Usage

### Initial Backup

#### Step 1: Populate Queue

Scan your database and create backup records:

```bash
php artisan backup:queue
```

This command will:
- Scan `collection` table for `cover_sticker` and `cover_sticker_thumb`
- Scan `stickers` table for `url` and `thumb_url`
- Create entries in `backup_files` with `status='pending'`
- Skip files that are already backed up

Example output:
```
Populating backup queue...
✓ Backup queue populated successfully!

Type                    Count
----------------------------------------
Cover Stickers          50,000
Cover Thumbs            50,000
Stickers                1,000,000
Sticker Thumbs          1,000,000
Skipped (already...)    0
Total Queued            2,100,000
```

#### Step 2: Process Backups

Start backing up files:

```bash
# Process 500 files
php artisan backup:process --batch=500

# Or smaller batch for testing
php artisan backup:process --batch=10
```

The process will:
1. **Download**: Fetch file from URL (e.g., `https://yourdomain.com/uploads/sticker/thumb/1643112733nMotS9rHpM.png`)
2. **Checksum**: Calculate SHA256 hash
3. **Encrypt**: AES-256-CBC encryption with unique IV
4. **Upload**: Upload to Google Drive preserving folder structure
5. **Verify**: Download and verify checksum (optional)

#### Step 3: Monitor Progress

```bash
php artisan backup:stats
```

Output:
```
=== Backup Statistics ===

Status          Count           Percentage
------------------------------------------------
Total           2,100,000       100%
Pending         1,500,000       71.43%
Uploaded        590,000         28.10%
Failed          10,000          0.48%

Storage Statistics:
Total Original Size    4.2 GB
Total Encrypted Size   4.3 GB
```

### Web Dashboard

Access: `https://yourdomain.com/backup`

Features:
- Real-time statistics
- Progress bar
- Quick actions (populate queue, process backups, retry failed)
- Recent backups list
- Search functionality
- Individual file restoration

---

## How It Works

### Path Resolution

Your database stores relative paths like:
```
uploads/sticker/thumb/1643112733nMotS9rHpM.png
```

The system:
1. Builds full URL: `https://yourdomain.com/uploads/sticker/thumb/1643112733nMotS9rHpM.png`
2. Downloads the file
3. Preserves folder structure on Google Drive:
   ```
   [Root Folder]
   └── uploads/
       └── sticker/
           └── thumb/
               └── 1643112733nMotS9rHpM.png.encrypted
   ```

### Status Flow

```
pending → downloading → downloaded → encrypting → encrypted 
    → uploading → uploaded → verified
```

If any step fails → `failed` (with error message and retry count)

### Data Tracking

Each backup record in `backup_files` contains:

```php
[
    'source_type' => 'sticker',              // or cover_sticker, cover_thumb, sticker_thumb
    'source_id' => 12345,                     // stickers.id or collection.id
    'original_url' => 'https://...',          // Full URL
    'relative_path' => 'uploads/sticker/...',// Path without domain
    'filename' => '1643112733nMotS9rHpM.png',// Just filename
    'original_name' => '1643112733...',       // Same as filename
    'encrypted_name' => 'enc_abc123.encrypted',
    'file_id' => 'google_drive_id',          // Google Drive file ID
    'iv' => 'base64_encoded_iv',             // Encryption IV
    'size' => 12345,                          // Encrypted size (backward compat)
    'file_size' => 12000,                     // Original size
    'encrypted_size' => 12345,               // Encrypted size
    'checksum' => 'sha256_hash',             // For verification
    'status' => 'uploaded',                   // Current status
    'retry_count' => 0,                       // Failure retry count
]
```

---

## Restoration

### Restore Single File

```bash
php artisan backup:restore --id=12345
```

### Restore All Stickers from a Collection

```bash
php artisan backup:restore --source-type=sticker --source-id=789 --batch=1000
```

### Restore All Cover Stickers

```bash
php artisan backup:restore --source-type=cover_sticker --batch=5000
```

### Via Web Dashboard

1. Go to `https://yourdomain.com/backup`
2. Search for the file
3. Click "Restore" button
4. File is decrypted and saved to `public_path($relative_path)`

---

## Troubleshooting

### "Failed to open URL"

**Problem**: Can't download from URL

**Solution**:
```bash
# Check if file exists
curl -I "https://yourdomain.com/uploads/sticker/thumb/1643112733nMotS9rHpM.png"

# Check if public folder has correct permissions
chmod -R 755 public/uploads

# Verify .htaccess or nginx config allows access
```

### "Encryption key must be 32 bytes"

**Solution**:
```bash
php artisan tinker
>>> echo base64_encode(random_bytes(32));
```
Update `ENCRYPTION_KEY` in `.env`

### "Google account not connected"

**Solution**:
```bash
# Clear old tokens
php artisan tinker
>>> \App\Models\GoogleToken::truncate();
>>> exit

# Re-authenticate
# Visit: https://yourdomain.com/google/auth
```

### Failed Backups

**Check errors**:
```bash
# View failed backups
php artisan tinker
>>> \App\Models\BackupFile::where('status', 'failed')->take(10)->get(['id', 'filename', 'error_message']);

# Retry failed
php artisan backup:process --batch=100
# Or reset them to pending:
php artisan tinker
>>> \App\Models\BackupFile::where('status', 'failed')->where('retry_count', '<', 3)->update(['status' => 'pending']);
```

### Check Logs

```bash
tail -f storage/logs/laravel.log
tail -f storage/logs/backup_process.log
```

---

## Performance Tuning

### For Large Datasets (1M+ files)

#### 1. Increase Batch Size

```bash
# Process 1000 files at once
php artisan backup:process --batch=1000
```

#### 2. Run Multiple Workers

```bash
# Terminal 1
php artisan backup:process --batch=500 &

# Terminal 2
php artisan backup:process --batch=500 &

# Terminal 3
php artisan backup:process --batch=500 &
```

⚠️ **Note**: Be careful with Google Drive API rate limits

#### 3. Optimize PHP

Edit `php.ini`:
```ini
memory_limit = 512M
max_execution_time = 300
upload_max_filesize = 10M
post_max_size = 10M
```

#### 4. Use RAM Disk for Temp Files

```bash
sudo mkdir /mnt/ramdisk
sudo mount -t tmpfs -o size=4G tmpfs /mnt/ramdisk
sudo chmod 777 /mnt/ramdisk
```

Update `StickerBackupService.php`:
```php
$this->tempDir = '/mnt/ramdisk/backup_temp';
```

---

## Estimated Timeline

For **2.1 million files** (50k collection covers + 50k thumbs + 1M stickers + 1M thumbs):

| Batch Size | Files/Hour | Total Time | Workers |
|------------|-----------|------------|---------|
| 500        | ~30,000   | 70 hours   | 1       |
| 500        | ~80,000   | 26 hours   | 3       |
| 1000       | ~50,000   | 42 hours   | 1       |
| 1000       | ~120,000  | 17.5 hours | 3       |

With scheduler (10-minute intervals):
- **Single worker**: 3-4 days
- **Multiple workers**: 1-2 days

---

## Monitoring

### Create Monitor Script

Create `monitor_backup.sh`:

```bash
#!/bin/bash

DB_USER="your_db_user"
DB_PASS="your_db_pass"
DB_NAME="your_db_name"
ADMIN_EMAIL="admin@yourdomain.com"

# Check failed count
FAILED=$(mysql -u $DB_USER -p"$DB_PASS" $DB_NAME -se "SELECT COUNT(*) FROM backup_files WHERE status='failed'")

if [ $FAILED -gt 1000 ]; then
    echo "ALERT: $FAILED failed backups detected!" | mail -s "Backup System Alert" $ADMIN_EMAIL
fi

# Check if process is stuck
PENDING=$(mysql -u $DB_USER -p"$DB_PASS" $DB_NAME -se "SELECT COUNT(*) FROM backup_files WHERE status='downloading' AND updated_at < NOW() - INTERVAL 1 HOUR")

if [ $PENDING -gt 0 ]; then
    echo "ALERT: $PENDING backups stuck in downloading state!" | mail -s "Backup System Alert" $ADMIN_EMAIL
fi
```

Add to crontab:
```bash
0 */4 * * * /path/to/monitor_backup.sh
```

---

## Security Checklist

- [x] Encryption key in `.env` (never commit)
- [x] Google OAuth tokens stored securely
- [x] Add authentication to backup dashboard (production)
- [x] Use HTTPS for all operations
- [x] Set proper file permissions (755 for dirs, 644 for files)
- [x] Regular backup of `backup_files` table
- [x] Rotate encryption key periodically (requires re-encryption)

---

## Production Deployment

### 1. Enable Auth on Dashboard

```php
Route::prefix('backup')->middleware(['web', 'auth'])->group(function () {
    // All backup routes
});
```

### 2. Setup Monitoring

- Enable email notifications for failures
- Setup Sentry or similar for error tracking
- Monitor disk space and Google Drive quota

### 3. Backup the Backup System

```bash
# Backup database table
mysqldump -u user -p database backup_files > backup_files_backup.sql

# Export to JSON (for portability)
php artisan tinker
>>> file_put_contents('backup_metadata.json', \App\Models\BackupFile::all()->toJson());
```

### 4. Test Restoration

Before going live, test restoration:

```bash
# Pick a random file
php artisan backup:restore --id=1

# Verify file exists and is correct
ls -lh public/uploads/sticker/thumb/
```

---

## FAQ

**Q: What if I have millions of files?**  
A: The system is designed for this. Use multiple workers and let it run for a few days.

**Q: Can I pause and resume?**  
A: Yes, completely safe. Just stop the process and restart later.

**Q: What if Google Drive runs out of space?**  
A: Uploads will fail. Free up space, then run retry command.

**Q: How do I exclude certain files?**  
A: Modify `queueStickerBackup()` method to add filtering logic.

**Q: Can I backup to multiple Google accounts?**  
A: Not currently, but you can modify the service to support multiple tokens.

---

## Support Commands Reference

```bash
# Initial setup
php artisan backup:queue                    # Populate queue from database

# Processing
php artisan backup:process --batch=500      # Process 500 files
php artisan backup:process --batch=1000     # Process 1000 files
php artisan backup:process --no-lock        # Skip lock (dangerous!)

# Monitoring
php artisan backup:stats                    # Basic stats
php artisan backup:stats --detailed         # Detailed breakdown

# Restoration
php artisan backup:restore --id=123         # Restore one file
php artisan backup:restore --source-type=sticker --source-id=456
php artisan backup:restore --batch=100      # Restore 100 files

# Retry failed
\App\Models\BackupFile::where('status', 'failed')->update(['status' => 'pending'])
```

---

Your backup system is now ready! Start with `php artisan backup:queue` and then `php artisan backup:process`.
