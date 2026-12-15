<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <style>
        body { background-color: #f0f2f5; font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 25px; border-radius: 12px; width: 350px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); text-align: center; }
        h2 { margin-top: 0; font-size: 22px; }
        label { display: block; margin: 10px 0 5px; font-size: 14px; color: #555; }
        input[type="text"], input[type="password"] { width: 90%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; font-family: inherit; }
        input[type="submit"] { margin-top: 15px; background: #7a7a7a; color: white; border: none; padding: 10px 25px; border-radius: 6px; cursor: pointer; font-size: 15px; }
        input[type="submit"]:hover { background: #5c5c5c; }
    </style>
</head>
<body>

<div class="card">
    <h2>فرم ورود کاربر</h2>
    <form action="1.php" method="post">
        <label>نام کاربری</label>
        <input type="text" name="username" placeholder="نام کاربری را وارد کنید">
        <label>رمز عبور</label>
        <input type="password" name="password" placeholder="رمز عبور را وارد کنید">
        <br>
        <input type="submit" value="ورود">
    </form>
</div>

</body>
</html>
