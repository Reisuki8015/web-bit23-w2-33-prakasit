<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skibidi Document 1.1K</title>
    <style>
        /* Base setup with a subtle dark smoke gradient background */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f7; /* Light grey base */
            background-image: 
                radial-gradient(circle at 15% 20%, rgba(0, 0, 0, 0.08) 0%, transparent 40%),
                radial-gradient(circle at 85% 80%, rgba(50, 50, 50, 0.05) 0%, transparent 50%);
            color: #222222;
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

        /* Abstract "Slightly Black Smoke" background elements */
        body::before, body::after {
            content: "";
            position: absolute;
            z-index: -1;
            border-radius: 50%;
            filter: blur(90px); /* Soft smoke blur effect */
            opacity: 0.65;
        }

        /* Top left dark smoke puff */
        body::before {
            width: 350px;
            height: 350px;
            background: linear-gradient(135deg, #333333 0%, #777777 100%);
            top: -70px;
            left: -50px;
        }

        /* Bottom right subtle monochrome smoke tint */
        body::after {
            width: 420px;
            height: 420px;
            background: linear-gradient(135deg, #444444 0%, #aaaaaa 100%);
            bottom: -120px;
            right: -80px;
        }

        /* Container for PHP output to achieve Glassmorphism look matching index */
        .result-container {
            background: rgba(255, 255, 255, 0.82);
            backdrop-filter: blur(12px); /* Blurs the black smoke behind the card */
            padding: 35px 30px;
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.6);
            width: 100%;
            max-width: 340px;
            z-index: 1;
            text-align: left;
            line-height: 1.8;
            font-size: 1.05rem;
            color: #333;
        }

        /* Highlight the final calculated area line */
        .result-container br + br + br + br, 
        .result-container {
            font-weight: 500;
        }

        /* Styling for the return link to look like a minimal button */
        a {
            display: block;
            text-align: center;
            margin-top: 25px;
            padding: 12px;
            background-color: #111111; /* Sleek black button */
            color: #ffffff !important;
            text-decoration: none;
            border-radius: 6px;
            font-size: 0.95rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        a:hover {
            background-color: #333333;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    
    <div class="result-container">
        <?php

        $p_F = $_POST["p_F"];
        $p_B = $_POST["p_B"];
        $p_H = $_POST["p_H"];

        echo "ด้านหน้า : " . $p_F . "<br>";
        echo "ด้านหลัง : " . $p_B . "<br>";
        echo "ความสูง : " . $p_H . "<br>";

        $total = ($p_F + $p_B) / 2 * $p_H;
        echo "พื้นที่สี่เหลี่ยมคางหมู : " . $total . " <br> ";

        ?>

        <a href="index.php">กลับหน้าแรก</a>
    </div>

</body>
</html>