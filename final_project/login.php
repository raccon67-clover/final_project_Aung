<?php
session_start();

if(isset($_POST['login'])){

    if(isset($_SESSION['user']) && isset($_SESSION['pass']) && $_SESSION['user'] === $_POST['user'] && $_SESSION['pass'] === $_POST['pass'] ){
        header("location: index.php");
        exit();

    } else if( "Admin" === $_POST['user'] && "Admin123" === $_POST['pass']) {
        //An Admin Area for CRUD, allowing the portfolio owner to update and manage the sites content.

        header("location: admin.php");
        exit();

    } else {
        echo "<script>alert('Invalid');</script>";
    }

}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="/final_project/style/style_for_login.css">
</head>
<body>
   <div class="container"> 
        <div class="card">
            <h2>Login</h2>
            <form method="POST">

                <Label>Username:</Label>
                <input type="text" name="user" required><br>

                <Label>Password: </Label>
                <input type="password" name="pass" required><br>
            
                <div class="center">
                    <button name="login">Login</button>
                </div>
                
            </form>
            <p>If you don't have an account: <a href="register.php">Click Here!</a></p>
        </div>

   </div> 
   

</body>
</html>