<?php
require 'PHPMailer/PHPMailer/src/PHPMailer.php';
require 'PHPMailer/PHPMailer/src/SMTP.php';
require 'PHPMailer/PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;







if(empty($_POST["name"])){
    echo "
    <script>
         alert('Name required');
         window.location.href='signup.html';
    </script>";
}

if( ! filter_var($_POST['email'],FILTER_VALIDATE_EMAIL)){
    echo "
    <script>
         alert('valid email required');
         window.location.href='signup.html';
    </script>" ;
}

if( strlen($_POST["password"]) < 8){
     echo "<script>
         alert('password should contain atleast 8 charcater');
         window.location.href='signup.html';
    </script>" ;
}

if(! preg_match("/[a-z]/i", $_POST["password"])){
    echo "<script>
         alert('password should contain atleast 1 letter');
         window.location.href='signup.html';
    </script>" ;
}

if(! preg_match("/[0-9]/i", $_POST["password"])){
    echo "<script>
         alert('password should contain atleast 1 number');
         window.location.href='signup.html';
    </script>" ;
}

$pass1   = $_POST['password'];
$pass2 =  $_POST['confirm_password'];
// its not working
if($pass1 !== $pass2){
    echo "<script>alert('Password does not match'); window.location.href='signup.html';</script>";
    exit;
}
$hashed_password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// otp genration 
$otp = rand(100000, 999999);
$expiry = date("Y-m-d H:i:s", strtotime("+5 minutes"));


$mysqli = require __DIR__ . "/database.php";

// insert query 


$sql = "insert into user (name,email,password_hash,otp,otp_expiry,is_verified) 
        values (?,?,?,?,?,0)";



$stmt = $mysqli->stmt_init();

if (! $stmt->prepare($sql)){
     die("sql error :" . $mysqli->error);
}

// bind prameter

$stmt->bind_param("sssss", 
    $_POST["name"], 
    $_POST["email"], 
    $hashed_password,
    $otp,
    $expiry
);


// showing otp 

echo "Your OTP is: " . $otp;





try {

    $stmt->execute();

    $mail = new PHPMailer(true);

    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'girichinnunayak123@gmail.com'; // your email
    $mail->Password = 'dvcd ldpd qlvq xfrl';   // app password
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('yourgmail@gmail.com', 'STFP');
    $mail->addAddress($_POST["email"]);

    $mail->Subject = "OTP Verification";
    $mail->Body = "Your OTP is: $otp";

    $mail->send();

    header("Location: verify-otp.php?email=" . $_POST["email"]);
    exit;

} catch (Exception $e) {
    die("Mail Error: " . $e->getMessage());
    if ($e->getCode() == 1062) {
        echo "<script>alert('Email already taken');
         window.location.href='signup.html';</script>";
    } else {
        die("Error: " . $e->getMessage());
    }

}

?>
