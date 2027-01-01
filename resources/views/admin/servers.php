<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Server Management - FoxitiPortal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="/admin/servers"><i class="fas fa-server me-2"></i>Server Management</a>
            <div><a href="/admin/dashboard" class="btn btn-sm btn-outline-light">Admin Dashboard</a></div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <div class="row mb-4">
            <div class="col-md-8">
                <h2 class="fw-bold">Manage Servers</h2>
            </div>
            <div class="col-md-4 text-end">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createServerModal">
                    <i class="fas fa-plus me-1"></i> New Server
                </button>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>Name</th>
                                <th>IP Address</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($servers as $s): ?>
                            <tr>
                                <td class="fw-bold"><?= htmlspecialchars($s['name']) ?></td>
                                <td><code><?= htmlspecialchars($s['ip_address']) ?></code></td>
                                <td><?= htmlspecialchars($s['type']) ?></td>
                                <td>
                                    <form action="/admin/servers/<?= $s['id'] ?>/status" method="POST" class="d-flex gap-2">
                                        <input type="hidden" name="csrf_token" value="<?= \FoxitiPortal\Security\Csrf::generate() ?>">
                                        <select name="status" class="form-select form-select-sm" style="width:140px;">
                                            <option value="active" <?= $s['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                                            <option value="inactive" <?= $s['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                            <option value="maintenance" <?= $s['status'] === 'maintenance' ? 'selected' : '' ?>>Maintenance</option>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-outline-primary">Save</button>
                                    </form>
                                </td>
                                <td class="text-muted small"><?= htmlspecialchars($s['created_at'] ?? '') ?></td>
                                <td>
                                    <form action="/admin/servers/<?= $s['id'] ?>/delete" method="POST" style="display:inline;" onsubmit="return confirm('Delete this server?');">
                                        <input type="hidden" name="csrf_token" value="<?= \FoxitiPortal\Security\Csrf::generate() ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($servers)): ?>
                            <tr><td colspan="6" class="text-center text-muted">No servers configured.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Create Server Modal -->
    <div class="modal fade" id="createServerModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">New Server</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="/admin/servers" method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="csrf_token" value="<?= \FoxitiPortal\Security\Csrf::generate() ?>">
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Web Server 01" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">IP Address</label>
                            <input type="text" name="ip_address" class="form-control" placeholder="192.168.1.10" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Type</label>
                            <select name="type" class="form-select">
                                <option value="web">Web</option>
                                <option value="database">Database</option>
                                <option value="mail">Mail</option>
                                <option value="dns">DNS</option>
                                <option value="backup">Backup</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="maintenance">Maintenance</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Create</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
