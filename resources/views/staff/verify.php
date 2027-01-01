<?php
// resources/views/staff/verify.php
/** @var array $staff */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Staff Verification - <?= htmlspecialchars($staff['full_name']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card shadow border-0 text-center p-4">
                    <h2 class="text-success mb-3"><i class="fa-solid fa-circle-check"></i> Verified Staff Member</h2>
                    <hr>
                    <div class="text-start">
                        <p><strong>Staff ID*:</strong> <?= htmlspecialchars($staff['staff_id']) ?></p>
                        <p><strong>Full Name*:</strong> <?= htmlspecialchars($staff['full_name']) ?></p>
                        <p><strong>Designation*:</strong> <?= htmlspecialchars($staff['designation']) ?></p>
                        <p><strong>Department*:</strong> <?= htmlspecialchars($staff['department']) ?></p>
                        <p><strong>Mobile*:</strong> <?= htmlspecialchars($staff['mobile']) ?></p>
                        <p><strong>Email*:</strong> <?= htmlspecialchars($staff['email']) ?></p>
                        <p><strong>Date of Joining*:</strong> <?= htmlspecialchars($staff['date_of_joining']) ?></p>
                    </div>
                    <div class="mt-4">
                        <img src="<?= htmlspecialchars($staff['qr_code_path']) ?>" alt="QR Code" class="img-fluid" style="max-width: 150px;">
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
