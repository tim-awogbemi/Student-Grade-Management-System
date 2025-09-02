<?php
session_start();
require('functions.php');
require('authentication.php');

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['action'])) {
    $studentId = $_POST['studentId'] ?? $_GET['studentId'] ?? null;
    $action = $_POST['action'];
    
    // do the conenction and make db connection
    $dbForAdmin = new Database($_SESSION["username"], $_SESSION["password"]);
    $conn = $dbForAdmin->getConnection();
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    if ($action === "delete") {
        $deleteCourseCode = $_POST['deleteId'];
        $stmt = $conn->prepare("DELETE FROM Courses WHERE user_id = ? AND course_code = ?");
        $stmt->bind_param("is", $studentId, $deleteCourseCode);
        if ($stmt->execute()) {
            $message = "Record deleted successfully";
        } else {
            $message = "Error deleting record";
        }
        $stmt->close();
    } elseif ($action === "update") {
        $updateCourseCode = $_POST['updateCourse'];
        $markToUpdate = $_POST['markToUpdate'];
        $newMark  = $_POST['newMark'];
        
        $allowed = ['Test1', 'Test2', 'Test3', 'Exam'];
        if (!in_array($markToUpdate, $allowed)) {
            $message = "Invalid mark selected";
        } else {
            $sql = "UPDATE Courses SET $markToUpdate = ? WHERE user_id = ? AND course_code = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("dis", $newMark, $studentId, $updateCourseCode);
            if ($stmt->execute()) {
                
            } else {
                $message = "Error updating record";
            }
            $stmt->close();
        }
    } elseif ($action === "reload") {
        if ($conn->query("DELETE FROM Courses") === TRUE) {
            $loadQuery = "LOAD DATA INFILE 'C:/ProgramData/MySQL/MySQL Server 8.0/Uploads/CourseFile.txt' INTO TABLE Courses FIELDS TERMINATED BY ',' LINES TERMINATED BY '\n' (@user_id, course_code, @test1, @test2, @test3, @exam) SET user_id = CAST(@user_id AS UNSIGNED), Test1 = CAST(@test1 AS UNSIGNED), Test2 = CAST(@test2 AS UNSIGNED), Test3 = CAST(@test3 AS UNSIGNED), Exam = CAST(@exam AS UNSIGNED)";
            if ($conn->query($loadQuery) === TRUE) {

            } else {
                $message = "Error reloading data: " . $conn->error;
            }
        } else {
            $message = "Error deleting data: " . $conn->error;
        }
    }
    $conn->close();
    header("Location: results.php?studentId=" . urlencode($studentId));
    exit();
}

if (!isset($_GET['studentId'])) {
    header("Location: students.php");
    exit();
}
$studentId = $_GET['studentId'];
$database = new Database($_SESSION["username"], $_SESSION["password"]);
$result = $database->getStudentDetails($studentId);

$rows = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
}
$msg = $_GET['msg'] ?? "";
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Student Results</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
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
            box-shadow: 2px 2px 15px 2px rgba(0,0,0,0.1),
                        -2px -0px 15px 2px rgba(0,0,0,0.1);
            z-index: 10;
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
    <?php if(!empty($msg)): ?>
    <script>
        alert("<?php echo htmlspecialchars($msg); ?>");
    </script>
    <?php endif; ?>
    
    <div class="container">
        <div class="box">
            <div class="header">
                <p>Student Results</p>
            </div>
            <?php if (!empty($rows)): ?>
                <?php 
                    $studentName = $rows[0]['name'];
                    $studentID   = $rows[0]['id'];
                ?>
                <h2 style="text-align:center;">Name: <?php echo htmlspecialchars($studentName); ?> (ID: <?php echo htmlspecialchars($studentID); ?>)</h2>
                <!-- shiow coyurses -->
                <table>
                    <thead>
                        <tr>
                            <th>Course Code</th>
                            <th>Test1</th>
                            <th>Test2</th>
                            <th>Test3</th>
                            <th>Exam</th>
                            <th>Final Grade</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $hasCourse = false;
                        foreach ($rows as $r):
                            if (empty($r['course_code'])) continue;
                            $hasCourse = true;
                            $test1 = (float)$r['Test1'];
                            $test2 = (float)$r['Test2'];
                            $test3 = (float)$r['Test3'];
                            $exam  = (float)$r['Exam'];
                            $finalGrade = ($test1 * 0.2) + ($test2 * 0.2) + ($test3 * 0.2) + ($exam * 0.4);
                            $finalGrade = number_format($finalGrade, 1);
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($r['course_code']); ?></td>
                            <td><?php echo htmlspecialchars($r['Test1']); ?></td>
                            <td><?php echo htmlspecialchars($r['Test2']); ?></td>
                            <td><?php echo htmlspecialchars($r['Test3']); ?></td>
                            <td><?php echo htmlspecialchars($r['Exam']); ?></td>
                            <td><?php echo $finalGrade; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php if (!$hasCourse): ?>
                    <p style="text-align:center; margin-top:20px;">No courses found for this student.</p>
                <?php endif; ?>
            <?php else: ?>
                <p style="text-align:center; margin-top:20px;">No data found for this student.</p>
            <?php endif; ?>
            
            <div style="text-align:center; margin-top:20px;">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#adminModal">
                    Admin Actions (DELETE / UPDATE)
                </button>
            </div>
            <div style="text-align:center; margin-top:20px;">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#reloadModal">
                    Reload Data
                </button>
            </div>
        </div>
    </div>
    
    <!--modal -->
    <div class="modal fade" id="adminModal" tabindex="-1" role="dialog" aria-labelledby="adminModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">

          <div class="modal-body">
            <!-- tabs -->
            <ul class="nav nav-tabs" id="actionTab" role="tablist">
              <li class="nav-item">
                <a class="nav-link active" id="delete-tab" data-toggle="tab" href="#delete" role="tab" aria-controls="delete" aria-selected="true">DELETE</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" id="update-tab" data-toggle="tab" href="#update" role="tab" aria-controls="update" aria-selected="false">UPDATE</a>
              </li>
            </ul>
            <div class="tab-content" id="actionTabContent" style="margin-top:15px;">
              <!-- delete tab here -->
              <div class="tab-pane fade show active" id="delete" role="tabpanel" aria-labelledby="delete-tab">
                <form method="post" action="">
                  <input type="hidden" name="studentId" value="<?php echo htmlspecialchars($studentId); ?>">
                  <div class="form-group">
                    <label for="deleteId">Course Code to Delete</label>
                    <select class="form-control" id="deleteId" name="deleteId" required>
                      <option value="">-- Select a course --</option>
                      <?php 
                      if (!empty($rows)) {
                          foreach ($rows as $r) {
                              if (empty($r['course_code'])) continue;
                              echo "<option value=\"" . htmlspecialchars($r['course_code']) . "\">" . htmlspecialchars($r['course_code']) . "</option>";
                          }
                      }
                      ?>
                    </select>
                  </div>
                  <button type="submit" name="action" value="delete" class="btn btn-danger">Delete Record</button>
                </form>
              </div>
               <!-- update tab start shere -->
              <div class="tab-pane fade" id="update" role="tabpanel" aria-labelledby="update-tab">
                <form method="post" action="">
                  <input type="hidden" name="studentId" value="<?php echo htmlspecialchars($studentId); ?>">
                  <div class="form-group">
                    <label for="updateCourse">Select Course</label>
                    <select class="form-control" id="updateCourse" name="updateCourse" required>
                      <option value="">-- Select a course --</option>
                      <?php 
                      if (!empty($rows)) {
                          foreach ($rows as $r) {
                              if (empty($r['course_code'])) continue;
                              echo "<option value=\"" . htmlspecialchars($r['course_code']) . "\">" . htmlspecialchars($r['course_code']) . "</option>";
                          }
                      }
                      ?>
                    </select>
                  </div>
                  <div class="form-group">
                    <label for="markToUpdate">Select Mark to Update</label>
                    <select class="form-control" id="markToUpdate" name="markToUpdate" required>
                      <option value="">-- Select a mark --</option>
                      <option value="Test1">Test1</option>
                      <option value="Test2">Test2</option>
                      <option value="Test3">Test3</option>
                      <option value="Exam">Exam</option>
                    </select>
                  </div>
                  <div class="form-group">
                    <label for="newMark">New Mark Value</label>
                    <input type="text" class="form-control" id="newMark" name="newMark" required>
                  </div>
                  <button type="submit" name="action" value="update" class="btn btn-primary">Update Record</button>
                </form>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Reload Data Modal -->
    <div class="modal fade" id="reloadModal" tabindex="-1" role="dialog" aria-labelledby="reloadModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="reloadModalLabel">Reload Courses Data</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <p>This will delete all records from the Courses table and reload data from the file. Are you sure you want to proceed?</p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
            <form method="post" action="" style="display:inline;">
              <input type="hidden" name="action" value="reload">
              <button type="submit" class="btn btn-warning">Reload Data</button>
            </form>
          </div>
        </div>
      </div>
    </div>
    
    <!-- ignore just for boostrap -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    
    <script>
        function selectStudent(id) {
            window.location.href = "results.php?studentId=" + encodeURIComponent(id);
        }
    </script>
</body>
</html>
