<?php
include "config.php";
session_start();
$servername = "localhost";  
$username = "root";         
$password = "";            
$dbname = "todo_db";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["task"])) {
    echo "<script>alert('done');</script>";

    $task = $_POST["task"];
    
    $query = "INSERT INTO todotask (task) VALUES ('$task')";

    if ($conn->query($query) === TRUE) {
        echo "Task added successfully!";
    } else {
        echo "Error: " . $conn->error;
    }

    $conn->close();
}
?>
