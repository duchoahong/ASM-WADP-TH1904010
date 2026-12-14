<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'phonebook';
$db_port = 3308;

try {
    $conn = new mysqli($db_host, $db_user, $db_pass, $db_name, $db_port);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    page_head('Database error');
    echo '<div class="alert error">Cannot connect to the database. Please try again later.</div>';
    page_foot();
    exit;
}

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function validate_contact($name, $phone)
{
    $errors = [];

    if ($name === '') {
        $errors[] = 'Name is required.';
    } elseif (mb_strlen($name) > 100) {
        $errors[] = 'Name must be at most 100 characters.';
    }

    if ($phone === '') {
        $errors[] = 'Phone number is required.';
    } elseif (!preg_match('/^[0-9+\-\s()]{8,20}$/', $phone)) {
        $errors[] = 'Phone number must be 8-20 characters: digits, spaces, + - ( ) only.';
    }

    return $errors;
}

function page_head($title)
{
    echo '<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>' . e($title) . ' - Phone Book</title>
<style>
  body { font-family: Arial, sans-serif; background: #f4f5f7; margin: 0; }
  .wrap { max-width: 720px; margin: 30px auto; background: #fff; padding: 24px; border: 1px solid #ddd; border-radius: 6px; }
  h1 { margin-top: 0; font-size: 24px; }
  table { width: 100%; border-collapse: collapse; margin-top: 16px; }
  th, td { border: 1px solid #ddd; padding: 8px 10px; text-align: left; }
  th { background: #eee; }
  label { display: block; margin: 12px 0 4px; font-weight: bold; }
  input[type=text] { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #bbb; border-radius: 4px; }
  .btn { display: inline-block; padding: 7px 14px; border: 0; border-radius: 4px; background: #0d6efd; color: #fff; text-decoration: none; cursor: pointer; font-size: 14px; }
  .btn.gray { background: #6c757d; }
  .btn.red { background: #dc3545; }
  .btn.small { padding: 4px 10px; font-size: 13px; }
  .alert { padding: 10px 14px; border-radius: 4px; margin: 12px 0; }
  .alert.error { background: #f8d7da; color: #842029; }
  .alert.ok { background: #d1e7dd; color: #0f5132; }
  form.inline { display: inline; }
  .actions { white-space: nowrap; }
</style>
</head>
<body>
<div class="wrap">
';
}

function page_foot()
{
    echo '</div>
</body>
</html>';
}
