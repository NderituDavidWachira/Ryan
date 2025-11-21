<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Ryan Technology Dashboard</title>

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            color: #333;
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

        
        .container {
            width: 95%;              
            margin: 30px auto;
            display: grid;
            grid-template-columns: repeat(3, 1fr); 
            gap: 25px;
        }

        .course-box {
            background: #fff;
            display: flex;
            align-items: stretch;
            gap: 0;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(0,0,0,0.1);
            transition: 0.2s;
        }

        .course-box:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }

        .course-box:nth-child(even) {
            flex-direction: row-reverse;
        }

        .course-img {
            flex: 1;
            display: flex;
        }

        .course-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .course-content {
            flex: 1.2;
            padding: 20px;
        }

        .course-content h3 {
            margin: 0 0 10px;
            font-size: 20px;
            color: #1f2a38;
        }

        .course-content p {
            margin: 0 0 15px;
            color: #555;
            font-size: 15px;
            line-height: 1.4;
        }

        .enroll-btn {
            padding: 10px 18px;
            background: #0073e6;
            color: #fff;
            font-weight: bold;
            text-decoration: none;
            border-radius: 8px;
            display: inline-block;
        }

        .enroll-btn:hover {
            background: #005bb5;
        }

        footer {
            background: #1f2a38;
            margin-top: 40px;
            padding: 20px;
            text-align: center;
            color: #fff;
            font-size: 14px;
        }

        
        @media(max-width: 1200px) {
            .container {
                grid-template-columns: repeat(2, 1fr); /* 2 per row on medium screens */
            }
        }

        @media(max-width: 650px) {
            .container {
                grid-template-columns: 1fr; /* 1 per row on mobile */
            }
            .course-box {
                flex-direction: column;
            }
            .course-img {
                width: 100%;
                height: 220px;
            }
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

<div class="container">

<?php
$courses = [
    ["name" => "WordPress Bootcamp", "description" => "Unlock modern website creation with our practical WordPress Bootcamp.", "img" => "images/wordpress.png"],
    ["name" => "Cyber Security", "description" => "Protect systems, networks, and data from attacks.", "img" => "images/David.jpg"],
    ["name" => "Web Development", "description" => "Learn HTML, CSS, JavaScript & PHP for real-world websites.", "img" => "images/1630.jpg"],
    ["name" => "Networking", "description" => "Master LAN, WAN, IP addressing & routers.", "img" => "images/networking.jpg"],
    ["name" => "Graphic Design", "description" => "Master Photoshop, Illustrator & CorelDRAW.", "img" => "images/graphic_design.jpg"],
    ["name" => "Computer Packages", "description" => "Essential office IT skills for beginners.", "img" => "images/1630.jpg"],
    ["name" => "Data Analysis", "description" => "Excel, Power BI, SQL, Python analysis tools.", "img" => "images/data_analysis.jpg"]
];

foreach ($courses as $course) {
    echo "
    <div class='course-box'>
        <div class='course-img'>
            <img src='{$course['img']}' alt='{$course['name']}'>
        </div>

        <div class='course-content'>
            <h3>{$course['name']}</h3>
            <p>{$course['description']}</p>
            <a href='#' class='enroll-btn'>Enroll</a>
        </div>
    </div>
    ";
}
?>

</div>

<footer>© 2025 Ryan Technology. All Rights Reserved.</footer>

</body>
</html>
