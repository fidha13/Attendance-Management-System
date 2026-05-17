 <?php
include('db_connect.php');

$query = "
SELECT s.id, s.roll_no, s.name, s.class, a.date, a.status
FROM students s
JOIN attendance a ON s.id = a.student_id
ORDER BY a.date DESC
";

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
  <title>View Attendance</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f4f6f9;
      margin: 0;
      padding: 0;
    }
    h2 {
      text-align: center;
      margin-top: 40px;
      color: #333;
    }
    table {
      width: 85%;
      margin: 30px auto;
      border-collapse: collapse;
      background: #fff;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    th, td {
      border: 1px solid #ddd;
      padding: 10px;
      text-align: center;
    }
    th {
      background-color: #007BFF;
      color: white;
    }
    tr:nth-child(even) {
      background-color: #f9f9f9;
    }
    a.back-btn {
      display: block;
      width: fit-content;
      margin: 20px auto;
      text-decoration: none;
      background-color: #007BFF;
      color: white;
      padding: 10px 20px;
      border-radius: 6px;
      font-weight: 500;
    }
    a.back-btn:hover {
      background-color: #0056b3;
    }
  </style>
</head>
<body>
  <h2>📋 Attendance Records</h2>
  <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>

  <table>
    <tr>
      <th>ID</th>
      <th>Roll No</th>
      <th>Name</th>
      <th>Class</th>
      <th>Date</th>
      <th>Status</th>
    </tr>

    <?php
    if ($result && $result->num_rows > 0) {
      while($row = $result->fetch_assoc()) {
        echo "<tr>
          <td>{$row['id']}</td>
          <td>{$row['roll_no']}</td>
          <td>{$row['name']}</td>
          <td>{$row['class']}</td>
          <td>{$row['date']}</td>
          <td>{$row['status']}</td>
        </tr>";
      }
    } else {
      echo "<tr><td colspan='6'>No attendance records found.</td></tr>";
    }
    ?>
  </table>
</body>
</html>
