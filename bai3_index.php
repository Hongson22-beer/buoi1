<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Phép tính trên hai số </title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #eef2f3;
        }
        .container {
        width: 300px;                  
        padding: 12px;                 
        border-radius: 15px;          
        background-color: #fff;      
        box-shadow: 0 0 15px rgba(0,0,0,0.1); 
        margin: 50px auto;             
        text-align: center;            
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        label {
        display: inline-block;
        
        }

        input[type="number"] {
        width: 120px; 
        padding: 6px;
        border-radius: 5px;
        border: 1px solid #ccc;
        }
        .radios {
            margin-bottom: 15px;
        }
        .radios input {
            margin-left: 10px;
            margin-right: 4px;
        }
        input[type="submit"] {
            width: 100%;
            padding: 10px;
            background: #ff9d00ff;
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 4px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background: #ff9d00ff;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>PHÉP TÍNH TRÊN HAI SỐ</h2>
    <form action="bai3_ketqua.php" method="post">
        <label>Chọn phép tính:</label>
        <div class="radios">
            <input type="radio" name="pheptinh" value="cong" checked> Cộng
            <input type="radio" name="pheptinh" value="tru"> Trừ
            <input type="radio" name="pheptinh" value="nhan"> Nhân
            <input type="radio" name="pheptinh" value="chia"> Chia
        </div>

        <label>Số thứ nhất</label>
        <input type="number" name="so1" required>

        <label>Số thứ hai</label>
        <input type="number" name="so2" required>

        <input type="submit" value="Tính">
    </form>
</div>
</body>
</html>
