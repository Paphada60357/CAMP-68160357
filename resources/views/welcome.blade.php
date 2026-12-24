<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workshop#HTML-FORM</title>

    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Kanit', sans-serif;
        }

        body {
            margin: 0;
            padding: 30px 15px;
            background-color: #b8e8d0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .form-container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 20px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
        }

        h1 {
            text-align: center;
            color: #287a59;
            margin-top: 0;
            margin-bottom: 25px;
            font-size: 28px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #333333;
            font-weight: 500;
        }

        input[type="text"],
        input[type="number"],
        input[type="date"],
        input[type="file"],
        textarea,
        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #b8d8c8;
            border-radius: 8px;
            font-size: 16px;
            background-color: #f8fffb;
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #4caf83;
            box-shadow: 0 0 5px rgba(76, 175, 131, 0.4);
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        .radio-group,
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .radio-group label,
        .checkbox-group label {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-weight: 400;
            margin: 0;
        }

        input[type="radio"],
        input[type="checkbox"] {
            accent-color: #4caf83;
        }

        .button-group {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 25px;
        }

        button {
            padding: 10px 25px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }

        button[type="submit"] {
            background-color: #4caf83;
            color: white;
        }

        button[type="reset"] {
            background-color: #e0e0e0;
            color: #333333;
        }

        button[type="submit"]:hover {
            background-color: #388e69;
        }

        button[type="reset"]:hover {
            background-color: #cccccc;
        }
    </style>
</head>

<body>

    <div class="form-container">

        <h1>Workshop#HTML-FORM</h1>

        <form action="#" method="POST" enctype="multipart/form-data">

            @csrf

            <div class="form-group">
                <label for="firstname">ชื่อ</label>
                <input type="text" id="firstname" name="firstname" placeholder="กรอกชื่อ">
            </div>

            <div class="form-group">
                <label for="lastname">นามสกุล</label>
                <input type="text" id="lastname" name="lastname" placeholder="กรอกนามสกุล">
            </div>

            <div class="form-group">
                <label for="birthday">วันเดือนปีเกิด</label>
                <input type="date" id="birthday" name="birthday">
            </div>

            <div class="form-group">
                <label for="age">อายุ</label>
                <input type="number" id="age" name="age" placeholder="กรอกอายุ" min="1">
            </div>

            <div class="form-group">
                <label>เพศ</label>

                <div class="radio-group">
                    <label>
                        <input type="radio" name="gender" value="male"> ชาย
                    </label>

                    <label>
                        <input type="radio" name="gender" value="female"> หญิง
                    </label>

                    <label>
                        <input type="radio" name="gender" value="other"> อื่น ๆ
                    </label>
                </div>
            </div>

            <div class="form-group">
                <label for="picture">รูปภาพ</label>
                <input type="file" id="picture" name="picture" accept="image/*">
            </div>

            <div class="form-group">
                <label for="address">ที่อยู่</label>
                <textarea id="address" name="address" placeholder="กรอกที่อยู่"></textarea>
            </div>

            <div class="form-group">
                <label for="color">สีที่ชอบ</label>

                <select id="color" name="color">
                    <option value="">-- เลือกสีที่ชอบ --</option>
                    <option value="red">สีแดง</option>
                    <option value="blue">สีน้ำเงิน</option>
                    <option value="green">สีเขียว</option>
                    <option value="pink">สีชมพู</option>
                    <option value="purple">สีม่วง</option>
                    <option value="yellow">สีเหลือง</option>
                </select>
            </div>

            <div class="form-group">
                <label>แนวเพลงที่ชอบ</label>

                <div class="radio-group">
                    <label>
                        <input type="radio" name="music" value="pop"> Pop
                    </label>

                    <label>
                        <input type="radio" name="music" value="rock"> Rock
                    </label>

                    <label>
                        <input type="radio" name="music" value="jazz"> Jazz
                    </label>
                </div>
            </div>

            <div class="form-group">
                <div class="checkbox-group">
                    <label>
                        <input type="checkbox" name="consent" value="yes">
                        ยอมรับเงื่อนไขและข้อตกลง
                    </label>
                </div>
            </div>

            <div class="button-group">
                <button type="reset">ล้างข้อมูล</button>
                <button type="submit">ส่งข้อมูล</button>
            </div>

        </form>

    </div>

</body>
</html>