<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        // รับค่ารัศมีที่ส่งมาจากฟอร์ม
        $radius = $_POST["radius"];

        // แสดงค่ารัศมี
        echo "รัศมีของวงกลม : " . $radius . "<br>";

        // คำนวณพื้นที่วงกลม (Area = πr²)
        $area = pi() * ($radius * $radius) ;
        
        // แสดงผลลัพธ์
        echo "พื้นที่วงกลม  : " . $area . "<br>";
    ?>

    <a href="index.php">กลับหน้าแรก</a>
    
</body>
</html>