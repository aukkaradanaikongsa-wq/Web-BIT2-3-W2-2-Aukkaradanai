<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>คำนวณพื้นที่วงกลม</title>
    <style>

        body {
            /* เปลี่ยนพื้นหลังเป็นสีเทาอ่อน สบายตา */
            background-color: #18b0df; 
            font-family: 'Tahoma', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .card {
            background-color: #c5ccd2;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2e8f0;
            text-align: center;
            width: 350px;
        }

        h1 {
            color: #4a5568;
            font-size: 20px;
            margin-top: 0;
            margin-bottom: 5px;
        }

        h2 {
            color: #4da6ff;
            font-size: 18px;
            margin-bottom: 25px;
            font-weight: normal;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        label {
            display: block;
            color: #718096;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input[type="number"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #7c7f83;
            border-radius: 10px;
            box-sizing: border-box; 
            font-size: 16px;
            outline: none;
            transition: border-color 0.3s;
            color: #4a5568;
        }

        input[type="number"]:focus {
            /* เมื่อคลิกพิม จะเปลี่ยนเป็นขอบสีฟ้าพาสเทล */
            border-color: #a3d2ca;
        }

        input[type="submit"] {
            background-color: #7ec8ea;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.3s, transform 0.2s;
            margin-top: 10px;
            box-shadow: 0 4px 12px rgba(126, 200, 234, 0.3);
        }

        input[type="submit"]:hover {
            background-color: #5db3da;
            transform: scale(1.02);
        }
    </style>
</head>
<body>

    <div class="card">
        <h1>งานที่ 2 อัครดนัย BIT.2/3 เลขที่ 2</h1>
        <h2>โปรแกรมคำนวณพื้นที่วงกลม</h2>
        
        <form action="result.php" method="post">
            <div class="form-group">
                <label for="radius">รัศมีของวงกลม:</label>
                <input type="number" id="radius" name="radius" placeholder="ระบุตัวเลขรัศมี" step="any" required>
            </div>

            <input type="submit" value="คำนวณพื้นที่">
        </form>
    </div>

</body>
</html>