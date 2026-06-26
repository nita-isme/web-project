<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cloud Computer</title>
  <link rel="stylesheet" href="cloud-computing.css">
  <link rel="stylesheet" href="cloud-computing.css?v=1.1">
</head>

<body>

  <?php
  session_start();
  require_once __DIR__ . '/../back-end/show_books_list.php';

 $subject_id = isset($_GET['subject_id']) ? intval($_GET['subject_id']) : 0;
  //for search books
  $search_condition = isset($_GET['search_condition'])? $_GET['search_condition'] : '';
  $search_input = isset($_GET['search_input'])? $_GET['search_input'] :'';

  //ទាញទិន្នន័យពីសៀវភៅ
  $books = ShowBookList::GetBooks($subject_id , $search_condition , $search_input) ?: [];
  ?>
  <?php
   include 'header.php';
  ?>
  <header class="top-nav">
    <?php if ($subject_id == 1) : ?>
      <div class="logo">ជំនាញ៖ Cloud Computer</div>
    <?php elseif ($subject_id == 2): ?>
      <div class="logo">ជំនាញ៖ Data Engineering </div>
    <?php elseif ($subject_id == 3): ?>
      <div class="logo">ជំនាញ៖ Data Science </div>
    <?php else : ?>
      <div class="logo">ជំនាញ៖ Programming</div>
    <?php endif; ?>

    <form action="booklist.php" method="get">
      <div class="search-container">
        <div class="search-box">
          <select class="search-category" name="search_condition">
            <option value="all">All</option>
            <option value="title">Title</option>
            <option value="author">Author</option>
          </select>

          <input type="text" name="search_input" placeholder="ស្វែងរកចំណងជើង ឬឈ្មោះអ្នកនិពន្ធ...">
          <input type="hidden" name="subject_id" value="<?= $subject_id ?>" />
          <button class="search-btn" type="submit">

            <i class="fa fa-search"></i>
          </button>
        </div>
      </div>
    </form>
  </header>
  <div class="container">

    <?php foreach ($books as $book): ?>
      <div class="card">
        <div class="img-area">
          <img src="../<?= $book['books_pic'] ?> " alt="">
        </div>
        <div class="info">
          <h3 class="title"><?= $book['title'] ?></h3>
          <p class="author">អ្នកនិពន្ធ៖ <span><?= $book['author'] ?></span></p>
        </div>
        <?php if (!isset($_SESSION['user_id'])) : ?>
          <!-- URL is signup -->
          <a href="<?= "signup.php?subject_id={$subject_id}" ?>">Download PDF</a>
        <?php else : ?>

          <a href="/ASS<?= $book['pdfname'] ?>" download>Download PDF</a>
        <?php endif; ?>
      </div>

    <?php endforeach; ?>
  </div>
</body>

</html>