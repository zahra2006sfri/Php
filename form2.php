<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <style>
        body { background-color: #eef2f5; font-family: sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .card { background: white; padding: 30px; border-radius: 10px; width: 500px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); text-align: center; }
        h2 { margin-top: 0; font-size: 22px; color: #222; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 14px; }
        td { padding: 10px; border: 1px solid #e0e0e0; }
        .label-col { background-color: #e1f0fa; width: 35%; color: #333; font-weight: bold; }
        .val-col { background-color: #fafafa; width: 65%; color: #333; }
        a { display: block; color: #555; text-decoration: none; margin: 8px 0; font-size: 15px; text-decoration: underline; }
        a:hover { color: #000; }
    </style>
</head>
<body>

<div class="card">
    <h2>اطلاعات دریافت شده</h2>
    <?php
    $username = $_POST['username'];
    $password = $_POST['password'];
    $gender = $_POST['gender'];
    $education = $_POST['education'];
    $phone = $_POST['phone'];
    $city = $_POST['city'];
    ?>
    <table>
        <tr>
            <td class="label-col">نام کاربر</td>
            <td class="val-col"><?php echo $username; ?></td>
        </tr>
        <tr>
            <td class="label-col">پسورد</td>
            <td class="val-col"><?php echo $password; ?></td>
        </tr>
        <tr>
            <td class="label-col">جنسیت</td>
            <td class="val-col"><?php echo $gender; ?></td>
        </tr>
        <tr>
            <td class="label-col">میزان تحصیلات</td>
            <td class="val-col"><?php echo $education; ?></td>
        </tr>
        <tr>
            <td class="label-col">شماره تماس</td>
            <td class="val-col"><?php echo $phone; ?></td>
        </tr>
        <tr>
            <td class="label-col">نام شهر</td>
            <td class="val-col"><?php echo $city; ?></td>
        </tr>
    </table>

    <a href="form.php">بازگشت به فرم</a>
    <a href="index.php">صفحه اصلی</a>
</div>

</body>
</html>
