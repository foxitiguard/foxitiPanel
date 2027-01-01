<?php
declare(strict_types=1);

$title = $title ?? 'FoxitiPortal';
$content = $content ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="icon" type="image/png" href="/assets/img/favicon-source.png">
    <style>
        :root { --primary-red: #E31E24; --primary-black: #111318; }
        body { font-family: sans-serif; margin: 0; display: flex; }
        aside { width: 250px; background: var(--primary-black); color: white; height: 100vh; padding: 20px; }
        .logo-container { margin-bottom: 30px; text-align: center; }
        .logo-container img { max-width: 180px; height: auto; }
        main { flex: 1; padding: 20px; }
        a { color: white; text-decoration: none; }
    </style>
</head>
<body>
    <aside>
        <div class="logo-container">
            <a href="/"><img src="/assets/img/logo-white.png" alt="FoxitiPortal"></a>
        </div>
        <nav>
            <ul>
                <li><a href="/client/dashboard">Dashboard</a></li>
                <li><a href="/client/profile">Profile</a></li>
                <li><a href="/admin/dashboard">Admin</a></li>
            </ul>
        </nav>
    </aside>
    <main>
        <?php echo $content; ?>
    </main>
</body>
</html>
