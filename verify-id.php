<?php

session_start();
// fetch countries from API
$url = "https://restcountries.com/v3.1/all?fields=name";

$options = [
    "http" => [
        "method" => "GET",
        "header" => "User-Agent: Mozilla/5.0\r\n"
    ]
];

$context = stream_context_create($options);
$response = file_get_contents($url, false, $context);

$data = json_decode($response, true);

if (!$data) {
    die("Error fetching countries API");
}

// store country names
$countries = [];

foreach ($data as $country) {
    $countries[] = $country["name"]["common"];
}

// sort alphabetically
sort($countries);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Your Identity - Smart Trade System</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@700&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', system-ui, sans-serif;
            height: 100vh;
            overflow: hidden;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            background: linear-gradient(rgba(0, 20, 40, 0.88), rgba(0, 30, 60, 0.95)),
                        url('https://media.licdn.com/dms/image/v2/C4E1BAQGzFs1Kfi-jxg/company-background_10000/company-background_10000/0/1584707408425/import_exports_inc_cover?e=2147483647&v=beta&t=HQiSTBU2Ujj0q-9R7sjTafzsxrS14_34_fqQu31s0oU') center/cover no-repeat;
            animation: subtleZoom 45s ease-in-out infinite alternate;
        }

        @keyframes subtleZoom {
            0% { transform: scale(1.05); }
            100% { transform: scale(1.18); }
        }

        .container {
            background: rgba(15, 23, 42, 0.96);
            backdrop-filter: blur(22px);
            -webkit-backdrop-filter: blur(22px);
            border-radius: 24px;
            box-shadow: 0 30px 70px -15px rgba(0, 0, 0, 0.75);
            width: 100%;
            max-width: 480px;
            padding: 50px 45px;
            border: 1px solid rgba(255, 255, 255, 0.20);
            animation: fadeInScale 1s cubic-bezier(0.23, 1, 0.32, 1) forwards;
        }

        @keyframes fadeInScale {
            from {
                opacity: 0;
                transform: translateY(60px) scale(0.90);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.4rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 12px;
            color: #fff;
            letter-spacing: -0.02em;
        }

        .subtitle {
            text-align: center;
            color: #a5b4fc;
            margin-bottom: 35px;
            font-size: 1.05rem;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #e0e7ff;
            font-size: 1rem;
        }

        input, select {
            width: 100%;
            padding: 16px 20px;
            margin-bottom: 24px;
            background: rgba(255, 255, 255, 0.13);
            border: 1.5px solid rgba(255, 255, 255, 0.38);
            border-radius: 14px;
            color: #ffffff;
            font-size: 1.05rem;
            transition: all 0.3s ease;
        }

        input::placeholder, select option {
            color: #cbd5e1;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #60a5fa;
            background: rgba(255, 255, 255, 0.20);
            box-shadow: 0 0 0 4px rgba(96, 165, 250, 0.35);
            transform: translateY(-2px);
        }

        button {
            width: 100%;
            padding: 17px;
            background: linear-gradient(135deg, #3b82f6, #1e40af);
            color: white;
            border: none;
            border-radius: 14px;
            font-size: 1.15rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 10px 25px -5px rgba(59, 130, 246, 0.45);
            position: relative;
            overflow: hidden;
        }

        button:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 35px -8px rgba(59, 130, 246, 0.55);
        }

        button:active {
            transform: scale(0.97);
        }

        button::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -100%;
            width: 50%;
            height: 200%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            animation: shimmer 3s infinite;
        }

        @keyframes shimmer {
            100% { left: 200%; }
        }

        .footer-text {
            text-align: center;
            margin-top: 30px;
            font-size: 0.93rem;
            color: #94a3b8;
        }

        /* Floating trade icons */
        .trade-icon {
            position: absolute;
            font-size: 3rem;
            opacity: 0.13;
            pointer-events: none;
            animation: floatTrade 26s linear infinite;
            z-index: -1;
        }

        @keyframes floatTrade {
            0% { transform: translateY(120vh) rotate(0deg); }
            100% { transform: translateY(-120vh) rotate(360deg); }
        }

        @media (max-width: 480px) {
            .container {
                padding: 40px 30px;
                margin: 15px;
            }
            h2 {
                font-size: 2.1rem;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Verify Your Identity</h2>
        <p class="subtitle">Please provide your details for KYC verification</p>

        <form method="post">
            <label for="name">Full Name</label>
            <input type="text" name="name" id="name" placeholder="Enter your full name" required>

            <label for="country">Country</label>
            <select name="country" id="country" required>
                <option value="">Select Country</option>
                <?php foreach ($countries as $country): ?>
                    <option value="<?= htmlspecialchars($country) ?>"><?= htmlspecialchars($country) ?></option>
                <?php endforeach; ?>
            </select>

            <label for="id_type">ID Type</label>
            <input type="text" name="id_type" id="id_type" placeholder="Enter ID Type (Passport, PAN, etc.)" required>

            <label for="id_number">ID Number</label>
            <input type="text" name="id_number" id="id_number" placeholder="Enter ID Number" required>

            <button type="submit">Verify Identity</button>
        </form>

        <div class="footer-text">
            Secure • Global Import & Export Platform
        </div>
    </div>

    <!-- Floating trade icons -->
    <div class="trade-icon" style="top: 22%; left: 12%; animation-delay: 0s;">📦</div>
    <div class="trade-icon" style="top: 48%; right: 14%; animation-delay: 7s;">🚢</div>
    <div class="trade-icon" style="bottom: 28%; left: 20%; animation-delay: 14s;">🌍</div>
    <div class="trade-icon" style="top: 68%; right: 10%; animation-delay: 20s;">✈️</div>

</body>
</html>

<?php
    
    if (!isset($_SESSION["user_id"])) {
        die("User not logged in");
    }
    
    $mysqli = require __DIR__ . "/database.php";
    require 'PHPMailer/PHPMailer/src/PHPMailer.php';
    require 'PHPMailer/PHPMailer/src/SMTP.php';
    require 'PHPMailer/PHPMailer/src/Exception.php';

    use PHPMailer\PHPMailer\PHPMailer;

    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        $name = $_POST["name"];
        $country = $_POST["country"];
        $id_type = $_POST["id_type"];
        $id_number = $_POST["id_number"];

        $stmt = $mysqli->prepare("
            SELECT * FROM id_verification 
            WHERE id_number=? AND name=? AND country=? AND id_type=?
        ");

        $stmt->bind_param("ssss", $id_number, $name, $country, $id_type);
        $stmt->execute();

        $result = $stmt->get_result();
  
        if ($result->num_rows > 0) {

            $code = strtoupper(bin2hex(random_bytes(4)));
            $user_id = $_SESSION["user_id"];

            // store ID + verification
            $update = $mysqli->prepare("
                UPDATE user 
                SET id_number=?, id_type=?, country=?, is_id_verified=1, verification_code=? 
                WHERE user_id=?
            ");

            $update->bind_param("ssssi", $id_number, $id_type, $country, $code, $user_id);
            $update->execute();

            // 🔥 SEND EMAIL
            $mail = new PHPMailer(true);

            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'girichinnunayak123@gmail.com';
            $mail->Password = 'dvcd ldpd qlvq xfrl';
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            // get user email
            $stmt = $mysqli->prepare("SELECT email FROM user WHERE user_id=?");
            $stmt->bind_param("i", $_SESSION["user_id"]);
            $stmt->execute();

            $user = $stmt->get_result()->fetch_assoc();

            if (!$user) {
                die("User not found");
            }
            
            $email = $user["email"];

            $mail->setFrom('girichinnunayak123@gmail.com', 'STFP');
            $mail->addAddress($email);

            $mail->Subject = "Verification Successful";
            $mail->Body = "Your ID is verified.\nYour verification code: $code";

            $mail->send();

            echo "<script>alert('Verified! Code sent to your email'); window.location.href='userDashboard.php';</script>";
        } else {
            echo "<script>alert('❌ Invalid ID Details');</script>";
        }
    }
?>