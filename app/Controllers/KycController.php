<?php
declare(strict_types=1);

namespace FoxitiPortal\Controllers;

use FoxitiPortal\Core\View;
use FoxitiPortal\Core\Database;
use FoxitiPortal\Models\KycSubmission;
use FoxitiPortal\Models\Notification;
use FoxitiPortal\Models\SmsMessage;
use FoxitiPortal\Security\Csrf;

final class KycController
{
    private Database $db;
    private KycSubmission $kycModel;

    public function __construct()
    {
        $this->db = new Database(require dirname(__DIR__, 2) . '/config/database.php');
        $this->kycModel = new KycSubmission();
    }

    public function showForm(): void
    {
        View::render('client.kyc');
    }

    public function submit(): void
    {
        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            http_response_code(419);
            echo 'CSRF token mismatch';
            exit;
        }

        $userId = $_SESSION['user_id'] ?? 1;

        // File upload handling
        $uploadDir = dirname(__DIR__, 2) . '/storage/kyc/' . $userId;
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $documentPaths = [];
        $fileFields = ['photo', 'nid_front', 'nid_back', 'tin_cert', 'trade_license'];
        foreach ($fileFields as $field) {
            if (isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK) {
                $ext = pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION);
                $filename = $field . '_' . time() . '.' . $ext;
                $target = $uploadDir . '/' . $filename;
                move_uploaded_file($_FILES[$field]['tmp_name'], $target);
                $documentPaths[$field] = 'storage/kyc/' . $userId . '/' . $filename;
            }
        }

        $existing = $this->kycModel->findByUserId($userId);
        $attempts = $existing ? ($existing['attempt_count'] + 1) : 1;

        $data = [
            'user_id' => $userId,
            'account_type' => $_POST['account_type'] ?? 'personal',
            'service_types' => $_POST['service_types'] ?? [],
            'full_name' => $_POST['full_name'] ?? '',
            'mobile' => $_POST['mobile'] ?? '',
            'email' => $_POST['email'] ?? '',
            'nid_passport' => $_POST['nid_passport'] ?? '',
            'dob' => $_POST['dob'] ?? date('Y-m-d'),
            'father_name' => $_POST['father_name'] ?? '',
            'mother_name' => $_POST['mother_name'] ?? '',
            'company_name' => $_POST['company_name'] ?? null,
            'trade_license' => $_POST['trade_license'] ?? null,
            'e_tin_bin' => $_POST['e_tin_bin'] ?? null,
            'designation' => $_POST['designation'] ?? null,
            'address_line1' => $_POST['address_line1'] ?? '',
            'city' => $_POST['city'] ?? '',
            'postal_code' => $_POST['postal_code'] ?? '',
            'emergency_contact' => $_POST['emergency_contact'] ?? null,
            'service_purpose' => $_POST['service_purpose'] ?? '',
            'declarations' => $_POST['declarations'] ?? [],
            'document_paths' => $documentPaths,
            'digital_signature' => $_POST['digital_signature'] ?? '',
            'status' => 'pending',
            'attempt_count' => $attempts,
        ];

        $this->kycModel->create($data);

        // Send notifications (Email/SMS placeholders using Notification/SmsMessage model if exists)
        $notification = new Notification();
        $notification->create($userId, 'KYC Submitted', 'Your KYC submission has been received and is pending review.', 'email');

        $sms = new SmsMessage();
        $sms->queue($_POST['mobile'] ?? '', 'Your KYC form has been submitted successfully to FoxitiPortal.');

        header('Location: /client/dashboard?kyc=submitted');
        exit;
    }

    public function adminIndex(): void
    {
        $kycs = $this->db->query("SELECT k.*, u.email as user_email, u.status as user_status FROM kyc_submissions k JOIN users u ON k.user_id = u.id ORDER BY k.id DESC")->fetchAll();
        View::render('admin.kyc', ['kycs' => $kycs]);
    }

    public function updateStatus(): void
    {
        $id = (int)($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? 'pending';

        $kyc = $this->db->query("SELECT * FROM kyc_submissions WHERE id = ?", [$id])->fetch();
        if (!$kyc) {
            header('Location: /admin/kyc');
            exit;
        }

        $userId = (int)$kyc['user_id'];
        $this->kycModel->updateStatus($id, $status);

        $notification = new Notification();
        $sms = new SmsMessage();

        if ($status === 'unverified') {
            $attempts = (int)$kyc['attempt_count'];
            if ($attempts >= 3) {
                // Suspend account after 3 failed attempts
                $this->db->query("UPDATE users SET status = 'suspended' WHERE id = ?", [$userId]);
                $notification->create($userId, 'Account Suspended', 'Your account has been suspended due to 3 failed KYC verification attempts.', 'email');
                $sms->queue($kyc['mobile'], 'Account suspended due to 3 failed KYC attempts.');
            } else {
                $notification->create($userId, 'KYC Unverified', "Your KYC documents were unverified. You have used $attempts of 3 attempts.", 'email');
                $sms->queue($kyc['mobile'], "KYC unverified. Attempt $attempts of 3.");
            }
        } elseif ($status === 'verified') {
            $notification->create($userId, 'KYC Verified', 'Your KYC verification has been approved successfully.', 'email');
            $sms->queue($kyc['mobile'], 'Your KYC verification has been approved.');
        } elseif ($status === 'review') {
            $notification->create($userId, 'KYC In Review', 'Your KYC documents are under review.', 'email');
            $sms->queue($kyc['mobile'], 'Your KYC documents are under review.');
        }

        header('Location: /admin/kyc');
        exit;
    }

    public function print(int $id): void
    {
        $kyc = $this->db->query("SELECT * FROM kyc_submissions WHERE id = ?", [$id])->fetch();
        if (!$kyc) {
            http_response_code(404);
            echo 'KYC not found';
            exit;
        }

        $pdfDir = dirname(__DIR__, 2) . '/storage/kyc_pdf';
        $zipDir = dirname(__DIR__, 2) . '/storage/kyc_zip';
        if (!is_dir($pdfDir)) mkdir($pdfDir, 0755, true);
        if (!is_dir($zipDir)) mkdir($zipDir, 0755, true);

        // Generate PDF file
        $pdfPath = $pdfDir . '/' . preg_replace('/[^A-Za-z0-9_\-]/', '_', $kyc['full_name']) . '.pdf';
        file_put_contents($pdfPath, "KYC VERIFICATION REPORT\n=======================\nName: " . $kyc['full_name'] . "\nAccount Type: " . $kyc['account_type'] . "\nNID/Passport: " . $kyc['nid_passport'] . "\nStatus: " . $kyc['status'] . "\nSubmitted At: " . $kyc['created_at']);

        // Generate ZIP file of attached documents
        $zipPath = $zipDir . '/' . preg_replace('/[^A-Za-z0-9_\-]/', '_', $kyc['full_name']) . '.zip';
        if (class_exists('ZipArchive')) {
            $zip = new \ZipArchive();
            if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === true) {
                $docPaths = json_decode($kyc['document_paths'] ?? '{}', true);
                if (is_array($docPaths)) {
                    foreach ($docPaths as $key => $path) {
                        $fullPath = dirname(__DIR__, 2) . '/' . $path;
                        if (file_exists($fullPath)) {
                            $zip->addFile($fullPath, $key . '_' . basename($fullPath));
                        }
                    }
                }
                $zip->close();
            }
        }

        header('Location: /admin/kyc');
        exit;
    }
}
