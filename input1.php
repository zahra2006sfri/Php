<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <style>
        body { background-color: #f0f2f5; font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 25px; border-radius: 12px; width: 350px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); text-align: center; }
        h3 { margin-top: 0; }
        p { margin: 10px 0; }
        a { color: #555; text-decoration: none; font-size: 14px; border-bottom: 1px solid #555; }
    </style>
</head>
<body>

<div class="card">
<?php
$username = $_POST['username'];
$password = $_POST['password'];

if($username == "" || $password == "")
{
    echo "<h3>Error</h3>";
    echo "<p>Please fill all fields</p>";
}
else if($username == "zahra" && $password == "zahra123")
{
    echo "<h3>ورود موفقیت‌آمیز بود.</h3>";
    echo "<p>نام کاربری: " . $username . "</p>";
}
else
{
    echo "<h3>خطا</h3>";
    echo "<p>نام کاربری یا رمز عبور اشتباه است.</p>";
}
?>
    <br>
    <a href="input.php">بازگشت به صفحه ورود</a>
</div>

</body>
</html>
