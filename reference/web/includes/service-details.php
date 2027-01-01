<?php
/*
 * Extra detail sections for each service page: specification table,
 * ordering steps and FAQ. Edit the text here; every service page picks it up.
 * Usage (before the closing CTA band):  service_details('cloud-pbx');
 */
$serviceDetails = [

'web-hosting' => [
    'spec_title' => 'Web hosting at a glance',
    'spec' => [
        ['Storage', 'NVMe SSD storage on every plan, from 2 GB up to 45 GB'],
        ['Control panel', 'FoxitiPanel for files, email accounts, databases and SSL'],
        ['Included free', 'SSL certificate and daily backup on every plan'],
        ['PHP & databases', 'PHP 8.x supported, MySQL databases included'],
        ['Websites & email', 'From 1 website and 30 email accounts up to unlimited websites on the top plan'],
        ['Uptime', '99.9% uptime target'],
        ['Billing', fg_prices_in().', VAT excluded. Upgrade any time from the client dashboard'],
    ],
    'steps' => [
        ['Pick a plan', 'Compare resources and choose the plan that fits your website.'],
        ['Add a domain', 'Register a new domain or use one you already own.'],
        ['Pay the invoice', 'Pay from your dashboard. We verify payment before activation.'],
        ['Launch', 'Use the welcome email and FoxitiPanel details to put your site online.'],
    ],
    'faq' => [
        ['Can I move my existing website to Foxitiguard?', 'Yes. Open a support ticket with your current hosting details and our team will guide you through moving files, databases and email.'],
        ['Is an SSL certificate included?', 'Yes. Every web hosting plan includes a free SSL certificate so your site can load over HTTPS.'],
        ['Can I upgrade my plan later?', 'Yes. Open a support ticket or use the upgrade option in your client dashboard to move to a larger plan.'],
        ['Do you provide backups?', 'Web hosting plans include free daily backup. We still recommend keeping your own copy of important data.'],
        ['Can I run WordPress?', 'Yes. WordPress and other PHP and MySQL based applications run on our hosting plans.'],
        ['What happens when my plan is due for renewal?', 'An invoice is generated in your client portal before the due date. Pay it on time to keep the service active.'],
    ],
],

'vps-hosting' => [
    'spec_title' => 'VPS hosting at a glance',
    'spec' => [
        ['Virtualization', 'KVM, so each VPS has its own isolated resources'],
        ['Access', 'Full root access'],
        ['Storage', 'NVMe storage on every VPS plan'],
        ['Network', '1 IPv4 address and a /64 IPv6 subnet'],
        ['Protection', 'Free Anti-DDoS protection'],
        ['Backup', 'Free weekly snapshot'],
        ['Uptime', '99.9% uptime target'],
        ['Billing', fg_prices_in().', VAT excluded, no setup fee'],
    ],
    'steps' => [
        ['Choose a size', 'Pick vCPU, RAM and storage that match your workload.'],
        ['Order & pay', 'Complete the order and pay the invoice from the client portal.'],
        ['Server is prepared', 'We provision your KVM server after payment is verified.'],
        ['Log in & build', 'Connect with the root details and install your own software.'],
    ],
    'faq' => [
        ['When should I choose a VPS instead of web hosting?', 'Choose a VPS when you need root access, custom software, higher traffic capacity, or isolated resources for an important application.'],
        ['Do I need technical knowledge?', 'A VPS gives you full control of the server, so some Linux or server knowledge is needed. If you prefer a simple control panel, web hosting is easier.'],
        ['Is Anti-DDoS protection included?', 'Yes. Free Anti-DDoS protection is included on every VPS plan.'],
        ['What is a snapshot?', 'A saved copy of your VPS that you can restore if something goes wrong. A free weekly snapshot is included.'],
        ['Can I upgrade my VPS later?', 'Yes. Open a support ticket when you need more resources.'],
    ],
],

'domains' => [
    'spec_title' => 'Domain registration at a glance',
    'spec' => [
        ['Extensions', '1,000+ domain extensions, from .com and .net to .com.bd and .bd'],
        ['Registration period', 'Registration and renewal prices are shown per year'],
        ['Transfer', 'Transfer an existing domain to Foxitiguard from the client portal'],
        ['Management', 'DNS and renewals managed from your client dashboard'],
        ['Pricing', fg_prices_in().', VAT excluded'],
        ['Refunds', 'Domains are generally non-refundable once registered. See the Refund & Cancellation Policy'],
    ],
    'steps' => [
        ['Search', 'Type the name you want and check availability.'],
        ['Choose extensions', 'Pick one or more extensions that fit your business.'],
        ['Order & pay', 'Complete the order on the client portal and pay the invoice.'],
        ['Manage', 'Point your domain to hosting and manage DNS from the dashboard.'],
    ],
    'faq' => [
        ['How long does registration take?', 'Most domains are registered after payment is verified. Timing can depend on the registry for some extensions.'],
        ['Can I transfer my domain to Foxitiguard?', 'Yes. Use the transfer option, enter the domain and its authorization code. Some extensions have transfer rules set by the registry.'],
        ['Why is the renewal price different from the registration price?', 'Some extensions have a different renewal price. The table on this page shows register, transfer and renewal prices side by side.'],
        ['Which extension should I choose?', 'Use .com for a global audience, .com.bd or .bd to show a Bangladeshi identity, and extensions like .online or .shop for low-cost branded sites.'],
        ['Is the domain mine after I register it?', 'Yes. You are the registrant of the domain. Keep your contact details up to date and renew before it expires.'],
    ],
],

'cloud-pbx' => [
    'spec_title' => 'Cloud PBX at a glance',
    'spec' => [
        ['Free IP number', 'One IP number / DID included with every plan'],
        ['Extensions', '5 to many extensions depending on the plan, usable on desk phones, softphones and mobile apps'],
        ['Call channels', 'Simultaneous call channels sized to your plan'],
        ['IVR menus', 'Automatic greeting and routing to sales, support or accounts'],
        ['Talk time', 'Monthly talk-time included in each plan'],
        ['Call rate', '0.45 TK per minute with per-second pulse billing'],
        ['Monitoring', 'Call recording and monitoring on Medium and Advanced plans'],
        ['Setup', 'One-time setup fee per plan. We configure extensions, IVR and your IP number'],
    ],
    'steps' => [
        ['Select a plan', 'Pick the number of extensions and channels your team needs.'],
        ['Order & pay', 'Complete the order and invoice from the client portal.'],
        ['We configure', 'Our team sets up extensions, IVR menus and your free IP number.'],
        ['Start calling', 'Connect softphones or IP phones and start making and taking calls.'],
    ],
    'faq' => [
        ['Do I need to buy any PBX hardware?', 'No. Cloud PBX runs from our platform. You only need an internet connection and a phone, softphone or mobile app.'],
        ['Can I upgrade my plan later?', 'Yes. Upgrade from your client portal or open a support ticket when your team grows.'],
        ['Are calls between my extensions free?', 'Calls between IP numbers and extensions on the same system are free.'],
        ['What does per-second pulse billing mean?', 'You pay for the seconds you actually talk, instead of every call being rounded up to a full minute.'],
        ['Can I keep working from home?', 'Yes. Extensions work over the internet, so staff can use the same business number from the office or remotely.'],
    ],
],

'business-ip' => [
    'spec_title' => 'IP number at a glance',
    'spec' => [
        ['What it is', 'A real business phone number delivered over the internet'],
        ['Works with', 'Cloud PBX, call center agents and softphones'],
        ['Location', 'Answer calls from anywhere with an internet connection'],
        ['IP-to-IP calls', 'Free between IP numbers and extensions on the same system'],
        ['Number types', 'Business IP number, toll-free number and short code, subject to availability'],
        ['Availability', 'Depends on operator and regulator rules. Ask our team what we can provide'],
    ],
    'steps' => [
        ['Tell us your need', 'Share how many numbers you want and how calls should be routed.'],
        ['Receive a quote', 'We confirm availability and pricing for the number type.'],
        ['Allocation', 'The number is allocated through the operator and linked to your service.'],
        ['Go live', 'Connect it to Cloud PBX, a call center or a softphone and start receiving calls.'],
    ],
    'faq' => [
        ['What is the difference between an IP number and a normal SIM number?', 'An IP number is delivered over the internet and connects to your PBX or softphone. It is not tied to a handset or a single location.'],
        ['Can several staff share one number?', 'Yes. Calls to one number can ring multiple extensions or enter a queue, so nobody misses the call.'],
        ['Can I choose a specific number?', 'It depends on what is available from the operator. Contact us with your preference and we will check.'],
        ['Is the number refundable once allocated?', 'Numbers allocated through an operator are generally not refundable. See our Refund & Cancellation Policy for details.'],
    ],
],

'call-center' => [
    'spec_title' => 'Call center at a glance',
    'spec' => [
        ['Call types', 'Inbound, outbound and blended calling'],
        ['Routing', 'IVR menus, agent queues and skill-based routing'],
        ['Supervisor tools', 'Live monitoring and call listening'],
        ['Records & reports', 'Call records and reports for quality and performance review'],
        ['Security', 'Secure SIP with toll-fraud protection'],
        ['Numbers', 'Business IP numbers and toll-free lines available'],
        ['Management', 'One dashboard for agents, queues and calls'],
    ],
    'steps' => [
        ['Share your needs', 'Tell us your team size, call volume and call types.'],
        ['Receive a proposal', 'We prepare a tailored plan with numbers, agents and routing.'],
        ['Setup & training', 'We configure queues, IVR and reports, and show your team how to use them.'],
        ['Scale up', 'Add agents and lines as your call volume grows.'],
    ],
    'faq' => [
        ['How many agents can I start with?', 'You can start small and add agents as you grow. Tell us your team size and we will size the system.'],
        ['Can agents work remotely?', 'Yes. Agents connect over the internet using softphones, so they do not need to sit in one office.'],
        ['Can supervisors listen to live calls?', 'Yes. Live monitoring and call records help supervisors coach agents and check quality.'],
        ['Do you provide toll-free numbers?', 'Toll-free lines are available subject to operator rules. Ask our team for current options.'],
    ],
],

'cybersecurity' => [
    'spec_title' => 'Security layers at a glance',
    'spec' => [
        ['Edge & network', 'DDoS protection and network-level security'],
        ['Web applications', 'Next-generation WAF and threat filtering'],
        ['Servers', 'Linux kernel and server hardening'],
        ['Voice', 'SBC architecture, SIP security and toll-fraud protection'],
        ['Data', 'Encryption, backup and disaster recovery'],
        ['Assessments', 'Vulnerability assessment, penetration testing, web application scanning and source code review on request'],
    ],
    'steps' => [
        ['Discover', 'Tell us about your website, servers and voice systems.'],
        ['Assess', 'We look for weak points and rank them by risk.'],
        ['Strengthen', 'We recommend and apply fixes, hardening and protection.'],
        ['Maintain', 'Keep monitoring, patching and backing up as threats change.'],
    ],
    'faq' => [
        ['Is security included with hosting?', 'Our platform includes layered protection. Additional assessments and hardening can be arranged on request.'],
        ['What is a vulnerability assessment?', 'It is a structured check that finds known weaknesses in a website, server or network so they can be fixed before attackers use them.'],
        ['What should I do if my site is attacked?', 'Open a support ticket or call us right away. Tell us the affected domain or service and what you observed.'],
        ['Do you offer penetration testing?', 'Yes, on request. Contact us with the scope so we can prepare a proposal.'],
    ],
],

'bulk-sms' => [
    'spec_title' => 'Bulk SMS at a glance',
    'spec' => [
        ['Message types', 'Non-masking SMS, masking SMS, OTP messages and voice broadcast'],
        ['Use cases', 'OTP and verification, transactional alerts, reminders, promotions and internal alerts'],
        ['Reporting', 'Delivery tracking for each campaign'],
        ['Targeting', 'Area targeting for local campaigns'],
        ['Conversations', 'Two-way conversations where supported'],
        ['Consent', 'Messages must go only to recipients who agreed to receive them'],
    ],
    'steps' => [
        ['Request a quote', 'Tell us your monthly volume and message type.'],
        ['Sender approval', 'Masking and sender names are set up according to operator rules.'],
        ['Add credit', 'Buy SMS credit from the client portal.'],
        ['Send', 'Send campaigns or connect your application for OTP and alerts.'],
    ],
    'faq' => [
        ['What is the difference between masking and non-masking SMS?', 'Masking SMS shows your brand name as the sender. Non-masking SMS shows a number.'],
        ['Can I send promotional messages to anyone?', 'No. Messages must be sent only to recipients who agreed to receive them. Spam is prohibited by our Acceptable Use Policy.'],
        ['Can I track delivery?', 'Yes. Delivery tracking shows the status of your messages.'],
        ['Is unused SMS credit refundable?', 'Purchased SMS credit is generally non-refundable. See our Refund & Cancellation Policy.'],
    ],
],

'infrastructure' => [
    'spec_title' => 'Infrastructure at a glance',
    'spec' => [
        ['Storage', 'NVMe storage across hosting and VPS plans'],
        ['Virtualization', 'KVM virtualization for VPS'],
        ['Availability', 'High-availability architecture with a 99.99% uptime target'],
        ['Protection', 'Anti-DDoS, WAF, server hardening and SIP security'],
        ['Data protection', 'Encryption, backup and disaster recovery'],
        ['Support', 'Support channels and response arrangements confirmed with each active service'],
    ],
    'steps' => [],
    'faq' => [
        ['Where is your infrastructure located?', 'We use professional data center connectivity. Contact our team if you need specifics for compliance or planning.'],
        ['What is your uptime target?', 'Our network and core infrastructure target is 99.99%. Hosting and VPS plans carry a 99.9% uptime target. See our SLA for the full terms.'],
    ],
],
];

function service_details(string $key): void {
    global $serviceDetails;
    $d = $serviceDetails[$key] ?? null;
    if (!$d) return;

    echo '<section class="section"><div class="container">';
    section_heading('In detail', $d['spec_title']);
    spec_table($d['spec']);
    echo '</div></section>';

    if (!empty($d['steps'])) {
        echo '<section class="section alt"><div class="container">';
        section_heading('How it works', 'From request to live service.');
        process_steps($d['steps']);
        echo '</div></section>';
    }

    echo '<section class="section"><div class="container">';
    section_heading('Questions', 'Frequently asked questions.', '', true);
    faq_block($d['faq']);
    echo '</div></section>';
}
