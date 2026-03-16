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

$conn->query("CREATE TABLE IF NOT EXISTS Hobby_tbl(
                Hobby_ID INT AUTO_INCREMENT PRIMARY KEY,
                Hobby_Name VARCHAR(100) NOT NULL
        )");

$conn->query("CREATE TABLE IF NOT EXISTS Skill_tbl(
                Skill_ID INT AUTO_INCREMENT PRIMARY KEY,
                Skill_Name VARCHAR(100) NOT NULL
        )");

$conn->query("CREATE TABLE IF NOT EXISTS Program_tbl(
                Program_ID INT AUTO_INCREMENT PRIMARY KEY,
                Program_Name VARCHAR(100) NOT NULL
        )");


session_start();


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
            { window.location='login.php'; } ">Logout</button></li>
        </ul>
    </div>
</div>  

<div class="body_aboutme">

         <div class="row">
                
            <div class="card_">
                 <h2 style="text-align: center; color: white;">About me</h2>
                <div class="img2">
                    <img src="/final_project/img/jeric.jpg" alt=":)" style="border-radius: 40px;">
                    
                </div>
                 
            </div>
        
        </div>

        <div class="row">
                
            <div class="card_me">
                <h2 style="text-align: center;">About me</h2>

                <div class="para">
                     <p style="margin-bottom: 20px;">
                        Hello everyone, I am Jeric Keith M. Aung and I am 20 years old. I was born on 
                        January 29, 2006 in Didtaras Lambayong Sultan Kudarat. </p>
                    <p>
                        As an IT student, I have foundational knowledge in programming, and computer systems. 
                        My interest is pointed towards learning more about programming and then developing websites, 
                        but I would also like to learn about businesses or creating a company.
                    </p>

                </div>
               
            </div>
        
        </div>

        <div class="row">
            <div class="card_set">

                <h3 style="text-align: center;">My Hobbies</h3>   
                <div>
                    <ul>
                        <?php
                        $result = $conn->query("SELECT * FROM Hobby_tbl");
                        while($row = $result->fetch_assoc()){
                            echo "<li>".$row['Hobby_Name']."</li>";
                        }
                        ?>
                    </ul>

                </div>
                

            </div>

            <div class="card_set">
                <h3 style="text-align: center;">My Skills</h3>   
                <div>
                    <ul>
                        <?php
                        $result = $conn->query("SELECT * FROM Skill_tbl");
                        while($row = $result->fetch_assoc()){
                            echo "<li>".$row['Skill_Name']."</li>";
                        }
                        ?>
                     </ul>
                
                </div>
                    
            </div>
        
            <div class="card_set1">
                <h3 style="text-align: center;">Programming Language</h3>   
                <div>
                    <ul>
                        <?php
                        $result = $conn->query("SELECT * FROM Program_tbl");
                        while($row = $result->fetch_assoc()){
                            echo "<li>".$row['Program_Name']."</li>";
                        }
                        ?>
                     </ul>
                
                </div>
                    
                </div>

        </div>

        <div class="row">
                
            <div class="card_">
                <h2 style="text-align: center;">Favourite Quote</h2>

                    <p style="margin-bottom: 20px;">
                        "Kapag May Itinanim, May Aanihin". </p>
                    <h5>- Jhon Welmer Lascuna</h5>
               
            </div>
        
        </div>

    

</div>




</body>
</html>