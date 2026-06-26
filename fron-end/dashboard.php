<?php
session_start();
if (!(isset($_SESSION['login']) && ($_SESSION['login'] == "Success"))) {
    header("Location: signup.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "library");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// បានបន្ថែម pdfname ចូលក្នុង SQL ដើម្បីកុំឱ្យលោត Error ត្រង់តារាង
$sql = "SELECT bookid, title, author, texts, books_pic, pdfname FROM tblbooks";
$result = $conn->query($sql);
$books = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Dashboard</title>
   <link rel="stylesheet" href="style.css?v=5.0">
    <link rel="stylesheet" href="dashboard.css?v=5.0">
</head>
<body>

    <?php include 'header.php'; ?>

    <div class="dashboard-container">
        
        <div class="dashboard-header">
            <h1>Dashboard គ្រប់គ្រងសៀវភៅ</h1>
            <a href="new-book.php" class="btn-upload">Upload Books</a>
        </div>

        <table class="styled-table">
            <thead>
                <tr>
                    <th>Book Cover</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Text</th>
                    <th>PDFile</th>
                    <th style="text-align: center;">Actions</th> 
                </tr>
            </thead>
            <tbody>
                <?php foreach ($books as $book): ?>
                    <tr>
                        <td class="td-img">
                            <img src="../<?= $book['books_pic'] ?>" alt="Cover">
                        </td>
                        <td class="td-title"><?= htmlspecialchars($book['title']) ?></td>
                        <td class="td-author"><?= htmlspecialchars($book['author']) ?></td>
                        <td class="td-text"><?= htmlspecialchars($book['texts']) ?></td>
                        <td class="td-pdf"><?= htmlspecialchars($book['pdfname']) ?></td>
                        
                        <td>
                            <div class="action-buttons">
                                <a href="edit-book.php?id=<?= htmlspecialchars($book['bookid']) ?>" class="btn-edit">Edit</a>
                                
                                <form action="../back-end/delete.php" method="POST" onsubmit="return confirm('តើអ្នកពិតជាចង់លុបសៀវភៅនេះមែនទេ?');">
                                    <input type="hidden" name="id" value="<?= htmlspecialchars($book['bookid']) ?>">
                                    <button type="submit" class="btn-delete">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</body>
</html>