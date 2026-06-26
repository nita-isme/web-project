<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload New Book</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="new-book.css">
</head>
<body>

    <?php include 'header.php'; ?>

    <div class="upload-container">
        <div class="upload-card">
            
            <h1>Upload BOOKS</h1>
            <p class="subtitle">បន្ថែមសៀវភៅថ្មីទៅក្នុងប្រព័ន្ធ</p>
            
            <form action="../back-end/create.php" method="post" enctype="multipart/form-data">
                
                <div class="form-group">
                    <label for="skill">Skills</label>
                    <select name="skill" id="skill">
                        <option value="1">Cloud Computing</option>
                        <option value="2">Data Engineering</option>
                        <option value="3">Data Science</option>
                        <option value="4">Programming</option>
                    </select>
                </div>

                <input type="hidden" name="id">

                <div class="form-group file-group">
                    <label>Book Cover</label>
                    <div class="file-drop-area">
                        <input type="file" name="book-cover" accept="image/*">
                        <span class="file-custom-text">ជ្រើសរើសរូបភាពក្រប (Image Only)</span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="title">Title</label>
                    <input type="text" id="title" name="title" placeholder="បញ្ចូលចំណងជើងសៀវភៅ" required>
                </div>

                <div class="form-group">
                    <label for="author">Author</label>
                    <input type="text" id="author" name="author" placeholder="បញ្ចូលឈ្មោះអ្នកនិពន្ធ" required>
                </div>

                <div class="form-group">
                    <label for="text">Text</label>
                    <input type="text" id="text" name="text" placeholder="ពិពណ៌នាសង្ខេប ឬកំណត់ចំណាំ">
                </div>

                <div class="form-group file-group">
                    <label>PDF</label>
                    <div class="file-drop-area pdf-area">
                        <input type="file" name="file-pdf" accept=".pdf, application/pdf" required>
                        <span class="file-custom-text">ជ្រើសរើសឯកសារ PDF (PDF Only)</span>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-upload">Upload</button> 
                    <a href="dashboard.php" class="btn-cancel">Cancel</a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>