<?php
session_start();
include "includes/config.php";

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

// ✅ Fetch counts
$students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM students"))['total'];
$subjects = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM subjects"))['total'];

$today = date('Y-m-d');
$present = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS present_count FROM attendance WHERE date='$today' AND status='Present'"))['present_count'];
$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total_count FROM attendance WHERE date='$today'"))['total_count'];
$attendancePercent = ($total > 0) ? round(($present / $total) * 100, 2) : 0;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Attendance Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
        .sidebar {
            width: 240px;
            height: 100vh;
            background: #667eea;
            color: white;
            padding: 20px;
            position: fixed;
        }
        .sidebar h4 { color: #fff; text-align: center; margin-bottom: 25px; }
        .sidebar .nav-link { color: #ddd; margin: 8px 0; }
        .sidebar .nav-link:hover { background: #5a67d8; border-radius: 6px; color: #fff; }
        .main-content { margin-left: 240px; padding: 30px; }
        .card { border-radius: 15px; box-shadow: 0px 6px 15px rgba(0,0,0,0.1); }
        .logout-btn { background: #e53e3e; border: none; }
        .logout-btn:hover { background: #c53030; }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <h4><i class="fas fa-school"></i> AMS</h4>
        <ul class="nav flex-column">
            <li><a href="dashboard.php" class="nav-link"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="add_student.php" class="nav-link"><i class="fas fa-user-plus"></i> Add Student</a></li>
            <li><a href="add_subject.php" class="nav-link"><i class="fas fa-book"></i> Add Subject</a></li>
            <li><a href="mark_attendance.php" class="nav-link"><i class="fas fa-clipboard-check"></i> Mark Attendance</a></li>
            <li><a href="view_attendance.php" class="nav-link"><i class="fas fa-chart-line"></i> View Attendance</a></li>
            <li><a href="logout.php" class="nav-link text-danger"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-tachometer-alt"></i> Dashboard</h2>
            <a href="logout.php" class="btn btn-danger logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="card text-bg-primary mb-3">
                    <div class="card-body text-center">
                        <i class="fas fa-users fa-2x"></i>
                        <h5 class="card-title mt-2">Total Students</h5>
                        <p class="card-text fs-4"><?php echo $students; ?></p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card text-bg-success mb-3">
                    <div class="card-body text-center">
                        <i class="fas fa-book-open fa-2x"></i>
                        <h5 class="card-title mt-2">Total Subjects</h5>
                        <p class="card-text fs-4"><?php echo $subjects; ?></p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card text-bg-warning mb-3">
                    <div class="card-body text-center">
                        <i class="fas fa-calendar-check fa-2x"></i>
                        <h5 class="card-title mt-2">Today’s Attendance</h5>
                        <p class="card-text fs-4"><?php echo $attendancePercent; ?>%</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
