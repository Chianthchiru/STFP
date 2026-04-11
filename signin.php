<?php

require 'PHPMailer/PHPMailer/src/PHPMailer.php';
require 'PHPMailer/PHPMailer/src/SMTP.php';
require 'PHPMailer/PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;

$is_invalid = false;

if($_SERVER["REQUEST_METHOD"] === "POST"){
   
    $mysqli = require __DIR__ . "/database.php";
    
    $sql = sprintf("SELECT * FROM user where email = '%s' ",
                        $mysqli->real_escape_string($_POST['email']));

    $result = $mysqli->query($sql);

    $user = $result->fetch_assoc();

    if ($user && $user["is_verified"] == 0) {
     echo "<script>alert('Please verify your email first'); window.location.href='signin.php';</script>";
     exit;
    }

    if ($user) {
        if (password_verify($_POST['password'], $user['password_hash'])) {

            $otp = rand(100000, 999999);
            $expiry = date("Y-m-d H:i:s", strtotime("+5 minutes"));

            echo "OTP: " . $otp;   // Debug line (you can comment later)

            $update = $mysqli->prepare("UPDATE user SET otp=?, otp_expiry=? WHERE email=?");
            $update->bind_param("sss", $otp, $expiry, $_POST["email"]);

            if (!$update->execute()) {
                die("DB ERROR: " . $update->error);
            }

            try {
                $mail = new PHPMailer(true);
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'girichinnunayak123@gmail.com';
                $mail->Password = 'dvcd ldpd qlvq xfrl';
                $mail->SMTPSecure = 'tls';
                $mail->Port = 587;

                $mail->setFrom('girichinnunayak123@gmail.com', 'STFP');
                $mail->addAddress($_POST["email"]);

                $mail->Subject = "Login OTP";
                $mail->Body = "Your OTP is: $otp";

                $mail->send();

                header("Location: login-otp.php?email=" . $_POST["email"]);
                exit;

            } catch (Exception $e) {
                die("Mail Error: " . $e->getMessage());
            }

        } else {
            $is_invalid = true;
        }
    } else {
        $is_invalid = true;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Trade System | Login</title>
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
    }

    /* Background */
    body::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(rgba(0, 20, 40, 0.85), rgba(0, 30, 60, 0.92)),
                    url('https://blog.ipleaders.in/wp-content/uploads/2019/12/ASEAN-Briefing-Import-and-Export-Procedures-in-Indonesia-Best-Practices-002.jpg') center/cover no-repeat;
        animation: subtleZoom 40s ease-in-out infinite alternate;
        z-index: -2;
    }

    @keyframes subtleZoom {
        0% { transform: scale(1.05); }
        100% { transform: scale(1.15); }
    }

    .container {
        background: rgba(15, 23, 42, 0.95); 
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-radius: 24px;
        box-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.7);
        width: 100%;
        max-width: 440px;
        padding: 55px 45px;
        border: 1px solid rgba(255, 255, 255, 0.18);
        animation: fadeInScale 1s cubic-bezier(0.23, 1, 0.32, 1) forwards;
        position: relative;
    }

    @keyframes fadeInScale {
        from {
            opacity: 0;
            transform: translateY(60px) scale(0.92);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    h1 {
        font-family: 'Playfair Display', serif;
        font-size: 2.9rem;
        font-weight: 700;
        text-align: center;
        margin-bottom: 8px;
        letter-spacing: -0.03em;
        color: #fff;
    }

    .subtitle {
        text-align: center;
        color: #a5b4fc;
        margin-bottom: 40px;
        font-size: 1.1rem;
    }

    form {
        animation: fadeInUp 0.8s ease forwards 0.4s;
    }

    label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: #e0e7ff;
        font-size: 1rem;
    }

    /* === FIXED INPUT STYLING === */
    input {
        width: 100%;
        padding: 16px 20px;
        margin-bottom: 24px;
        background: rgba(255, 255, 255, 0.12);
        border: 1.5px solid rgba(255, 255, 255, 0.35);
        border-radius: 14px;
        color: #ffffff;
        font-size: 1.05rem;
        transition: all 0.3s ease;
    }

    input::placeholder {
        color: #cbd5e1;
        opacity: 1;
    }

    input:focus {
        outline: none;
        border-color: #60a5fa;
        background: rgba(255, 255, 255, 0.18);
        box-shadow: 0 0 0 4px rgba(96, 165, 250, 0.3);
        transform: translateY(-2px);
    }

    /* Better visibility for invalid state */
    <?php if($is_invalid): ?>
    input {
        border-color: #f87171 !important;
        background: rgba(248, 113, 113, 0.1);
    }
    <?php endif ?>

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
        box-shadow: 0 10px 25px -5px rgba(59, 130, 246, 0.4);
        position: relative;
        overflow: hidden;
    }

    button:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 35px -8px rgba(59, 130, 246, 0.5);
    }

    button:active {
        transform: scale(0.96);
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
        margin-top: 35px;
        font-size: 0.95rem;
        color: #94a3b8;
    }

    /* Floating icons */
    .trade-icon {
        position: absolute;
        font-size: 3rem;
        opacity: 0.12;
        pointer-events: none;
        animation: floatTrade 25s linear infinite;
        z-index: -1;
    }

    @keyframes floatTrade {
        0% { transform: translateY(120vh) rotate(0deg); }
        100% { transform: translateY(-120vh) rotate(360deg); }
    }

    /* Optional: Improve mobile experience */
    @media (max-width: 480px) {
        .container {
            padding: 40px 30px;
            margin: 20px;
        }
        h1 {
            font-size: 2.4rem;
        }
    }
</style>
</head>
<body>

    <?php if($is_invalid): ?>
       <script> 
          alert("Invalid Login : password or email are not correct");
          window.location.href="signin.php";
       </script>
    <?php endif ?>

    <div class="container">
        <h1>Sign In</h1>
        <p class="subtitle">Welcome back to Smart Trade System</p>
        
        <form method="post">
            <label for="email">Email Address</label>
            <input type="email" name="email" id="email" required autocomplete="email" placeholder="Enter your email">
            
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required autocomplete="current-password" placeholder="Enter your password">
            
            <button type="submit">Sign In Securely</button>
        </form>

        <div class="footer-text">
            Secure • Global Import & Export Platform
        </div>
    </div>

    <!-- Floating trade icons -->
    <div class="trade-icon" style="top: 20%; left: 10%; animation-delay: 0s;">📦</div>
    <div class="trade-icon" style="top: 45%; right: 15%; animation-delay: 6s;">🚢</div>
    <div class="trade-icon" style="bottom: 30%; left: 18%; animation-delay: 12s;">🌍</div>
    <div class="trade-icon" style="top: 70%; right: 12%; animation-delay: 18s;">✈️</div>

    <script>
        // Smooth focus effect
        document.querySelectorAll('input').forEach(input => {
            input.addEventListener('focus', () => input.style.borderColor = '#60a5fa');
            input.addEventListener('blur', () => input.style.borderColor = 'rgba(255,255,255,0.2)');
        });
    </script>
</body>
</html>