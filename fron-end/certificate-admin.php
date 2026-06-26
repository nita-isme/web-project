<?php
session_start();
$conn = new mysqli("localhost", "root", "", "library");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ទទួលទិន្នន័យពី Form​ html
    $username = $_POST['username'];
    $password = $_POST['password'];
    // ទាញពី Database
    $sql = "SELECT*FROM admin WHERE admin_name =? and
     password =? ";
     // 7. Prepare and bind
        $stmt = $conn->prepare($sql);
            $stmt->bind_param("ss", $username, $password);
     // 8. Execute and check re​sult
$stmt->execute();
$result = $stmt->get_result();
if ($result && $result->num_rows > 0) {
    $_SESSION['login'] = "Success";
    header("Location: dashboard.php");
        exit();
} else {
    $_SESSION['login'] = "Fail";
    header("Location: login.php");
        exit();
}
}
$conn->close();
