<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Backup Details #{{ $backup->id }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <a href="{{ route('backup.dashboard') }}" class="navbar-brand">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
            <span class="navbar-text text-white">
                <i class="fas fa-file"></i> Backup Details #{{ $backup->id }}
            </span>
        </div>
    </nav>

    <div class="container py-4">
        <div class="row">
            <!-- Main Details -->
            <div class="col-md-8 mb-4">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-info-circle"></i> Backup Information</h5>
                        {!! statusBadge($backup->status) !!}
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold" style="width: 200px;">ID:</td>
                                <td>{{ $backup->id }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Source Type:</td>
                                <td><span class="badge bg-secondary">{{ $backup->source_type }}</span></td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Source ID:</td>
                                <td>{{ $backup->source_id }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Filename:</td>
                                <td><code>{{ $backup->filename }}</code></td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Relative Path:</td>
                                <td><code>{{ $backup->relative_path }}</code></td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Original URL:</td>
                                <td>
                                    <a href="{{ $backup->original_url }}" target="_blank" class="text-break">
                                        {{ Str::limit($backup->original_url, 60) }}
                                        <i class="fas fa-external-link-alt fa-sm"></i>
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Original Size:</td>
                                <td>{{ formatBytes($backup->file_size) }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Encrypted Size:</td>
                                <td>{{ formatBytes($backup->encrypted_size) }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Checksum (SHA256):</td>
                                <td>
                                    @if($backup->checksum)
                                        <code class="text-break small">{{ $backup->checksum }}</code>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Google Drive Details -->
                @if($backup->file_id)
                <div class="card shadow mt-3">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fab fa-google-drive"></i> Google Drive Information</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold" style="width: 200px;">Drive File ID:</td>
                                <td><code>{{ $backup->file_id }}</code></td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Drive Folder ID:</td>
                                <td><code>{{ $backup->drive_folder_id ?? 'N/A' }}</code></td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Encrypted Filename:</td>
                                <td><code>{{ $backup->encrypted_name }}</code></td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Encryption IV:</td>
                                <td>
                                    @if($backup->iv)
                                        <code class="text-break small">{{ Str::limit($backup->iv, 50) }}</code>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
                @endif

                <!-- Error Details -->
                @if($backup->status === 'failed' && $backup->error_message)
                <div class="card shadow mt-3">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0"><i class="fas fa-exclamation-triangle"></i> Error Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-danger mb-0">
                            <strong>Error Message:</strong><br>
                            {{ $backup->error_message }}
                        </div>
                        <div class="mt-3">
                            <strong>Retry Count:</strong> {{ $backup->retry_count }} / 3
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Timeline & Actions -->
            <div class="col-md-4 mb-4">
                <!-- Actions -->
                <div class="card shadow mb-3">
                    <div class="card-header bg-warning">
                        <h5 class="mb-0"><i class="fas fa-cogs"></i> Actions</h5>
                    </div>
                    <div class="card-body">
                        @if(in_array($backup->status, ['uploaded', 'verified']))
                        <button class="btn btn-success w-100 mb-2" onclick="restoreBackup({{ $backup->id }})">
                            <i class="fas fa-download"></i> Restore to Server
                        </button>
                        @endif

                        @if($backup->status === 'failed' && $backup->retry_count < 3)
                        <button class="btn btn-warning w-100 mb-2" onclick="retryBackup({{ $backup->id }})">
                            <i class="fas fa-redo"></i> Retry Backup
                        </button>
                        @endif

                        <a href="{{ route('backup.search') }}?status={{ $backup->status }}" class="btn btn-info w-100 mb-2">
                            <i class="fas fa-filter"></i> Show Similar Status
                        </a>

                        <a href="{{ route('backup.search') }}?source_type={{ $backup->source_type }}" class="btn btn-secondary w-100">
                            <i class="fas fa-filter"></i> Show Same Type
                        </a>
                    </div>
                </div>

                <!-- Timeline -->
                <div class="card shadow">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-clock"></i> Timeline</h5>
                    </div>
                    <div class="card-body">
                        <ul class="timeline list-unstyled">
                            <li class="mb-3">
                                <i class="fas fa-plus-circle text-primary"></i>
                                <strong>Created</strong><br>
                                <small class="text-muted">{{ $backup->created_at->format('Y-m-d H:i:s') }}</small>
                            </li>

                            @if($backup->downloaded_at)
                            <li class="mb-3">
                                <i class="fas fa-download text-info"></i>
                                <strong>Downloaded</strong><br>
                                <small class="text-muted">{{ $backup->downloaded_at->format('Y-m-d H:i:s') }}</small>
                            </li>
                            @endif

                            @if($backup->encrypted_at)
                            <li class="mb-3">
                                <i class="fas fa-lock text-warning"></i>
                                <strong>Encrypted</strong><br>
                                <small class="text-muted">{{ $backup->encrypted_at->format('Y-m-d H:i:s') }}</small>
                            </li>
                            @endif

                            @if($backup->uploaded_at)
                            <li class="mb-3">
                                <i class="fas fa-cloud-upload-alt text-success"></i>
                                <strong>Uploaded</strong><br>
                                <small class="text-muted">{{ $backup->uploaded_at->format('Y-m-d H:i:s') }}</small>
                            </li>
                            @endif

                            @if($backup->restored_at)
                            <li class="mb-3">
                                <i class="fas fa-check-circle text-primary"></i>
                                <strong>Restored</strong><br>
                                <small class="text-muted">{{ $backup->restored_at->format('Y-m-d H:i:s') }}</small>
                            </li>
                            @endif

                            <li>
                                <i class="fas fa-sync text-secondary"></i>
                                <strong>Last Updated</strong><br>
                                <small class="text-muted">{{ $backup->updated_at->format('Y-m-d H:i:s') }}</small><br>
                                <small class="text-muted">{{ $backup->updated_at->diffForHumans() }}</small>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function restoreBackup(id) {
        if (!confirm('Restore this backup to its original location?\n\nPath: {{ $backup->relative_path }}')) return;

        const btn = event.target;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Restoring...';

        fetch(`/backup/${id}/restore`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Backup restored successfully!');
                location.reload();
            } else {
                alert('Error: ' + data.message);
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-download"></i> Restore to Server';
            }
        })
        .catch(error => {
            alert('Request failed: ' + error);
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-download"></i> Restore to Server';
        });
    }

    function retryBackup(id) {
        if (!confirm('Reset this backup to pending status and retry?')) return;

        fetch('{{ route('backup.retry-failed') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Backup reset to pending. It will be processed in the next batch.');
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => alert('Request failed: ' + error));
    }
    </script>
</body>
</html>

@php
function formatBytes($bytes) {
    if ($bytes === null || $bytes === 0) return 'N/A';
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    $bytes /= (1 << (10 * $pow));
    return round($bytes, 2) . ' ' . $units[$pow];
}

function statusBadge($status) {
    $badges = [
        'pending' => 'secondary',
        'downloading' => 'info',
        'downloaded' => 'info',
        'encrypting' => 'info',
        'encrypted' => 'info',
        'uploading' => 'warning',
        'uploaded' => 'success',
        'verified' => 'success',
        'restored' => 'primary',
        'failed' => 'danger',
    ];
    $color = $badges[$status] ?? 'secondary';
    return "<span class='badge bg-{$color} fs-6'>{$status}</span>";
}
@endphp
