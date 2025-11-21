<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: #f8f9fc;
        }

        /* ----- Sidebar ----- */
        .sidebar {
            width: 260px;
            background: #111827;
            height: 100vh;
            position: fixed;
            color: #fff;
            padding-top: 25px;
        }

        .sidebar h2 {
            text-align: center;
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 25px;
        }

        .menu a {
            display: block;
            padding: 14px 25px;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 15px;
            border-left: 4px solid transparent;
        }

        .menu a:hover,
        .menu .active {
            background: #1f2937;
            border-left: 4px solid #2563eb;
            color: #fff;
        }

        /* ------ Main Area ------ */
        .main {
            margin-left: 260px;
            padding: 30px;
        }

        .top-greeting {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .avatar-circle {
            width: 80px;
            height: 80px;
            background: #000;
            color: #fff;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 30px;
            font-weight: bold;
        }

        .upload-btn {
            padding: 8px 15px;
            background: #2563eb;
            color: #fff;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
        }

        /* ----- Dashboard Cards ----- */
        .cards {
            display: flex;
            gap: 25px;
            margin-top: 30px;
        }

        .card-box {
            flex: 1;
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        .card-box h1 {
            font-size: 40px;
            margin: 10px 0;
            color: #111;
        }

        /* ----- Courses Section ----- */
        .course-card {
            margin-top: 40px;
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            display: flex;
            gap: 20px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .course-img {
            width: 160px;
            height: 120px;
            background: #ddd;
            border-radius: 10px;
        }

        .progress-bar {
            width: 100%;
            height: 10px;
            background: #e5e7eb;
            border-radius: 10px;
            margin-top: 10px;
        }

        .progress {
            height: 10px;
            width: 35%;
            background: #16a34a;
            border-radius: 10px;
        }
    </style>
</head>

<body>

<?php if($student): ?>
    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2><?php echo strtoupper(substr($student['fullname'],0,2)); ?></h2>

        <div class="menu">
            <a class="active">Dashboard</a>
            <a>My Profile</a>
            <a>Enrolled Courses</a>
            <a>Reviews</a>
            <a>My Quiz Attempts</a>
            <a>Wishlist</a>
            <a>Order History</a>
            <a>Q&A</a>
            <a>Calendar</a>
            <a>Settings</a>
            <a href="logout.php" style="color:#ef4444;">Logout</a>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main">
        <div class="top-greeting">
            <h2>Hello, <strong><?php echo htmlspecialchars($student['fullname']); ?></strong></h2>
            <a class="upload-btn">Set Your Profile Photo</a>
        </div>

        <!-- STAT CARDS -->
        <div class="cards">
            <div class="card-box">
                <h1>1</h1>
                <p>Enrolled Courses</p>
            </div>
            <div class="card-box">
                <h1>1</h1>
                <p>Active Courses</p>
            </div>
            <div class="card-box">
                <h1>0</h1>
                <p>Completed Courses</p>
            </div>
        </div>

        <!-- IN PROGRESS COURSE -->
        <div class="course-card">
            <div class="course-img"></div>

            <div>
                <h3><?php echo htmlspecialchars($student['course']); ?></h3>
                <p>Completed Lessons: 0 of 7</p>

                <div class="progress-bar">
                    <div class="progress"></div>
                </div>

                <small>35% Complete</small>
            </div>
        </div>
    </div>

<?php else: ?>

<div class="main">
    <h2>Welcome to RyanTech Dashboard</h2>
    <p>Please login/register to continue.</p>
</div>

<?php endif; ?>

</body>
</html>
