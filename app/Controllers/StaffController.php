<?php
declare(strict_types=1);

namespace FoxitiPortal\Controllers;

use FoxitiPortal\Core\View;
use FoxitiPortal\Core\Database;
use FoxitiPortal\Models\Staff;
use FoxitiPortal\Models\Notification;
use FoxitiPortal\Security\Csrf;

final class StaffController
{
    private Database $db;
    private Staff $staffModel;

    public function __construct()
    {
        $this->db = new Database(require dirname(__DIR__, 2) . '/config/database.php');
        $this->staffModel = new Staff();
    }

    public function adminIndex(): void
    {
        $staffMembers = $this->staffModel->getAll();
        View::render('admin.staff_index', ['staffMembers' => $staffMembers]);
    }

    public function createForm(): void
    {
        View::render('admin.staff_create');
    }

    public function store(): void
    {
        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            http_response_code(419);
            echo 'CSRF token mismatch';
            exit;
        }

        $staffId = $_POST['staff_id'] ?? 'STF-' . time();
        $uploadDir = dirname(__DIR__, 2) . '/storage/staff/' . $staffId;
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $documentPaths = [];
        foreach (['photo', 'cv', 'nid_copy', 'certificate'] as $field) {
            if (isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK) {
                $ext = pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION);
                $filename = $field . '_' . time() . '.' . $ext;
                move_uploaded_file($_FILES[$field]['tmp_name'], $uploadDir . '/' . $filename);
                $documentPaths[$field] = 'storage/staff/' . $staffId . '/' . $filename;
            }
        }

        // Generate PDF, QR Code, and Barcode placeholders
        $pdfDir = dirname(__DIR__, 2) . '/storage/staff_pdf';
        if (!is_dir($pdfDir)) mkdir($pdfDir, 0755, true);
        $pdfPath = 'storage/staff_pdf/' . $staffId . '.pdf';
        file_put_contents(dirname(__DIR__, 2) . '/' . $pdfPath, "Staff Verification Report - " . $_POST['full_name']);

        $data = [
            'staff_id' => $staffId,
            'full_name' => $_POST['full_name'] ?? '',
            'dob' => $_POST['dob'] ?? date('Y-m-d'),
            'gender' => $_POST['gender'] ?? 'Male',
            'blood_group' => $_POST['blood_group'] ?? '',
            'nid_passport' => $_POST['nid_passport'] ?? '',
            'mobile' => $_POST['mobile'] ?? '',
            'email' => $_POST['email'] ?? '',
            'present_address' => $_POST['present_address'] ?? '',
            'permanent_address' => $_POST['permanent_address'] ?? '',
            'emergency_name' => $_POST['emergency_name'] ?? null,
            'emergency_relationship' => $_POST['emergency_relationship'] ?? null,
            'emergency_phone' => $_POST['emergency_phone'] ?? null,
            'designation' => $_POST['designation'] ?? '',
            'department' => $_POST['department'] ?? '',
            'date_of_joining' => $_POST['date_of_joining'] ?? date('Y-m-d'),
            'employment_type' => $_POST['employment_type'] ?? 'Full-Time',
            'highest_degree' => $_POST['highest_degree'] ?? null,
            'previous_experience' => $_POST['previous_experience'] ?? null,
            'skills' => $_POST['skills'] ?? null,
            'bank_name' => $_POST['bank_name'] ?? null,
            'account_number' => $_POST['account_number'] ?? null,
            'routing_number' => $_POST['routing_number'] ?? null,
            'mobile_banking' => $_POST['mobile_banking'] ?? null,
            'document_paths' => $documentPaths,
            'qr_code_path' => 'https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=' . urlencode('https://portal.foxitiguard.com/staff/verify/' . $staffId),
            'barcode_path' => 'https://bwipjs-api.metafloor.com/?bcid=code128&text=' . $staffId,
            'pdf_path' => $pdfPath,
            'status' => 'Active'
        ];

        $this->staffModel->create($data);

        // Send Email Notification to Staff
        // (Placeholder using Notification model or mail)

        header('Location: /admin/staff');
        exit;
    }

    public function verify(string $staffId): void
    {
        $staff = $this->staffModel->findByStaffId($staffId);
        if (!$staff) {
            http_response_code(404);
            echo 'Staff not found';
            exit;
        }

        // Render public verification page showing only starred (*) fields:
        // Full Name*, Mobile*, Email*, Designation*, Department*, Date of Joining*, Staff ID*
        View::render('staff.verify', ['staff' => $staff]);
    }
}
