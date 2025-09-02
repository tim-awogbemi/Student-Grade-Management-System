<?php
session_start();
require('functions.php');
require('authentication.php');

// Ensure the user is logged in
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}

$database = new Database($_SESSION["username"], $_SESSION["password"]);
$result = $database->getStudents();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Students</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Roboto", sans-serif;
            font-optical-sizing: auto;
            font-weight: 600;
            font-style: normal;
            font-variation-settings: "wdth" 100;
        }
        
        body {
            background: url(bg.jpg);
            background-size: cover;
        }
        
        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            position: relative;
        }
        
        .box {
            width: 1500px;
            background: #fff;
            backdrop-filter: blur(20px);
            border-radius: 30px;
            padding: 40px;
            box-shadow: 2px 2px 15px 2px rgba(0, 0, 0, 0.1),
                        -2px -0px 15px 2px rgba(0, 0, 0, 0.1);
            z-index: 10;
        }
        
        .header header {
            display: flex;
            justify-content: right;
        }
        
        .header p {
            font-size: 25px;
            font-weight: 800;
            margin-top: 10px;
            text-align: center;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }
        
        table thead {
            background-color: #1e263a;
            color: #fff;
        }
        
        table th, table td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: center;
        }
        
        table tbody tr:hover {
            background-color: #f2f2f2;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="box">
            <div class="header">
                <p>Students</p>
            </div>
            <?php if($result): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Student Name</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr onclick="selectStudent('<?php echo htmlspecialchars($row['id']); ?>')">
                            <td><?php echo htmlspecialchars($row['id']); ?></td>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="text-align: center; margin-top: 20px;">No students found.</p>
            <?php endif; ?>
        </div>
    </div>
    <script>
    
        function selectStudent(id) {
            // You can use this function to, for example, redirect or open a details view.
            
            window.location.href = "results.php?studentId=" + encodeURIComponent(id);
        }
    </script>
</body>
</html>
