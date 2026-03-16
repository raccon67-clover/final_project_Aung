<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "AungInfo_db";

$conn = new mysqli($servername, $username, $password);
if($conn->connect_error){
    die("location error: ".$conn->connect_error);
}

$conn->query("CREATE DATABASE IF NOT EXISTS $dbname");
$conn->select_db($dbname);

$conn->query("CREATE TABLE IF NOT EXISTS com_tbl (
        Com_ID INT AUTO_INCREMENT PRIMARY KEY,
        Com_Name Varchar(100) NOT NULL,
        Com_Msg Varchar(100) NOT NULL  
        )");

session_start();
$text = "";
if(isset($_POST['submit'])){
    $Name = $conn->real_escape_string($_SESSION['user']);
    $Msg = $conn->real_escape_string($_POST['msg']);

   
    $conn->query("INSERT INTO com_tbl (Com_Name, Com_Msg)
     VALUES ('$Name' ,'$Msg' )");

    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}   


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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
            { window.location='login.php'; } ">Logout</button></li>
        </ul>
    </div>
</div>  

<div class="body">

    <div class="cardfeed">
            
        <form method="POST">
            <h2 style="text-align: center;"><?php echo $_SESSION['user'];?></h2>
            <Label>Message: </Label><br>
            <textarea name="msg" required placeholder="Comment.." ></textarea>

            <div class="center">
              <button name="submit">
                Send
              </button>  
            </div>
        </form>
    </div>

</div>

<div class="body">

    <div class="cardbox">
        <h4 style="text-align: center; color: white;">Feedbacks</h4>
        <div class="comment">
            <Table >
            
                    <?php
                        $result = $conn->query("SELECT * FROM com_tbl");

                        while($row = $result->fetch_assoc()){
                            echo "<tr>";
                            echo "<td type='user'>".$row['Com_Name'].": </td>";
                            echo "<td  type='comment'>".$row['Com_Msg']."</td>";
                            echo "</tr>";
                        }

                    ?>
            </Table>


        </div>
       
    </div>
</div>




</body>
</html>
<?php $conn->close();?>