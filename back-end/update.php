<?php
$conn = new mysqli("localhost", "root", "", "library");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$file = $_FILES['book-cover'];
$fileName = $file['name'];
$fileTmpName = $file['tmp_name'];
$uploadPath = "../img/" . $fileName;
$filepath= "/fron-end/img/" . $fileName;

//for uplond file pdf 
$file_pdf= $_FILES['file-pdf'];
$filepdf_name= $file_pdf['name'];
$filepdf_Tmpname = $file_pdf['tmp_name'];
$uploadPath_pdf ="../pdf/" . $filepdf_name;
$filepdf_path ="/fron-end/pdf/". $filepdf_name;


// Move the file to your local folder
move_uploaded_file($fileTmpName, $uploadPath);
move_uploaded_file($filepdf_Tmpname,$uploadPath_pdf);
$types = "sss";
$data = [$_POST['title'],$_POST['author'],$_POST['text']];
$sql = "UPDATE tblbooks SET title=? , author=? , texts=? ";
 if(!empty($fileName)){
    $sql = $sql . ",books_pic=? ";
    $types = $types . "s";
    array_push($data,$filepath);
 }
 if(!empty($filepdf_name)){
    $sql = $sql . ",pdfname=? ";
    $types = $types . "s";
    array_push($data,$filepdf_path);
 }
 $sql = $sql ."where bookid=?";
 $types = $types . "i";
 array_push($data,$_POST['id']);
 
$stmt = $conn->prepare($sql);
$stmt->bind_param($types ,...$data);
$stmt->execute();
header("Location: ../fron-end/dashboard.php");
