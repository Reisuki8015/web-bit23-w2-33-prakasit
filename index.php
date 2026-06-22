<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secret Document 5.350K</title>
    <style>
        /* Base setup with a subtle organic gradient */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f5; /* Light grey-green tint */
            background-image: 
                radial-gradient(circle at 20% 20%, rgba(143, 188, 143, 0.15) 0%, transparent 40%),
                radial-gradient(circle at 80% 80%, rgba(46, 139, 87, 0.1) 0%, transparent 50%);
            color: #333333;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        /* Abstract "Leaf/Smoke" background elements */
        body::before, body::after {
            content: "";
            position: absolute;
            z-index: -1;
            border-radius: 50%;
            filter: blur(80px); /* Creates the soft smoke effect */
            opacity: 0.6;
        }

        /* Top left green puff */
        body::before {
            width: 300px;
            height: 300px;
            background: #a8dadc;
            top: -50px;
            left: -50px;
            background: linear-gradient(135deg, #85e3b3 0%, #a2ccb6 100%);
        }

        /* Bottom right soft foliage tint */
        body::after {
            width: 400px;
            height: 400px;
            background: linear-gradient(135deg, #d8f3dc 0%, #b7e4c7 100%);
            bottom: -100px;
            right: -100px;
        }

        /* Headings */
        h1 {
            font-size: 1.5rem;
            font-weight: 500;
            margin-bottom: 10px;
            color: #1b4332; /* Deep forest green for contrast */
            text-align: center;
            z-index: 1;
        }
        
        h1:nth-of-type(2) {
            font-size: 1.2rem;
            color: #40916c; /* Muted sage green */
            margin-bottom: 30px;
            font-weight: 400;
        }

        /* Glassmorphism form style to let the background peak through slightly */
        form {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px); /* Blurs the smoke behind the card */
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.6);
            width: 100%;
            max-width: 320px;
            z-index: 1;
        }

        /* Labels */
        label {
            display: block;
            font-size: 0.9rem;
            margin-bottom: 8px;
            color: #2d6a4f;
            font-weight: 500;
        }

        /* Input fields */
        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 20px;
            border: 1px solid #d8f3dc;
            border-radius: 6px;
            font-size: 1rem;
            background-color: rgba(250, 250, 250, 0.8);
            box-sizing: border-box;
            transition: all 0.3s ease;
        }

        /* Input Focus */
        input[type="text"]:focus,
        input[type="number"]:focus {
            outline: none;
            border-color: #52b788;
            background-color: #ffffff;
            box-shadow: 0 0 0 3px rgba(82, 183, 136, 0.1);
        }

        /* Deep Sage/Forest Button */
        input[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: #1b4332; /* Sleek dark green instead of harsh black */
            color: #ffffff;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.2s ease;
            margin-top: 10px;
        }

        input[type="submit"]:hover {
            background-color: #2d6a4f;
        }

        /* Hide legacy breaks */
        br {
            display: none;
        }
    </style>
</head>
<body>
    
    <h1>งานที่ 2 ปกาสิต บำรุงสวน เลขที่ 33 </h1>
    <h1>คำนวณหาพื้นที่สี่เหลี่ยมคางหมู</h1>

    <form action="result.php" method="post">
        <label for="">ด้านหน้า</label>
        <input type="text" name="p_F"> <br>

        <label for="">ด้านหลัง</label>
        <input type="number" name="p_B"> <br>

        <label for="">ความสูง</label>
        <input type="number" name="p_H"> <br>

        <input type="submit" value="คำนวณหาพื้นที่">
    </form>

</body>
</html>