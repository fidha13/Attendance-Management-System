<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'includes/config.php';

// Simulating logged-in teacher (replace with session in real use)
$teacher_id = 1; // Example: logged-in teacher ID = 1

if (isset($_POST['save'])) {
    $subject_id = $_POST['subject_id'];
    $date = $_POST['date'];

    foreach ($_POST['status'] as $student_id => $status) {
        mysqli_query($conn, "INSERT INTO attendance (student_id, subject_id, teacher_id, date, status)
            VALUES ('$student_id', '$subject_id', '$teacher_id', '$date', '$status')");
    }
    echo "<script>alert('Attendance Saved Successfully!');</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Mark Attendance</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #4facfe, #00f2fe);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Segoe UI', sans-serif;
    }
    .attendance-box {
      background: #fff;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
      width: 95%;
      max-width: 1000px;
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
      font-weight: 600;
    }
    .form-label {
      font-weight: 500;
    }
    table {
      margin-top: 20px;
    }
    .btn-primary {
      width: 100%;
      border-radius: 10px;
      padding: 10px;
      font-size: 16px;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <div class="attendance-box">
    <h2><i class="fas fa-clipboard-check text-primary"></i> Mark Attendance</h2>

    <form method="POST" action="">
      <div class="row mb-3">
        <div class="col-md-6">
          <label class="form-label">Subject:</label>
          <select name="subject_id" class="form-select" required>
            <option value="">-- Select Subject --</option>
            <?php
            // Fetch subjects from subjects table
            $subjects = mysqli_query($conn, "SELECT * FROM subjects");
            while ($subject = mysqli_fetch_assoc($subjects)) {
                echo "<option value='{$subject['id']}'>{$subject['subject_name']} ({$subject['subject_code']})</option>";
            }
            ?>
          </select>
        </div>

        <div class="col-md-6">
          <label class="form-label">Date:</label>
          <input type="date" name="date" class="form-control" required>
        </div>
      </div>

      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <th>Roll No</th>
            <th>Name</th>
            <th>Class</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php
          // Fetch students
          $students = mysqli_query($conn, "SELECT * FROM students");
          while ($student = mysqli_fetch_assoc($students)) {
              echo "
                <tr>
                  <td>{$student['roll_no']}</td>
                  <td>{$student['name']}</td>
                  <td>{$student['class']}</td>
                  <td>
                    <label class='me-3'>
                      <input type='radio' name='status[{$student['id']}]' value='Present' required>
                      <i class='fas fa-check text-success'></i> Present
                    </label>
                    <label>
                      <input type='radio' name='status[{$student['id']}]' value='Absent'>
                      <i class='fas fa-times text-danger'></i> Absent
                    </label>
                  </td>
                </tr>
              ";
          }
          ?>
        </tbody>
      </table>

      <button type="submit" name="save" class="btn btn-primary">
        <i class="fas fa-save"></i> Save Attendance
      </button>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
