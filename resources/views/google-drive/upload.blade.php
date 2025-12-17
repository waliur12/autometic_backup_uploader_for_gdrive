<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Google Drive Backup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-dark text-white">
                        <h4 class="text-center">Google Drive Encrypted Backup</h4>
                    </div>

                    <div class="card-body">

                        @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif

                        {{-- <div class="mb-3">
                            <a href="{{ route('google-drive.test') }}" class="btn btn-info btn-sm" target="_blank">
                                View All Uploaded Files
                            </a>
                        </div> --}}

                        <form id="backupForm">
                            <div class="mb-3">
                                <label class="form-label">File Path (Local or URL)</label>
                                <input type="text" id="file_path" name="file_path" class="form-control" required>
                                <small class="text-muted">
                                    Examples:<br>
                                    • Local: C:/Users/UseR/Downloads/image.jpg<br>
                                    • File URL: file:///C:/Users/UseR/Downloads/image.jpg<br>
                                    • Web URL: https://example.com/photo.png
                                </small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">File Name</label>
                                <input type="text" id="file_name" name="file_name" class="form-control" required>
                                <small class="text-muted">Name for the file (without extension)</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Folder Name (Optional)</label>
                                <input type="text" id="folder_name" name="folder_name" class="form-control"
                                    placeholder="Encrypted Backups" value="Encrypted Backups">
                                <small class="text-muted">
                                    Will create folder if it doesn't exist. Leave as default or change to organize your
                                    files.
                                </small>
                            </div>

                            <button type="submit" class="btn btn-success">
                                <span id="uploadText">Backup File</span>
                                <span id="uploadSpinner" class="spinner-border spinner-border-sm d-none"
                                    role="status"></span>
                            </button>
                        </form>

                        <div id="result" class="mt-4"></div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // UPLOAD + ENCRYPT + BACKUP
        document.getElementById('backupForm').addEventListener('submit', function (e) {
            e.preventDefault();

            const uploadText = document.getElementById('uploadText');
            const uploadSpinner = document.getElementById('uploadSpinner');
            const submitBtn = e.target.querySelector('button[type="submit"]');

            // Show loading state
            uploadText.textContent = 'Uploading...';
            uploadSpinner.classList.remove('d-none');
            submitBtn.disabled = true;

            const data = {
                file_path: document.getElementById('file_path').value,
                file_name: document.getElementById('file_name').value,
                folder_name: document.getElementById('folder_name').value
            };

            fetch('/api/google-drive/backup', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify(data)
            })
                .then(res => res.json())
                .then(data => {
                    let output = document.getElementById('result');

                    // Reset button state
                    uploadText.textContent = 'Backup File';
                    uploadSpinner.classList.add('d-none');
                    submitBtn.disabled = false;

                    if (data.error) {
                        output.innerHTML = `<div class="alert alert-danger"><strong>Error:</strong> ${data.error}</div>`;
                        return;
                    }

                    output.innerHTML = `
                        <div class="alert alert-success">
                            <h5><strong>✓ Backup Successful!</strong></h5>

                            <table class="table table-sm table-bordered mt-3">
                                <tr>
                                    <th width="40%">File ID:</th>
                                    <td><code>${data.file_id}</code></td>
                                </tr>
                                <tr>
                                    <th>IV (Keep Safe!):</th>
                                    <td><code class="text-danger">${data.iv}</code></td>
                                </tr>
                                <tr>
                                    <th>Original Size:</th>
                                    <td>${formatBytes(data.original_size)}</td>
                                </tr>
                                <tr>
                                    <th>Encrypted Size:</th>
                                    <td>${formatBytes(data.encrypted_size)}</td>
                                </tr>
                                <tr>
                                    <th>Folder:</th>
                                    <td>${data.folder_name || 'Encrypted Backups'}</td>
                                </tr>
                            </table>

                            <div class="d-flex gap-2 mt-3">
                                <button class="btn btn-primary btn-sm"
                                    onclick="downloadFile('${data.file_id}', '${data.iv}', '${data.original_name}')">
                                    📥 Download & Decrypt
                                </button>

                                ${data.verify_url ? `
                                <a href="${data.verify_url}" target="_blank" class="btn btn-info btn-sm">
                                    🔍 Verify in Drive
                                </a>
                                ` : ''}
                            </div>

                            <div class="alert alert-warning mt-3 mb-0">
                                <small><strong>⚠️ Important:</strong> Save the IV code above! You need it to decrypt this file.</small>
                            </div>
                        </div>
                    `;
                })
                .catch(err => {
                    console.error(err);

                    // Reset button state
                    uploadText.textContent = 'Backup File';
                    uploadSpinner.classList.add('d-none');
                    submitBtn.disabled = false;

                    document.getElementById('result').innerHTML =
                        '<div class="alert alert-danger"><strong>Error:</strong> Backup failed! Check console for details.</div>';
                });
        });

        // DOWNLOAD + DECRYPT
        function downloadFile(fileId, iv, name) {
            const btn = event.target;
            const originalText = btn.innerHTML;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Downloading...';
            btn.disabled = true;

            fetch('/api/google-drive/download', {
                method: 'POST',
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ file_id: fileId, iv: iv })
            })
                .then((response) => {
                    if (!response.ok) {
                        throw new Error('Download failed');
                    }
                    return response.blob();
                })
                .then((blob) => {
                    const url = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = name || "decrypted_file";
                    document.body.appendChild(a);
                    a.click();
                    a.remove();
                    window.URL.revokeObjectURL(url);

                    btn.innerHTML = originalText;
                    btn.disabled = false;
                })
                .catch((error) => {
                    console.error(error);
                    alert('Error downloading decrypted file!');

                    btn.innerHTML = originalText;
                    btn.disabled = false;
                });
        }

        // Format bytes to human readable
        function formatBytes(bytes, decimals = 2) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const dm = decimals < 0 ? 0 : decimals;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
        }
    </script>
</body>

</html>
