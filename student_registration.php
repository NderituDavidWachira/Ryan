<?php
session_start();
require "config.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = trim($_POST["fullname"]);
    $lastname = trim($_POST["lastname"]);
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);
    $confirm = trim($_POST["confirm"]);

    if (empty($fullname) || empty($lastname) || empty($username) || empty($email) || empty($password) || empty($confirm)) {
        $message = "All fields are required!";
    } elseif ($password !== $confirm) {
        $message = "Passwords do not match!";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("INSERT INTO students (firstname, lastname, username, email, password) 
                               VALUES (?, ?, ?, ?, ?)");
        try {
            $stmt->execute([$fullname, $lastname, $username, $email, $hashed_password]);
            $_SESSION["student_id"] = $pdo->lastInsertId();
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $message = "Email already registered!";
            } else {
                $message = "Error: " . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Registration</title>

<!-- Google Font to match screenshot -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
    body {
        font-family: "Poppins", sans-serif;
        background-color: #ffffff;
        margin: 0;
        padding: 0;
    }
    header {
            background: #d6e1f1ff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 50px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.2);
        }

        .logo {
            display: flex;
            align-items: center;
        }

        .logo img {
            height: 50px;
            margin-right: 10px;
        }

        .logo span {
            font-size: 22px;
            font-weight: bold;
            color: #262627ff;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        nav a {
            text-decoration: none;
            color: #262627ff;
            font-weight: 700;
            font-size: 20px;
            padding: 8px 15px;
            border-radius: 6px;
        }

        nav a:hover {
            background: #669cecff;
        }

        .home-btn {
            background: #ff6600;
            color: #fff !important;
            padding: 8px 18px;
            border-radius: 8px;
        }

        .home-btn:hover {
            background: #e65c00;
        }
    .registration-wrapper {
        width: 100%;
        display: flex;
        justify-content: center;
        margin-top: 40px;
        margin-bottom: 60px;
    }

    .registration-box {
        width: 480px;
        background: #fff;
        padding: 35px;
        border-radius: 12px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }

    h1 {
        text-align: center;
        font-size: 28px;
        color: #003045;
        margin-bottom: 30px;
    }

    label {
        display: block;
        margin-bottom: 5px;
        font-weight: 500;
        color: #002b3a;
    }

    input {
        width: 100%;
        padding: 12px;
        margin-bottom: 22px;
        border: 1.5px solid #ff9900;
        border-radius: 6px;
        font-size: 14px;
        outline: none;
        background: #fafafa;
    }

    input:focus {
        border-color: #ff7700;
    }

    .message {
        text-align: center;
        color: red;
        margin-bottom: 15px;
    }

    button {
        width: 100%;
        padding: 14px;
        background: #000;
        color: #fff;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
    }

    button:hover {
        background: #222;
    }
     footer {
            background: #1f2a38;
            margin-top: 40px;
            padding: 20px;
            text-align: center;
            color: #fff;
            font-size: 14px;
        }
</style>
</head>

<body>

<header>
    <div class="logo">
        <img src="images/ryantechKe.png" alt="RyanTech Logo">
        <span>Ryan Technology</span>
    </div>

    <nav>
        <a href="index.php">My Courses</a>
        <a href="student_registration.php">Student Registration</a>
        <a href="student_dashboard.php">Dashboard</a>
        <a href="https://ryantech.co.ke" class="home-btn">Home</a>
    </nav>
</header>

<div class="registration-wrapper">
    <div class="registration-box">

        <h1>Student Registration</h1>

        <?php if($message): ?>
            <div class="message"><?= $message ?></div>
        <?php endif; ?>

        <form method="POST">

            <label>First Name</label>
            <input type="text" name="fullname" placeholder="First Name" required>

            <label>Last Name</label>
            <input type="text" name="lastname" placeholder="Last Name" required>

            <label>User Name</label>
            <input type="text" name="username" placeholder="User Name" required>

            <label>E-Mail</label>
            <input type="email" name="email" placeholder="E-Mail" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Password" required>

            <label>Password confirmation</label>
            <input type="password" name="confirm" placeholder="Password Confirmation" required>

            <button type="submit">Register</button>

        </form>

    </div>
</div>

<footer>© 2025 Ryan Technology. All Rights Reserved.</footer>

</body>
</html>
