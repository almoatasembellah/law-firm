<?php /** @var ?string $error */ ?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title>Database not connected · Al Mahfouz Admin</title>
  <style>
    body { margin: 0; min-height: 100vh; display: grid; place-items: center; background: #f7f4ee; font: 16px/1.6 system-ui, sans-serif; color: #1b1f2e; padding: 24px; }
    .box { max-width: 560px; background: #fff; padding: 40px; border-radius: 12px; box-shadow: 0 18px 40px -18px rgba(9,16,87,.25); border-top: 3px solid #b08d57; }
    h1 { font-family: Georgia, serif; font-weight: 500; margin-top: 0; color: #091057; }
    code { background: #f3efe6; padding: 2px 6px; border-radius: 4px; }
    pre { background: #fbeeee; color: #7f1d17; padding: 12px; border-radius: 6px; white-space: pre-wrap; }
  </style>
</head>
<body>
  <div class="box">
    <h1>The database isn’t connected yet</h1>
    <p>The admin panel needs a MySQL database. In cPanel open <b>MySQL Database Wizard</b>, create a database and a user with all privileges, then put the database name, user and password in <code>app/config.php</code>.</p>
    <?php if ($error): ?><pre><?= e($error) ?></pre><?php endif; ?>
  </div>
</body>
</html>
