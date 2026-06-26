<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="login.css">
    <link href='https://cdn.boxicons.com/fonts/basic/boxicons.min.css' rel='stylesheet'>
</head>
<body>
    <?php 
    session_start();
     ?>
    <div class="wrapper">
        <form action="certificate-admin.php" method="post">
            <h1>Login</h1>
             <?php if(isset($_SESSION['login'])&&($_SESSION['login'] == "Fail" )): ?>
               
                <p style="color: red;">Login error</p>
            <?php endif ;?>
            <div class="input-box">
                <input type="text" name="username" placeholder="username" required>
                <i class='bxr  bx-user-circle' style='color:#000000' ></i> 

            </div>
            <div class="input-box">
                <input type="password" name="password" placeholder="password" required>
                <i class='bxr  bx-lock'  style='color:#000000'></i> 
            </div>
            <div class="remember-forgot">
                <lable>
                   <input type="checkbox">Remember me</lable>
                   <a href="#">forgot password?</a>
            </div>
            <button type="submit" class="btn">login</button>
            <div class="register-link">
                <p>Don't have an account ?
                    <a href="#">Register</a>
                </p>
            </div>
        </form>
        
    </div>
</body>
</html>