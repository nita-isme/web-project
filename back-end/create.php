<?php
$conn = new mysqli("localhost", "root", "", "library");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$sql= "INSERT INTO tblbooks(title, author,
 texts,subjectid,pdfname,books_pic)
 values(?,?,?,?,?,?)";

$file = $_FILES['book-cover'];
$fileName = $file['name'];
$fileTmpName = $file['tmp_name'];
$uploadPath = "../fron-end/img/" . $fileName;
$filepath= "/fron-end/img/" . $fileName;

//for uplond file pdf 
$file_pdf= $_FILES['file-pdf'];
$filepdf_name= $file_pdf['name'];
$filepdf_Tmpname = $file_pdf['tmp_name'];
$uploadPath_pdf ="../fron-end/pdf/" . $filepdf_name;
$filepdf_path ="/fron-end/pdf/". $filepdf_name;


// Move the file to your local folder
move_uploaded_file($fileTmpName, $uploadPath);
move_uploaded_file($filepdf_Tmpname,$uploadPath_pdf);

$types = "ssssss";
$data = [$_POST['title'],$_POST['author'],$_POST['text'],$_POST['skill']
,$filepdf_path,$filepath];
$sql= "INSERT INTO tblbooks(title, author, texts,subject_id,
pdfname,books_pic) values(?,?,?,?,?,?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param($types ,...$data);

$stmt->execute();
header("Location: ../fron-end/dashboard.php");

?>