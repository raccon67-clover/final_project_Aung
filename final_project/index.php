<?php
session_start();
$myname = ("Jeric Keith M. Aung");

if(isset($_POST['view'])){
    header("location: aboutme.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="/final_project/style/style_for_main.css">
</head>
<body>
    
<div class="head">
    <div class="nav">
        <div class="logo">
            <h1><a href="index.php">Dashboard</a></h1>
        </div>
        <ul class="db">
            <li><h3><a href="feedback.php">Feedback</a></h3></li>
            <li><button style="background: Red; color: white; margin-top: 12px;" 
            onclick="if(confirm('Are you sure you want to logout?')) 
            { window.location='login.php'; } else { }">Logout</button></li>
        </ul>
    </div>
</div>  

<div class="body">
    <div class="card">
        
        <form method="POST">
            <h4>Hello <?php echo $_SESSION['fullname'];?>!</h4>
            <div class="img">
                <img src="/final_project/img/jeric.jpg" alt=":)" style="border-radius: 40px;">
            </div>
            <h4>I am <?php echo ($myname);?> <br>
                If you want to know more about me, <br>click below!</h4>
            <div class="center">
                <button name="view">About Me</button>
            </div>
        </form>

    </div>
</div>




</body>
</html>