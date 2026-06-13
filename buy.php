<?php
// تأكد من وجود اتصال بقاعدة البيانات باسم $conn
include 'db_connect.php'; 

$car_id = $_GET['id']; // الحصول على ID السيارة من الرابط

if(isset($_POST['confirm'])) {
    $name = $_POST['customer_name'];
    $phone = $_POST['customer_phone'];
    $rating = $_POST['rating'];

    // 1. إدخال بيانات الطلب والتقييم في جدول orders
    $sql_insert = "INSERT INTO orders (car_id, customer_name, customer_phone, rating) 
                   VALUES ('$car_id', '$name', '$phone', '$rating')";
    
    // 2. تحديث حالة السيارة في جدول car_prices
    $sql_update = "UPDATE car_prices SET Status='Sold' WHERE Car_ID='$car_id'";

    if($conn->query($sql_insert) === TRUE && $conn->query($sql_update) === TRUE) {
        echo "<h2>تمت عملية الشراء والتقييم بنجاح!</h2><a href='index.php'>العودة للمعرض</a>";
        exit;
    } else {
        echo "حدث خطأ: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تأكيد الشراء</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            /* استبدل رابط الصورة برابط صورتك الخاصة */
            background: url('image/111yu.jpeg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', sans-serif;
        }
        .buy-card {
            background: rgba(255, 255, 255, 0.9);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            width: 350px;
            text-align: center;
        }
        input, select {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #2c3e50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover { background: #34495e; }
    </style>
</head>
<body>
    <div class="buy-card">
        <h2>تأكيد شراء السيارة</h2>
        <form method="POST">
            <input type="text" name="customer_name" placeholder="اسم العميل" required>
            <input type="text" name="customer_phone" placeholder="رقم الهاتف" required>
            <select name="rating">
                <option value="5">⭐⭐⭐⭐⭐ (ممتاز)</option>
                <option value="4">⭐⭐⭐⭐ (جيد جداً)</option>
                <option value="3">⭐⭐⭐ (متوسط)</option>
                <option value="2">⭐⭐ (مقبول)</option>
                <option value="1">⭐ (ضعيف)</option>
            </select>
            <button type="submit" name="confirm">إتمام عملية الشراء</button>
        </form>
    </div>
</body>
</html>