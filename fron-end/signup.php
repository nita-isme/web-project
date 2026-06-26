<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>
    <link rel="stylesheet" href="signup.css">
</head>
<body>
    <?php
    $subjectid=isset($_GET['subject_id']) ? $_GET['subject_id'] : '';
    ?> 
    <div class="signup-container">
        <div class="signup-form-section">
            <div class="form-box">
                <h2>Select a trial to get started</h2>
                <div class="trial-option active">
                    <input type="radio" name="trial" checked>
                    <label><strong>Individual</strong> Single user access for 10 days FREE</label>
                </div>
                <form action="createuser.php" method="post">
                    
                    <div class="input-group">
                        <label>First name</label>
                        <input type="text" name="firstname" required>
                    </div>
                    <div class="input-group">
                        <label>Last name</label>
                        <input type="text" name="lastname" required>
                    </div>
                    <div class="input-group">
                        <label>Email address</label>
                        <input type="email" name="email" required>
                    </div>
                    <div class="input-group">
                        <label>Create a password</label>
                        <input type="password" name="password" required>
                    </div>
                    <button type="submit" class="start-btn">Start free trial</button>
                    <input type="hidden" name="subjectid" value=<?= $subjectid ?>>
                </form>
            </div>
        </div>

        <div class="signup-image-section">
            <div class="promo-content">
                <img src="img/99213cf3-e124-49a9-ae94-05315cd9f905.jpg" alt="Birds Illustration" class="promo-img">
                <h1>Watch your career soar</h1>
                <p>Join the millions who trust Library Digital to stay sharp, relevant, and ready for what's next.</p>
            </div>
        </div>
    </div>
</body>
</html>