<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Currency Management - FoxitiPortal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="/admin/currencies"><i class="fas fa-coins me-2"></i>Currency Management</a>
            <div><a href="/admin/dashboard" class="btn btn-sm btn-outline-light">Admin Dashboard</a></div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <div class="row mb-4">
            <div class="col-md-8">
                <h2 class="fw-bold">Manage Currencies</h2>
            </div>
            <div class="col-md-4 text-end">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createCurrencyModal">
                    <i class="fas fa-plus me-1"></i> New Currency
                </button>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>Code</th>
                                <th>Name</th>
                                <th>Symbol</th>
                                <th>Exchange Rate</th>
                                <th>Default</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($currencies as $c): ?>
                            <tr>
                                <td class="fw-bold"><?= htmlspecialchars($c['code']) ?></td>
                                <td><?= htmlspecialchars($c['name']) ?></td>
                                <td><?= htmlspecialchars($c['symbol']) ?></td>
                                <td>
                                    <form action="/admin/currencies/<?= $c['id'] ?>/rate" method="POST" class="d-flex gap-2">
                                        <input type="hidden" name="csrf_token" value="<?= \FoxitiPortal\Security\Csrf::generate() ?>">
                                        <input type="number" name="exchange_rate" step="0.000001" value="<?= $c['exchange_rate'] ?>" class="form-control form-control-sm" style="width:140px;">
                                        <button type="submit" class="btn btn-sm btn-outline-primary">Update</button>
                                    </form>
                                </td>
                                <td>
                                    <?php if ($c['is_default']): ?>
                                        <span class="badge bg-success">Default</span>
                                    <?php else: ?>
                                        <form action="/admin/currencies/<?= $c['id'] ?>/default" method="POST" style="display:inline;">
                                            <input type="hidden" name="csrf_token" value="<?= \FoxitiPortal\Security\Csrf::generate() ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-secondary">Set Default</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!$c['is_default']): ?>
                                    <form action="/admin/currencies/<?= $c['id'] ?>/delete" method="POST" style="display:inline;" onsubmit="return confirm('Delete this currency?');">
                                        <input type="hidden" name="csrf_token" value="<?= \FoxitiPortal\Security\Csrf::generate() ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                    </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($currencies)): ?>
                            <tr><td colspan="6" class="text-center text-muted">No currencies configured.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Create Currency Modal -->
    <div class="modal fade" id="createCurrencyModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">New Currency</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="/admin/currencies/create" method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="csrf_token" value="<?= \FoxitiPortal\Security\Csrf::generate() ?>">
                        <div class="mb-3">
                            <label class="form-label">Code</label>
                            <input type="text" name="code" class="form-control" placeholder="USD" maxlength="10" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" placeholder="US Dollar" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Symbol</label>
                            <input type="text" name="symbol" class="form-control" placeholder="$" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Exchange Rate</label>
                            <input type="number" name="exchange_rate" step="0.000001" value="1.000000" class="form-control" required>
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
