 <?php
include("includes/config.php");
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Attendance Percentage</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <h2>Attendance Percentage</h2>
    <form method="GET" action="">
        <label for="student">Select Student:</label>
        <select name="student_id" required>
            <?php
            $query = "SELECT * FROM students";
            $result = mysqli_query($conn, $query);
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<option value='".$row['id']."'>".$row['name']."</option>";
            }
            ?>
        </select>

        <label for="subject">Select Subject:</label>
        <select name="subject_id" required>
            <?php
            $query = "SELECT * FROM subjects";
            $result = mysqli_query($conn, $query);
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<option value='".$row['id']."'>".$row['subject_name']."</option>";
            }
            ?>
        </select>

        <input type="submit" value="View Percentage">
    </form>

    <?php
    if (isset($_GET['student_id']) && isset($_GET['subject_id'])) {
        $student_id = $_GET['student_id'];
        $subject_id = $_GET['subject_id'];

        $query_total = "SELECT COUNT(*) as total_classes 
                        FROM attendance 
                        WHERE subject_id='$subject_id' AND student_id='$student_id'";
        $result_total = mysqli_query($conn, $query_total);
        $total_classes = mysqli_fetch_assoc($result_total)['total_classes'];

        $query_present = "SELECT COUNT(*) as present_count 
                          FROM attendance 
                          WHERE subject_id='$subject_id' AND student_id='$student_id' AND status='Present'";
        $result_present = mysqli_query($conn, $query_present);
        $present_count = mysqli_fetch_assoc($result_present)['present_count'];

        if ($total_classes > 0) {
            $percentage = ($present_count / $total_classes) * 100;
            echo "<h3>Attendance Percentage</h3>";
            echo "<p>Total Classes: $total_classes</p>";
            echo "<p>Present: $present_count</p>";
            echo "<p>Percentage: ".round($percentage, 2)."%</p>";
        } else {
            echo "<p>No attendance records found for this student and subject.</p>";
        }
    }
    ?>
</body>
</html>
