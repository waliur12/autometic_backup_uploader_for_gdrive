<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Backups</title>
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
                <i class="fas fa-search"></i> Search Backups
            </span>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <!-- Search Form -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0"><i class="fas fa-filter"></i> Search Filters</h6>
                    </div>
                    <div class="card-body">
                        <form method="GET" action="{{ route('backup.search') }}">
                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-select">
                                        <option value="">All Statuses</option>
                                        <option value="pending" {{ request('status')=='pending' ? 'selected' : '' }}>
                                            Pending</option>
                                        <option value="downloading" {{ request('status')=='downloading' ? 'selected'
                                            : '' }}>Downloading</option>
                                        <option value="downloaded" {{ request('status')=='downloaded' ? 'selected' : ''
                                            }}>Downloaded</option>
                                        <option value="encrypting" {{ request('status')=='encrypting' ? 'selected' : ''
                                            }}>Encrypting</option>
                                        <option value="encrypted" {{ request('status')=='encrypted' ? 'selected' : ''
                                            }}>Encrypted</option>
                                        <option value="uploading" {{ request('status')=='uploading' ? 'selected' : ''
                                            }}>Uploading</option>
                                        <option value="uploaded" {{ request('status')=='uploaded' ? 'selected' : '' }}>
                                            Uploaded</option>
                                        <option value="verified" {{ request('status')=='verified' ? 'selected' : '' }}>
                                            Verified</option>
                                        <option value="restored" {{ request('status')=='restored' ? 'selected' : '' }}>
                                            Restored</option>
                                        <option value="failed" {{ request('status')=='failed' ? 'selected' : '' }}>
                                            Failed</option>
                                    </select>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Source Type</label>
                                    <select name="source_type" class="form-select">
                                        <option value="">All Types</option>
                                        <option value="cover_sticker" {{ request('source_type')=='cover_sticker'
                                            ? 'selected' : '' }}>Cover Sticker</option>
                                        <option value="cover_thumb" {{ request('source_type')=='cover_thumb'
                                            ? 'selected' : '' }}>Cover Thumb</option>
                                        <option value="sticker" {{ request('source_type')=='sticker' ? 'selected' : ''
                                            }}>Sticker</option>
                                        <option value="sticker_thumb" {{ request('source_type')=='sticker_thumb'
                                            ? 'selected' : '' }}>Sticker Thumb</option>
                                    </select>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Search Text</label>
                                    <input type="text" name="search" class="form-control"
                                        placeholder="Filename, URL, or path..." value="{{ request('search') }}">
                                </div>

                                <div class="col-md-2 mb-3">
                                    <label class="form-label">&nbsp;</label>
                                    <div class="d-grid gap-2">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-search"></i> Search
                                        </button>
                                        <a href="{{ route('backup.search') }}" class="btn btn-secondary">
                                            <i class="fas fa-times"></i> Clear
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Results -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header bg-white py-3">
                        <h6 class="m-0 fw-bold text-primary">
                            <i class="fas fa-list"></i> Search Results
                            <span class="badge bg-primary">{{ $backups->total() }} found</span>
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-sm">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Source</th>
                                        <th>Filename</th>
                                        <th>Path</th>
                                        <th>Size</th>
                                        <th>Status</th>
                                        <th>Retry</th>
                                        <th>Updated</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($backups as $backup)
                                    <tr>
                                        <td>{{ $backup->id }}</td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $backup->source_type }}</span>
                                            <br>
                                            <small class="text-muted">ID: {{ $backup->source_id }}</small>
                                        </td>
                                        <td>
                                            <small>{{ Str::limit($backup->filename, 30) }}</small>
                                        </td>
                                        <td>
                                            <small class="text-muted">{{ Str::limit($backup->relative_path, 40)
                                                }}</small>
                                        </td>
                                        <td>{{ formatBytes($backup->file_size) }}</td>
                                        <td>{!! statusBadge($backup->status) !!}</td>
                                        <td>
                                            @if($backup->retry_count > 0)
                                            <span class="badge bg-warning">{{ $backup->retry_count }}</span>
                                            @else
                                            <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <small>{{ $backup->updated_at->format('Y-m-d H:i') }}</small>
                                            <br>
                                            <small class="text-muted">{{ $backup->updated_at->diffForHumans() }}</small>
                                        </td>
                                        <td>
                                            <a href="{{ route('backup.show', $backup->id) }}"
                                                class="btn btn-sm btn-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if(in_array($backup->status, ['uploaded', 'verified']))
                                            <button class="btn btn-sm btn-success"
                                                onclick="restoreBackup({{ $backup->id }})" title="Restore">
                                                <i class="fas fa-download"></i>
                                            </button>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="9" class="text-center text-muted py-4">
                                            <i class="fas fa-search fa-3x mb-3 d-block"></i>
                                            No backups found matching your search criteria.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if($backups->hasPages())
                        <div class="mt-3">
                            {{ $backups->links() }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function restoreBackup(id) {
        if (!confirm('Restore this backup to its original location?')) return;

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
$bytes /= (1 << (10 * $pow)); return round($bytes, 2) . ' ' . $units[$pow]; } function statusBadge($status) {
    $badges=[ 'pending'=> 'secondary',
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
    return "<span class='badge bg-{$color}'>{$status}</span>";
    }
    @endphp