<?php

class Database
{
    private $hostname = 'localhost';
    private $username;
    private $password;
    private $database = 'cp476';

    function __construct($username, $password)
    {
        $this->username = $username;
        $this->password = $password;

    }

    public function getConnection() {
        $conn = new mysqli($this->hostname, $this->username, $this->password, $this->database);
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        return $conn;
    }
    

    function getHost()
    {
        return $this->hostname;
    }
    function getUsername()
    {
        return $this->username;
    }
    function getPassword()
    {
        return $this->password;
    }
    function getDatabase()
    {
        return $this->database;
    }

    function connect()
    {
        try {
            $conn = new mysqli($this->hostname, $this->username, $this->password, $this->database);

            if ($conn->connect_error) {
                return false;
            }
            $conn->close();
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    function getStudents()
    {
        $conn = new mysqli($this->hostname, $this->username, $this->password, $this->database);
        if ($conn->connect_error) 
        {
            die("Connection failed: " . $conn->connect_error);
        }

        $sql = "SELECT DISTINCT Courses.user_id, Users.id, Users.name FROM Courses INNER JOIN Users ON Courses.user_id=Users.id ORDER BY Users.id";
        $result = $conn->query($sql);
        $conn->close();
        return $result;
    }

    public function getStudentDetails($id)
{
    $conn = new mysqli($this->hostname, $this->username, $this->password, $this->database);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    $sql = "SELECT Users.id, Users.name, Courses.course_code, Courses.Test1, Courses.Test2, Courses.Test3, Courses.Exam FROM Users LEFT JOIN Courses ON Users.id = Courses.user_id WHERE Users.id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
    $conn->close();
    return $result;
}


}

?>