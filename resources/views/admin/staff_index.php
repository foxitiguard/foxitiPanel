<?php
// resources/views/admin/staff_index.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Staff Verification & Management - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fa-solid fa-id-card text-primary me-2"></i>Staff Verification Management</h2>
            <a href="/admin/staff/create" class="btn btn-primary"><i class="fa-solid fa-plus me-1"></i> Add New Staff Member</a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>Staff ID*</th>
                                <th>Full Name*</th>
                                <th>Designation*</th>
                                <th>Department*</th>
                                <th>Mobile*</th>
                                <th>Date of Joining*</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($staffMembers)): ?>
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">No staff members found.</td>
                            </tr>
                            <?php else: ?>
                            <?php foreach ($staffMembers as $s): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($s['staff_id']) ?></strong></td>
                                <td><?= htmlspecialchars($s['full_name']) ?></td>
                                <td><?= htmlspecialchars($s['designation']) ?></td>
                                <td><span class="badge bg-secondary"><?= htmlspecialchars($s['department']) ?></span></td>
                                <td><?= htmlspecialchars($s['mobile']) ?></td>
                                <td><?= htmlspecialchars($s['date_of_joining']) ?></td>
                                <td>
                                    <span class="badge bg-<?= $s['status'] === 'Active' ? 'success' : 'danger' ?>">
                                        <?= htmlspecialchars($s['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="/staff/verify/<?= htmlspecialchars($s['staff_id']) ?>" target="_blank" class="btn btn-sm btn-outline-info me-1" title="Public QR Profile">
                                        <i class="fa-solid fa-qrcode"></i> Scan
                                    </a>
                                    <a href="/admin/staff/print/<?= htmlspecialchars($s['staff_id']) ?>" target="_blank" class="btn btn-sm btn-outline-primary" title="Print ID Card">
                                        <i class="fa-solid fa-print"></i> ID Card
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
