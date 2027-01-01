<?php
declare(strict_types=1);

namespace FoxitiPortal\Services;

/**
 * CardPdfGenerator
 * Natively generates CR80 ISO 7810 ATM-style membership cards (85.60mm x 53.98mm)
 * 300 DPI equivalent rendering via GD image canvas + raw minimal PDF 1.4 output.
 * Front and Back card PDFs generated separately with embedded font rendering & print-safe layout.
 */
final class CardPdfGenerator
{
    private string $fontRegular;
    private string $fontBold;

    public function __construct()
    {
        $this->fontRegular = 'C:/Windows/Fonts/arial.ttf';
        $this->fontBold = 'C:/Windows/Fonts/arialbd.ttf';
    }

    /**
     * Render CR80 Front Card PDF
     */
    public function generateFront(array $cardData, string $outputPath): void
    {
        // 300 DPI CR80: 85.6mm = ~1011px, 53.98mm = ~638px
        $width = 1011;
        $height = 638;

        $im = imagecreatetruecolor($width, $height);

        // Palette & Branding colors (Foxitiguard theme: dark red / black / gold accent / white)
        $bgDark = imagecolorallocate($im, 18, 24, 38);
        $redPrimary = imagecolorallocate($im, 220, 38, 38);
        $goldAccent = imagecolorallocate($im, 234, 179, 8);
        $white = imagecolorallocate($im, 255, 255, 255);
        $muted = imagecolorallocate($im, 156, 163, 175);
        $cardBg = imagecolorallocate($im, 30, 41, 59);

        // Fill background
        imagefill($im, 0, 0, $bgDark);

        // Header curve / accent bar
        imagefilledrectangle($im, 0, 0, $width, 110, $redPrimary);
        imagefilledrectangle($im, 0, 105, $width, 110, $goldAccent);

        // Company Brand Text
        $this->drawText($im, 28, 0, 40, 65, $white, $this->fontBold, "FOXITIGUARD MEMBERSHIP");
        $this->drawText($im, 14, 0, 40, 92, $goldAccent, $this->fontRegular, "DIGITAL MEMBER CARD");

        // Member Photo or Placeholder Box
        $photoX = 50;
        $photoY = 160;
        $photoW = 200;
        $photoH = 250;
        imagefilledrectangle($im, $photoX, $photoY, $photoX + $photoW, $photoY + $photoH, $cardBg);
        imagerectangle($im, $photoX, $photoY, $photoX + $photoW, $photoY + $photoH, $goldAccent);

        $photoLoaded = false;
        if (!empty($cardData['photo_path'])) {
            $absPhoto = dirname(__DIR__, 2) . '/' . ltrim($cardData['photo_path'], '/');
            if (file_exists($absPhoto)) {
                $srcImg = @imagecreatefromstring((string)file_get_contents($absPhoto));
                if ($srcImg) {
                    imagecopyresampled($im, $srcImg, $photoX + 2, $photoY + 2, 0, 0, $photoW - 4, $photoH - 4, imagesx($srcImg), imagesy($srcImg));
                    imagedestroy($srcImg);
                    $photoLoaded = true;
                }
            }
        }
        if (!$photoLoaded) {
            $this->drawText($im, 16, 0, $photoX + 50, $photoY + 130, $muted, $this->fontBold, "PHOTO");
        }

        // Member Info Section
        $infoX = 290;
        $fullName = strtoupper(($cardData['first_name'] ?? '') . ' ' . ($cardData['last_name'] ?? ''));
        $memberCode = $cardData['member_id'] ?? 'MEM-00000';
        $categoryName = strtoupper($cardData['category_name'] ?? 'STANDARD MEMBER');
        $validUntil = date('d M Y', strtotime($cardData['expires_at'] ?? '+1 year'));

        $this->drawText($im, 14, 0, $infoX, 175, $muted, $this->fontRegular, "MEMBER NAME");
        $this->drawText($im, 24, 0, $infoX, 215, $white, $this->fontBold, $fullName);

        $this->drawText($im, 14, 0, $infoX, 265, $muted, $this->fontRegular, "MEMBER ID");
        $this->drawText($im, 20, 0, $infoX, 300, $goldAccent, $this->fontBold, $memberCode);

        $this->drawText($im, 14, 0, $infoX, 350, $muted, $this->fontRegular, "MEMBERSHIP TYPE");
        $this->drawText($im, 18, 0, $infoX, 385, $white, $this->fontBold, $categoryName);

        $this->drawText($im, 14, 0, $infoX, 435, $muted, $this->fontRegular, "VALID THRU");
        $this->drawText($im, 18, 0, $infoX, 470, $goldAccent, $this->fontBold, $validUntil);

        // QR Code Section on Front (Right side)
        $qrSize = 180;
        $qrX = $width - $qrSize - 50;
        $qrY = 160;

        // Fetch & draw QR code image from api.qrserver.com or fallback placeholder
        $qrUrl = $cardData['qr_code_path'] ?? null;
        $qrDrawn = false;
        if ($qrUrl) {
            $qrData = @file_get_contents($qrUrl);
            if ($qrData) {
                $qrImg = @imagecreatefromstring($qrData);
                if ($qrImg) {
                    imagefilledrectangle($im, $qrX - 5, $qrY - 5, $qrX + $qrSize + 5, $qrY + $qrSize + 5, $white);
                    imagecopyresampled($im, $qrImg, $qrX, $qrY, 0, 0, $qrSize, $qrSize, imagesx($qrImg), imagesy($qrImg));
                    imagedestroy($qrImg);
                    $qrDrawn = true;
                }
            }
        }
        if (!$qrDrawn) {
            imagefilledrectangle($im, $qrX, $qrY, $qrX + $qrSize, $qrY + $qrSize, $white);
            $this->drawText($im, 14, 0, $qrX + 40, $qrY + 95, $bgDark, $this->fontBold, "SECURE QR");
        }

        // Bottom Card Number strip
        $cardNumber = $cardData['card_number'] ?? 'FMC-2026-000000';
        imagefilledrectangle($im, 0, $height - 80, $width, $height, imagecolorallocate($im, 10, 15, 26));
        $this->drawText($im, 20, 0, 40, $height - 30, $white, $this->fontBold, "CARD NO: " . $cardNumber);
        $this->drawText($im, 12, 0, $width - 320, $height - 30, $goldAccent, $this->fontRegular, "VERIFIABLE DIGITAL PASSPORT");

        // Convert GD Canvas to JPEG binary
        ob_start();
        imagejpeg($im, null, 95);
        $jpgBinary = ob_get_clean();
        imagedestroy($im);

        // Package into minimal valid PDF 1.4 container wrapper
        $this->writePdfFile($jpgBinary, $width, $height, $outputPath);
    }

    /**
     * Render CR80 Back Card PDF
     */
    public function generateBack(array $cardData, string $outputPath): void
    {
        $width = 1011;
        $height = 638;

        $im = imagecreatetruecolor($width, $height);

        $bgDark = imagecolorallocate($im, 18, 24, 38);
        $redPrimary = imagecolorallocate($im, 220, 38, 38);
        $goldAccent = imagecolorallocate($im, 234, 179, 8);
        $white = imagecolorallocate($im, 255, 255, 255);
        $muted = imagecolorallocate($im, 156, 163, 175);
        $magneticStrip = imagecolorallocate($im, 30, 30, 30);
        $signatureBox = imagecolorallocate($im, 240, 240, 240);
        $darkText = imagecolorallocate($im, 20, 20, 20);

        imagefill($im, 0, 0, $bgDark);

        // Magnetic Strip representation
        imagefilledrectangle($im, 0, 40, $width, 130, $magneticStrip);

        // Signature Strip
        imagefilledrectangle($im, 50, 170, 600, 250, $signatureBox);
        $this->drawText($im, 12, 0, 60, 215, $darkText, $this->fontRegular, "AUTHORIZED SIGNATURE — NOT TRANSFERABLE");

        // Security Code / Token box
        $tokenShort = strtoupper(substr($cardData['token'] ?? bin2hex(random_bytes(4)), 0, 8));
        imagefilledrectangle($im, 620, 170, 780, 250, $goldAccent);
        $this->drawText($im, 16, 0, 640, 218, $darkText, $this->fontBold, $tokenShort);

        // Terms and Conditions text
        $termsY = 310;
        $this->drawText($im, 14, 0, 50, $termsY, $goldAccent, $this->fontBold, "TERMS AND CONDITIONS");

        $lines = [
            "1. This card is property of Foxitiguard Portal and is issued for official identification.",
            "2. Scan QR code or present card for instant secure status verification & partner benefits.",
            "3. If found, please return to Foxitiguard Admin Office or call support at +880 1700-000000.",
            "4. Unauthorized use, copying or alteration is strictly prohibited.",
        ];
        foreach ($lines as $idx => $line) {
            $this->drawText($im, 12, 0, 50, $termsY + 35 + ($idx * 28), $white, $this->fontRegular, $line);
        }

        // Contact / Issuer Footer
        imagefilledrectangle($im, 0, $height - 70, $width, $height, $redPrimary);
        $this->drawText($im, 14, 0, 50, $height - 28, $white, $this->fontBold, "FOXITIGUARD PORTAL — OFFICIAL MEMBERSHIP PASSPORT");
        $this->drawText($im, 12, 0, $width - 320, $height - 28, $white, $this->fontRegular, "SUPPORT: support@foxitiguard.com");

        ob_start();
        imagejpeg($im, null, 95);
        $jpgBinary = ob_get_clean();
        imagedestroy($im);

        $this->writePdfFile($jpgBinary, $width, $height, $outputPath);
    }

    private function drawText($im, float $size, float $angle, int $x, int $y, int $color, string $fontFile, string $text): void
    {
        if (file_exists($fontFile)) {
            imagettftext($im, $size, $angle, $x, $y, $color, $fontFile, $text);
        } else {
            // Fallback to built-in GD font
            imagestring($im, 5, $x, $y - 15, $text, $color);
        }
    }

    /**
     * Wrap JPEG image inside a clean, specification-compliant PDF 1.4 document wrapper.
     */
    private function writePdfFile(string $jpgData, int $imgWidth, int $imgHeight, string $outputPath): void
    {
        // PDF dimensions in points (1 pt = 1/72 inch). CR80 is 242.6 x 153.0 pt.
        $pdfWidthPt = 242.6;
        $pdfHeightPt = 153.0;

        $jpgLen = strlen($jpgData);

        $objects = [];
        $offsets = [];

        $pdf = "%PDF-1.4\n";
        $pdf .= "%\xE2\xE3\xCF\xD3\n";

        // Obj 1: Catalog
        $offsets[1] = strlen($pdf);
        $pdf .= "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n";

        // Obj 2: Pages
        $offsets[2] = strlen($pdf);
        $pdf .= "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n";

        // Obj 3: Page
        $offsets[3] = strlen($pdf);
        $pdf .= sprintf("3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %.2f %.2f] /Resources << /XObject << /Im1 4 0 R >> >> /Contents 5 0 R >>\nendobj\n", $pdfWidthPt, $pdfHeightPt);

        // Obj 4: Image XObject
        $offsets[4] = strlen($pdf);
        $pdf .= sprintf("4 0 obj\n<< /Type /XObject /Subtype /Image /Width %d /Height %d /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length %d >>\nstream\n", $imgWidth, $imgHeight, $jpgLen);
        $pdf .= $jpgData;
        $pdf .= "\nendstream\nendobj\n";

        // Obj 5: Contents stream drawing image full page
        $streamContent = sprintf("q %.2f 0 0 %.2f 0 0 cm /Im1 Do Q", $pdfWidthPt, $pdfHeightPt);
        $streamLen = strlen($streamContent);

        $offsets[5] = strlen($pdf);
        $pdf .= sprintf("5 0 obj\n<< /Length %d >>\nstream\n%s\nendstream\nendobj\n", $streamLen, $streamContent);

        // Xref table
        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 6\n";
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i <= 5; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= sprintf("trailer\n<< /Size 6 /Root 1 0 R >>\nstartxref\n%d\n%%%%EOF", $xrefOffset);

        $dir = dirname($outputPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        file_put_contents($outputPath, $pdf);
    }
}
