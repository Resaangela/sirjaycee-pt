<?php
session_start();

if (!isset($_SESSION['users'])) {
    $_SESSION['users'] = [];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $math = $_POST['Mathematics'];
    $science = $_POST['Science'];
    $english = $_POST['English'];
    $history = $_POST['History'];
    $art = $_POST['Art'];

    // calc average
    $total = $math + $science + $english + $history + $art;
    $average = $total / 5;

    //  grade (example grading system)
    if ($average >= 97) {
        $letter = "1.00";
    } elseif ($average >= 94) {
        $letter = "1.25";
    } elseif ($average >= 91) {
        $letter = "1.50";
    } elseif ($average >= 88) {
        $letter = "1.75";
    } elseif ($average >= 85) {
        $letter = "2.00";
    } else {
        $letter = "5.00 (Fail)";
    }

    $status = ($average >= 75) ? "Pass" : "Fail";

    // save data in session
    $_SESSION['users'][] = [
        'name' => $username,
        'Mathematics' => $math,
        'Science' => $science,
        'English' => $english,
        'History' => $history,
        'Art' => $art,
        'Average' => $average,
        'Letter' => $letter,
        'Status' => $status
    ];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Report Card</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: #f9f9f9;
        }

        h1 {
            text-align: center;
            margin-bottom: 25px;
        }

        form {
            max-width: 400px;
            margin: auto;
            background: #fff;
            padding: 20px 30px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 8px;
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        input[type="submit"] {
            background-color: #007bff;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }

        .report-card {
            max-width: 600px;
            margin: 25px auto;
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
        }

        .report-card h2, .report-card h3 {
            margin-bottom: 12px;
        }

        .report-card p {
            margin: 5px 0;
        }

        hr {
            margin: 15px 0;
        }
    </style>
</head>
<body>

<h1>Student Grade Calculator</h1>
<form action="" method="post">
    <label>Student Name:</label>
    <input type="text" name="username" required>

    <label>Mathematics:</label>
    <input type="number" name="Mathematics" required>

    <label>Science:</label>
    <input type="number" name="Science" required>

    <label>English:</label>
    <input type="number" name="English" required>

    <label>History:</label>
    <input type="number" name="History" required>

    <label>Art:</label>
    <input type="number" name="Art" required>

    <input type="submit" name="btnSubmit" value="Submit">
</form>

<?php 
if (!empty($_SESSION['users'])) {
    foreach ($_SESSION['users'] as $user) {
?>
<div class="report-card">
    <h2>Result</h2>
    <h3>Student Report Card</h3>
    <p><strong>Student Name:</strong> <?php echo ($user['name']); ?></p>
    <hr>

    <h3>Individual Subject Grades</h3>
    <p>Mathematics: <?php echo $user['Mathematics']; ?></p>
    <p>Science: <?php echo $user['Science']; ?></p>
    <p>English: <?php echo $user['English']; ?></p>
    <p>History: <?php echo $user['History']; ?></p>
    <p>Art: <?php echo $user['Art']; ?></p>
    <hr>

    <h3>Summary</h3>
    <p>Average: <?php echo number_format($user['Average'], 2); ?></p>
    <p>Letter Grade: <?php echo $user['Letter']; ?></p>
    <p>Status: <?php echo $user['Status']; ?></p>
</div>
<?php 
    } 
} 
?>

</body>
</html>
