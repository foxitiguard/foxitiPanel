<?php
// resources/views/admin/staff_create.php
use FoxitiPortal\Security\Csrf;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Staff Member - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow border-0">
                    <div class="card-header bg-primary text-white py-3">
                        <h4 class="mb-0"><i class="fa-solid fa-user-plus me-2"></i>Register New Staff Member</h4>
                    </div>
                    <div class="card-body p-4">
                        <form action="/admin/staff/store" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="csrf_token" value="<?= Csrf::generate() ?>">
                            <input type="hidden" name="staff_id" value="STF-<?= time() ?>">

                            <h5 class="text-primary mb-3"><i class="fa-solid fa-user me-2"></i>Personal & Contact Info</h5>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">Full Name*</label>
                                    <input type="text" name="full_name" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Date of Birth</label>
                                    <input type="date" name="dob" class="form-control">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Gender</label>
                                    <select name="gender" class="form-select">
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Blood Group</label>
                                    <select name="blood_group" class="form-select">
                                        <option value="A+">A+</option>
                                        <option value="A-">A-</option>
                                        <option value="B+">B+</option>
                                        <option value="B-">B-</option>
                                        <option value="O+">O+</option>
                                        <option value="O-">O-</option>
                                        <option value="AB+">AB+</option>
                                        <option value="AB-">AB-</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">NID / Passport</label>
                                    <input type="text" name="nid_passport" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Mobile Number*</label>
                                    <input type="text" name="mobile" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email Address*</label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Present Address</label>
                                    <textarea name="present_address" class="form-control" rows="2"></textarea>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Permanent Address</label>
                                    <textarea name="permanent_address" class="form-control" rows="2"></textarea>
                                </div>
                            </div>

                            <h5 class="text-primary mb-3"><i class="fa-solid fa-briefcase me-2"></i>Employment & Department Details</h5>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">Designation*</label>
                                    <input type="text" name="designation" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Department*</label>
                                    <input type="text" name="department" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Date of Joining*</label>
                                    <input type="date" name="date_of_joining" class="form-control" value="<?= date('Y-m-d') ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Employment Type</label>
                                    <select name="employment_type" class="form-select">
                                        <option value="Full-Time">Full-Time</option>
                                        <option value="Part-Time">Part-Time</option>
                                        <option value="Contractual">Contractual</option>
                                        <option value="Intern">Intern</option>
                                    </select>
                                </div>
                            </div>

                            <h5 class="text-primary mb-3"><i class="fa-solid fa-file-arrow-up me-2"></i>Documents & Scans</h5>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">Staff Photograph</label>
                                    <input type="file" name="photo" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">CV / Resume</label>
                                    <input type="file" name="cv" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">NID Scan</label>
                                    <input type="file" name="nid_copy" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Certificates</label>
                                    <input type="file" name="certificate" class="form-control">
                                </div>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="/admin/staff" class="btn btn-secondary"><i class="fa-solid fa-arrow-left me-1"></i> Back</a>
                                <button type="submit" class="btn btn-success px-4"><i class="fa-solid fa-check me-1"></i> Save Staff Member</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
