<?php
$conn = new mysqli("localhost", "root", "", "library");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$id = $_GET['id'];
$sql = "SELECT * FROM tblbooks where bookid=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$book = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="edit-book.css">
</head>
<body>

    <?php include 'header.php'; ?>

    <div class="edit-container">
        <div class="edit-card">
            
            <h1>EDITE BOOKS</h1>
            
            <form action="../back-end/update.php" method="post" enctype="multipart/form-data">

                <input type="hidden" name="id" value="<?= htmlspecialchars($book['bookid']) ?>">

                <div class="cover-preview-section">
                    <label>Book Cover</label>
                    <div class="img-box">
                        <img src="../<?= $book['books_pic'] ?>" alt="Cover">
                    </div>
                    <input type="file" name="book-cover" accept="image/*">
                </div>

                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="title" value="<?= htmlspecialchars(trim($book['title'])) ?>">
                </div>

                <div class="form-group">
                    <label>Author</label>
                    <input type="text" name="author" value="<?= htmlspecialchars(trim($book['author'])) ?>">
                </div>

                <div class="form-group">
                    <label>Text</label>
                    <input type="text" name="text" value="<?= htmlspecialchars(trim($book['texts'])) ?>">
                </div>

                <div class="form-group">
                    <label>PDF (បច្ចុប្បន្ន៖ <span class="pdf-name"><?= htmlspecialchars($book['pdfname']) ?></span>)</label>
                    <input type="file" name="file-pdf" accept=".pdf, application/pdf">
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-update">Update</button> 
                    <a href="dashboard.php" class="btn-cancel">Cancel</a>
                </div>

            </form>
        </div>
    </div>

</body>
</html>