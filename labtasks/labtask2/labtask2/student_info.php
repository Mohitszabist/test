<!DOCTYPE html>
<html>
<head>
  <title>Student Information Processor</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f1f5f9;
      padding: 40px;
    }
    h2 {
      text-align: center;
      color: #007bff;
      margin-bottom: 20px;
    }
    table {
      width: 80%;
      margin: auto;
      border-collapse: collapse;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      background: white;
    }
    th, td {
      padding: 12px;
      border: 1px solid #ddd;
      text-align: center;
    }
    th {
      background: #007bff;
      color: white;
    }
    tr:nth-child(even) {
      background: #f9f9f9;
    }
  </style>
</head>
<body>

<h2>Dynamic Student Information Processor</h2>

<?php
// ---------- FUNCTION TO CALCULATE STATUS ----------
function process_student(&$student) {
    // Convert marks string to array
    $student['marks'] = explode(",", $student['marks']);

    // Cast age to integer (if it contains "years")
    $student['age'] = (int)$student['age'];

    // Calculate total and average
    $total = array_sum($student['marks']);
    $avg = $total / count($student['marks']);
    $student['average'] = round($avg, 2);

    // Determine status based on average
    if ($avg >= 80)
        $student['status'] = "Excellent";
    elseif ($avg >= 60)
        $student['status'] = "Good";
    elseif ($avg >= 40)
        $student['status'] = "Pass";
    else
        $student['status'] = "Fail";

    // Assign message based on status using switch
    switch ($student['status']) {
        case "Excellent":
            $student['message'] = "Awarded Scholarship";
            break;
        case "Good":
            $student['message'] = "Can Apply for Internship";
            break;
        case "Pass":
            $student['message'] = "Needs Improvement";
            break;
        case "Fail":
            $student['message'] = "Repeat Semester";
            break;
    }
}

// ---------- MULTIPLE STUDENTS ----------
$students = [
    ["name" => "Bhoomi", "age" => 20, "marks" => "78,65,90,55,88"],
    ["name" => "Teesha", "age" => "21 years", "marks" => "90,85,92,80,88"],
    ["name" => "Sineha", "age" => 21, "marks" => "30,45,28,40,35"]
];

// Process each student
foreach ($students as &$stu) {
    process_student($stu);
}
unset($stu); // avoid reference issues
?>

<!-- ---------- DISPLAY IN TABLE ---------- -->
<table>
  <tr>
    <th>Name</th>
    <th>Age</th>
    <th>Marks</th>
    <th>Average</th>
    <th>Status</th>
    <th>Message</th>
  </tr>
  <?php foreach ($students as $s): ?>
  <tr>
    <td><?= $s['name'] ?></td>
    <td><?= $s['age'] ?></td>
    <td><?= implode(", ", $s['marks']) ?></td>
    <td><?= $s['average'] ?></td>
    <td><?= $s['status'] ?></td>
    <td><?= $s['message'] ?></td>
  </tr>
  <?php endforeach; ?>
</table>

</body>
</html>
