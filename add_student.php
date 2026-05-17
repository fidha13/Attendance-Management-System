 <?php
session_start();
include "includes/config.php";

// ✅ Redirect if not logged in
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$success = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $roll_no = $_POST['roll_no'];
    $name = $_POST['name'];
    $class = $_POST['class'];

    $sql = "INSERT INTO students (roll_no, name, class) VALUES ('$roll_no', '$name', '$class')";
    if (mysqli_query($conn, $sql)) {
        $success = "✅ Student added successfully!";
    } else {
        $success = "❌ Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Student - Attendance Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet"> <!-- Font Awesome -->
    <style>
        body {
            background: linear-gradient(135deg, #74ebd5, #ACB6E5); /* Nice gradient background */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .container {
            margin-top: 70px;
        }
        .form-box {
            background: #fff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0px 8px 20px rgba(0,0,0,0.15);
        }
        .form-box h3 {
            text-align: center;
            margin-bottom: 25px;
            font-weight: bold;
            color: #333;
        }
        .form-control {
            border-radius: 8px;
        }
        .btn-custom {
            background-color: #4CAF50;
            border: none;
            color: white;
            font-weight: bold;
            padding: 10px;
            border-radius: 8px;
        }
        .btn-custom:hover {
            background-color: #45a049;
        }
        .back-btn {
            background-color: #6c757d;
            border: none;
            color: white;
            border-radius: 8px;
            padding: 10px;
        }
        .icon-box {
            font-size: 45px;
            color: #4CAF50;
            display: block;
            text-align: center;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-box col-md-6 mx-auto">
            <span class="icon-box"><i class="fas fa-user-plus"></i></span>
            <h3>Add New Student</h3>
            <?php if ($success) { echo "<div class='alert alert-info'>$success</div>"; } ?>
            <form method="POST">
                <div class="mb-3">
                    <label><i class="fas fa-id-card"></i> Roll Number</label>
                    <input type="text" name="roll_no" class="form-control" placeholder="Enter Roll Number" required>
                </div>
                <div class="mb-3">
                    <label><i class="fas fa-user"></i> Student Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter Student Name" required>
                </div>
                <div class="mb-3">
                    <label><i class="fas fa-school"></i> Class</label>
                    <input type="text" name="class" class="form-control" placeholder="Enter Class" required>
                </div>
                <button type="submit" class="btn btn-custom w-100"><i class="fas fa-plus-circle"></i> Add Student</button>
                <a href="dashboard.php" class="btn back-btn w-100 mt-2"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
            </form>
        </div>
    </div>
</body>
</html>
