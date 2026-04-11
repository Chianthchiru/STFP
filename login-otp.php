<?php
session_start();

$mysqli = require __DIR__ . "/database.php";

$email = $_GET["email"] ?? null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $userOtp = $_POST["otp"];

    $stmt = $mysqli->prepare("SELECT * FROM user WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $user = $stmt->get_result()->fetch_assoc();

    if ($user) {

        if ($user["otp"] == $userOtp && $user["otp_expiry"] > date("Y-m-d H:i:s")) {

            // ✅ FINAL LOGIN
            $_SESSION["user_id"] = $user["user_id"];

            // clear otp (optional but good)
            $update = $mysqli->prepare("UPDATE user SET otp=NULL WHERE email=?");
            $update->bind_param("s", $email);
            $update->execute();

            header("Location: userDashboard.php");
            exit;

        } else {
            echo "<script>alert('Invalid or expired OTP');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>verify</title>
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
            max-width: 420px;
            padding: 50px 45px;
            border: 1px solid rgba(255, 255, 255, 0.20);
            animation: fadeInScale 1s cubic-bezier(0.23, 1, 0.32, 1) forwards;
            text-align: center;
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
            margin-bottom: 12px;
            color: #fff;
        }

        .subtitle {
            color: #a5b4fc;
            margin-bottom: 30px;
            font-size: 1.05rem;
        }

        input {
            width: 100%;
            padding: 16px 20px;
            margin-bottom: 24px;
            background: rgba(255, 255, 255, 0.13);
            border: 1.5px solid rgba(255, 255, 255, 0.38);
            border-radius: 14px;
            color: #ffffff;
            font-size: 1.25rem;
            letter-spacing: 5px;
            text-align: center;
        }

        input::placeholder {
            color: #cbd5e1;
            letter-spacing: 1px;
        }

        input:focus {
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
    </style>
</head>
<body>

   <div class="container">
       <h2>Enter Login OTP</h2>
       <p class="subtitle">Enter the 6-digit code sent to your email</p>

       <form method="post">
           <input type="text" name="otp" placeholder="Enter OTP" required>
           <button>Verify & Login</button>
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