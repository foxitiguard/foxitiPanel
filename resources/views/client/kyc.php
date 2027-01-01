<?php
$content = "<h1>KYC Verification</h1><p>Please complete your KYC verification to access all services.</p>";
require __DIR__ . '/../layouts/app.php';
?>

<div class="max-w-4xl mx-auto py-8">
    <form method="POST" action="/kyc/submit" enctype="multipart/form-data" class="bg-white p-6 rounded shadow">
        <h2 class="text-xl font-bold mb-4">1. Account Type</h2>
        <div class="grid grid-cols-2 gap-4">
            <select name="account_type" class="p-2 border rounded">
                <option value="personal">Personal</option>
                <option value="business">Business</option>
            </select>
            <div class="flex items-center gap-2">
                <label><input type="checkbox" name="service_types[]" value="domain_hosting"> Domain/Hosting</label>
                <label><input type="checkbox" name="service_types[]" value="cybersecurity"> Cybersecurity</label>
                <label><input type="checkbox" name="service_types[]" value="ip_phone"> IP Phone</label>
            </div>
        </div>

        <h2 class="text-xl font-bold mt-6 mb-4">2. Primary Contact Details</h2>
        <div class="grid grid-cols-2 gap-4">
            <input type="text" name="full_name" placeholder="Full Name (NID/Passport)" class="p-2 border rounded" required>
            <input type="text" name="mobile" placeholder="Mobile Number" class="p-2 border rounded" required>
            <input type="email" name="email" placeholder="Email Address" class="p-2 border rounded" required>
            <input type="text" name="nid_passport" placeholder="NID/Passport Number" class="p-2 border rounded" required>
            <input type="date" name="dob" class="p-2 border rounded" required>
            <input type="text" name="father_name" placeholder="Father's Name" class="p-2 border rounded" required>
            <input type="text" name="mother_name" placeholder="Mother's Name" class="p-2 border rounded" required>
        </div>

        <!-- Add remaining sections (Business, Address, Technical, Documents, Legal) similarly -->
        <button type="submit" class="mt-6 bg-blue-600 text-white p-2 rounded">Submit KYC</button>
    </form>
</div>
