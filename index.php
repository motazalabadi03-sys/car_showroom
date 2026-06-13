<?php 
include 'db_connect.php'; 
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
 <meta charset="UTF-8">
    <title>Future Car Show</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/jpeg" href="image/amm4.jpeg">
</head>
<body>
  
 <body>
    <header class="hero-section">
        <div class="hero-overlay">
            <h1>معرض سيارات المستقبل</h1>
           
        </div>
    </header>

    <table border="1">




    <h1>Future Car Show</h1>
    <table border="1">
        <tr>
            <th>ID</th><th>الشركة</th><th>الموديل</th><th>السنة</th><th>اللون</th><th>السعر</th><th>الحالة</th><th>الإجراء</th>
        </tr>
        <?php
        $sql = "SELECT * FROM car_prices";
        $result = $conn->query($sql);
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td><img src='image/".$row['image_name']."' width='80px' style='border-radius:5px;'></td>";
            echo "<td>".$row['Car_ID']."</td>";
            echo "<td>".$row['make']."</td>";
            echo "<td>".$row['model']."</td>";
            echo "<td>".$row['year']."</td>";
            echo "<td>".$row['color']."</td>";
            echo "<td>".$row['price']."</td>";
            echo "<td>".$row['Status']."</td>";
            
            // إضافة زر الشراء إذا كانت السيارة متاحة
            if($row['Status'] == 'Available') {
                echo "<td><a href='buy.php?id=".$row['Car_ID']."'>شراء</a></td>";
            } else {
                echo "<td>تم البيع</td>";
            }
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>