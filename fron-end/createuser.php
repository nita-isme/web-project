<?php
session_start(); // ចាប់ផ្ដើម Session ជានិច្ច
$conn = new mysqli("localhost", "root", "", "library");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ទទួលទិន្នន័យពី Form​ html
    $first = $_POST['firstname'];
    $last = $_POST['lastname'];
    $email = $_POST['email'];
    $subjectid=$_POST['subjectid'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT); // លាក់លេខសម្ងាត់
    // បញ្ចូលទៅក្នុង Database
    $sql = "INSERT INTO tbluser (firstname, lastname, email, password) VALUES ('$first',
     '$last', '$email', '$pass')";
    if ($conn->query($sql) === TRUE) {

        // បង្កើត Session បន្ទាប់ពីចុះឈ្មោះជោគជ័យ
        $_SESSION['user_id'] = $conn->insert_id; // យក ID ចុងក្រោយដែលទើបបញ្ចូល
        //បញ្ជូនទៅកាន់ទំព័រដែលមានប៊ូតុង Download
        header("Location: booklist.php?subject_id={$subjectid}");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
$conn->close();
