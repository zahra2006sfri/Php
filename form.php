<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <style>
        body { background-color: #eef2f5; font-family: sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .card { background: white; padding: 25px; border-radius: 8px; width: 380px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); text-align: center; }
        h2 { margin-top: 0; font-size: 20px; color: #222; }
        label { display: block; margin: 12px 0 5px; font-size: 13px; color: #333; }
        input[type="text"], input[type="password"], select {
            width: 85%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; font-family: inherit; box-sizing: border-box; background: #f9f9f9;
        }
        input[type="submit"] { margin-top: 15px; background: #8c8c8c; color: white; border: none; padding: 8px 25px; border-radius: 4px; cursor: pointer; font-size: 13px; }
        input[type="submit"]:hover { background: #6e6e6e; }
    </style>
</head>
<body>

<div class="card">
    <h2>فرم اطلاعات کاربر</h2>
    <form action="receive.php" method="post">
        
        <label>نام کاربر</label>
        <input type="text" name="username" required>

        <label>پسورد دلخواه</label>
        <input type="password" name="password" required>

        <label>جنسیت</label>
        <select name="gender">
            <option value="انتخاب کنید">انتخاب کنید</option>
            <option value="مرد">مرد</option>
            <option value="زن">زن</option>
        </select>

        <label>میزان تحصیلات</label>
        <input type="text" name="education" required>

        <label>شماره تماس</label>
        <input type="text" name="phone" required>

        <label>نام شهر</label>
        <select name="city">
            <option value="انتخاب شهر">انتخاب شهر</option>
            <option value="تهران">تهران</option>
            <option value="اصفهان">اصفهان</option>
            <option value="مشهد">مشهد</option>
            <option value="شیراز">شیراز</option>
        </select>

        <br>
        <input type="submit" value="ارسال اطلاعات">
    </form>
</div>

</body>
</html>
