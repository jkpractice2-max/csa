<?php

$creds = require __DIR__ . '/database/admin-credentials.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Credentials</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f7fb; color: #111; margin: 0; padding: 40px; }
        .card { max-width: 520px; margin: 0 auto; background: #fff; border-radius: 12px; box-shadow: 0 16px 40px rgba(0,0,0,.08); padding: 30px; }
        h1 { margin-top: 0; font-size: 24px; }
        dt { font-weight: 700; margin-top: 16px; }
        dd { margin: 4px 0 0 0; font-size: 18px; }
        .note { margin-top: 24px; padding: 16px; background: #fff3cd; border: 1px solid #ffeeba; color: #856404; border-radius: 8px; }
    </style>
</head>
<body>
<div class="card">
    <h1>Admin Credentials</h1>
    <dl>
        <dt>Username</dt>
        <dd><?php echo htmlspecialchars($creds['username'], ENT_QUOTES, 'UTF-8'); ?></dd>
        <dt>Password</dt>
        <dd><?php echo htmlspecialchars($creds['password'], ENT_QUOTES, 'UTF-8'); ?></dd>
    </dl>
    <div class="note">
        This page shows the default admin login information. Remove or secure this file after use.
    </div>
</div>
</body>
</html>
