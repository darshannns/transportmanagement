<?php
include('../php/db.php');

if (isset($_POST['register'])) {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $stmt = $conn->prepare("INSERT INTO Admin (email, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $email, $pass);
    
    if ($stmt->execute()) {
        header("Location: login.php");
    } else {
        $error = "Registration failed.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - RoadPulse</title>
</head>
<body style="
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, rgb(44, 65, 156), rgb(47, 25, 145));
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
    color: white;
">

    <div style="
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 20px;
        padding: 40px 30px;
        max-width: 400px;
        width: 100%;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        text-align: center;
    ">
        <h2 style="margin-bottom: 25px; font-size: 28px;">Register</h2>

        <?php if (isset($error)) echo "<p style='color:#ff6b6b; margin-bottom: 20px;'>$error</p>"; ?>

        <form method="POST">
            <input type="email" name="email" required placeholder="Email" style="
                width: 100%;
                padding: 12px;
                margin-bottom: 20px;
                border: none;
                border-radius: 10px;
                background: rgba(255,255,255,0.2);
                color: white;
                font-size: 14px;
            "><br>

            <input type="password" name="password" required placeholder="Password" style="
                width: 100%;
                padding: 12px;
                margin-bottom: 25px;
                border: none;
                border-radius: 10px;
                background: rgba(255,255,255,0.2);
                color: white;
                font-size: 14px;
            "><br>

            <button type="submit" name="register" style="
                width: 100%;
                padding: 12px;
                background: linear-gradient(45deg, #ff6b6b, #feca57);
                border: none;
                border-radius: 10px;
                color: white;
                font-weight: 600;
                font-size: 16px;
                cursor: pointer;
                box-shadow: 0 6px 15px rgba(255, 107, 107, 0.4);
                transition: transform 0.2s ease;
            "
            onmouseover="this.style.transform='scale(1.03)'"
            onmouseout="this.style.transform='scale(1)'">
                Register
            </button>
        </form>
    </div>
</body>

</html>
