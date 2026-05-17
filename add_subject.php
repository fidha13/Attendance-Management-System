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
    $subject_code = $_POST['subject_code'];
    $subject_name = $_POST['subject_name'];

    $sql = "INSERT INTO subjects (subject_code, subject_name) VALUES ('$subject_code', '$subject_name')";
    if (mysqli_query($conn, $sql)) {
        $success = "✅ Subject added successfully!";
    } else {
        $success = "❌ Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Subject - Attendance Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #43cea2, #185a9d); /* green to blue gradient */
            font-family: 'Segoe UI', sans-serif;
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
            background-color: #185a9d;
            border: none;
            color: white;
            font-weight: bold;
            padding: 10px;
            border-radius: 8px;
        }
        .btn-custom:hover {
            background-color: #134d7e;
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
            color: #185a9d;
            display: block;
            text-align: center;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-box col-md-6 mx-auto">
            <span class="icon-box"><i class="fas fa-book"></i></span>
            <h3>Add New Subject</h3>
            <?php if ($success) { echo "<div class='alert alert-info'>$success</div>"; } ?>
            <form method="POST">
                <div class="mb-3">
                    <label><i class="fas fa-code"></i> Subject Code</label>
                    <input type="text" name="subject_code" class="form-control" placeholder="Enter Subject Code (e.g. CS101)" required>
                </div>
                <div class="mb-3">
                    <label><i class="fas fa-book-open"></i> Subject Name</label>
                    <input type="text" name="subject_name" class="form-control" placeholder="Enter Subject Name" required>
                </div>
                <button type="submit" class="btn btn-custom w-100"><i class="fas fa-plus-circle"></i> Add Subject</button>
                <a href="dashboard.php" class="btn back-btn w-100 mt-2"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
            </form>
        </div>
    </div>
</body>
</html>
