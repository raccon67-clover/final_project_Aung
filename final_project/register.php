<?php
session_start();

$fname = "" ?? '';
$user = "" ?? '';
$pass = "" ?? '';
$add = "" ?? '';


$empty = "";
if(isset($_POST['register'])){
$fname = $_POST['fname'] ?? '';
$user = $_POST['user'] ?? '';
$pass = $_POST['pass'] ?? '';
$add = $_POST['address'] ?? '';

    if(!isset($_POST['gender'])){
        $empty = "<p style='margin: 0; color: crimson;'>Please fill in the gender</p>";
        
    } else if ($user != "Admin"){

        $_SESSION['fullname'] = $_POST['fname'] ?? '';
        $_SESSION['user'] = $_POST['user'] ?? '';
        $_SESSION['pass'] = $_POST['pass'] ?? '';
        $_SESSION['gender'] = $_POST['gender'] ?? '';
        $_SESSION['address'] = $_POST['address'] ?? '';
        echo "<script>alert('Registered Successfully!');</script>";

        $fname = "";
        $user = "";
        $pass = "";
        $add = "";

        header("location: login.php");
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
    <title>Registration</title>
    <link rel="stylesheet" href="/final_project/style/style_for_login.css">
</head>
<body>
    <div class="container">
        <div class="card">
              <h2>Registration</h2>
                <form method="POST">
                    <Label>Full Name:</Label>
                    <input type="text" name="fname" value="<?php echo $fname;?>" required><br>

                    <Label>Username:</Label>
                    <input type="text" name="user" value="<?php echo  $user;?>" required><br>

                    <Label>Password: </Label>
                    <input type="password" name="pass" value="<?php echo $pass;?>" required><br>
                    
                    <div class="arrange">
                        <Label>Gender:</Label>
                        <input type="radio" name="gender" value="Male"><Label>Male </Label>
                        <input type="radio" name="gender" value="Female"><Label>Female </Label><br>
                        <?php echo $empty;?><br>
                    </div>

                    <Label>Address:</Label>
                    <input type="text" name="address" value="<?php echo  $add;?>" required><br>

                    <div class="center">
                        <button name="register">Register</button>
                    </div>
                    
                </form>
                <p>If you already have an account: <a href="login.php">Click Here!</a></p>
        </div>


    </div>
  

</body>
</html>