  <?php
session_start();
include "db_connect.php";

// Check teacher login
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

// Fetch subjects assigned to this teacher
$teacher_email = $_SESSION['email'];
$sql = "SELECT s.id, s.name, c.name AS class_name 
        FROM subjects s 
        JOIN classes c ON s.class_id = c.id
        WHERE s.teacher_email = '$teacher_email'";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Select Subject</title>
</head>
<body>
  <h2>Select Subject & Date</h2>
  <form action="mark_attendance.php" method="get">
    <label>Subject:</label>
    <select name="subject_id" required>
      <?php while($row = $result->fetch_assoc()): ?>
        <option value="<?php echo $row['id']; ?>">
          <?php echo $row['class_name'] . " - " . $row['name']; ?>
        </option>
      <?php endwhile; ?>
    </select>
    <br><br>
    <label>Date:</label>
    <input type="date" name="date" value="<?php echo date('Y-m-d'); ?>" required>
    <br><br>
    <button type="submit">Continue</button>
  </form>
</body>
</html>
