<?php
$conn = new mysqli("localhost", "root", "", "library");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$sql = "DELETE from tblbooks where bookid=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i",$_POST['id']);
$stmt->execute();
header("Location: ../fron-end/dashboard.php");
?>