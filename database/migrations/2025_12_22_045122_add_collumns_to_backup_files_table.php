<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Modify existing backup_files table to add required columns
        Schema::table('backup_files', function (Blueprint $table) {
            // Add new columns if they don't exist
            if (!Schema::hasColumn('backup_files', 'source_type')) {
                $table->string('source_type', 50)->after('id')->nullable(); // cover_sticker, cover_thumb, sticker, sticker_thumb
            }
            if (!Schema::hasColumn('backup_files', 'source_id')) {
                $table->unsignedBigInteger('source_id')->after('source_type')->nullable(); // collection_id or sticker_id
            }
            if (!Schema::hasColumn('backup_files', 'original_url')) {
                $table->text('original_url')->after('source_id')->nullable();
            }
            if (!Schema::hasColumn('backup_files', 'relative_path')) {
                $table->string('relative_path', 500)->after('original_url')->nullable();
            }
            if (!Schema::hasColumn('backup_files', 'filename')) {
                $table->string('filename', 255)->after('relative_path')->nullable();
            }
            if (!Schema::hasColumn('backup_files', 'file_size')) {
                $table->bigInteger('file_size')->after('size')->nullable();
            }
            if (!Schema::hasColumn('backup_files', 'checksum')) {
                $table->string('checksum', 64)->after('file_size')->nullable();
            }
            if (!Schema::hasColumn('backup_files', 'encrypted_size')) {
                $table->bigInteger('encrypted_size')->after('checksum')->nullable();
            }
            if (!Schema::hasColumn('backup_files', 'drive_folder_id')) {
                $table->string('drive_folder_id', 100)->after('file_id')->nullable();
            }
            if (!Schema::hasColumn('backup_files', 'error_message')) {
                $table->text('error_message')->after('status')->nullable();
            }
            if (!Schema::hasColumn('backup_files', 'retry_count')) {
                $table->integer('retry_count')->after('error_message')->default(0);
            }
            if (!Schema::hasColumn('backup_files', 'downloaded_at')) {
                $table->timestamp('downloaded_at')->after('retry_count')->nullable();
            }
            if (!Schema::hasColumn('backup_files', 'encrypted_at')) {
                $table->timestamp('encrypted_at')->after('downloaded_at')->nullable();
            }
            if (!Schema::hasColumn('backup_files', 'uploaded_at')) {
                $table->timestamp('uploaded_at')->after('encrypted_at')->nullable();
            }
            if (!Schema::hasColumn('backup_files', 'restored_at')) {
                $table->timestamp('restored_at')->after('uploaded_at')->nullable();
            }

            // Add indexes
            $table->index(['status', 'created_at']);
            $table->index(['source_type', 'source_id']);
            $table->index(['status', 'retry_count']);
        });

        // Create backup_locks table for preventing concurrent backups
        if (!Schema::hasTable('backup_locks')) {
            Schema::create('backup_locks', function (Blueprint $table) {
                $table->id();
                $table->string('lock_name', 100)->unique();
                $table->timestamp('locked_at');
                $table->string('locked_by', 255)->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::table('backup_files', function (Blueprint $table) {
            $columns = [
                'source_type', 'source_id', 'original_url', 'relative_path',
                'filename', 'file_size', 'checksum', 'encrypted_size',
                'drive_folder_id', 'error_message', 'retry_count',
                'downloaded_at', 'encrypted_at', 'uploaded_at', 'restored_at'
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('backup_files', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::dropIfExists('backup_locks');
    }
};
