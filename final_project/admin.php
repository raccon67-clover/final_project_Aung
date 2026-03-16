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

$conn->query("CREATE TABLE IF NOT EXISTS Hobby_tbl (
        Hobby_ID INT AUTO_INCREMENT PRIMARY KEY,
        Hobby_Name VARCHAR(100) NOT NULL  
)");
$conn->query("CREATE TABLE IF NOT EXISTS Skill_tbl (
        Skill_ID INT AUTO_INCREMENT PRIMARY KEY,
        Skill_Name VARCHAR(100) NOT NULL  
)");
$conn->query("CREATE TABLE IF NOT EXISTS Program_tbl(
                Program_ID INT AUTO_INCREMENT PRIMARY KEY,
                Program_Name VARCHAR(100) NOT NULL
        )");

session_start();

if(isset($_POST['hobbybtn'])){
$hobby_id = $_POST['hobby_id'] ?? '';
$hobby = $_POST['hobby'];

    if($hobby_id == ""){
        $conn->query("INSERT INTO Hobby_tbl (Hobby_Name)
            VALUES ('$hobby')
        ");

    } else {
        $conn->query("UPDATE Hobby_tbl SET Hobby_Name='$hobby' WHERE Hobby_ID='$hobby_id'");

    }
} 

if(isset($_POST['skillbtn'])){
$skill_id = $_POST['skill_id'] ?? '';
$skill = $_POST['skill'];

    if($skill_id == ""){
        $conn->query("INSERT INTO Skill_tbl (Skill_Name)
            VALUES ('$skill')
        ");

    } else {
        $conn->query("UPDATE Skill_tbl SET Skill_Name='$skill' WHERE Skill_ID='$skill_id'");

    }
}

if(isset($_POST['progbtn'])){
$prog_id = $_POST['prog_id'] ?? '';
$prog = $_POST['prog'];

    if($prog_id == ""){
        $conn->query("INSERT INTO Program_tbl (Program_Name)
            VALUES ('$prog')
        ");

    } else {
        $conn->query("UPDATE Program_tbl SET Program_Name='$prog' WHERE Program_ID='$prog_id'");

    }
}


$edit_ID1 = "";
$edit_ID2 = "";
$edit_ID3 = "";
$edit_name = "";
$edit_name2 = "";
$edit_name3 = "";

if(isset($_POST['edit'])){
$edit_ID1 = (int) $_POST['edit_id1'];
$result = $conn->query("SELECT * FROM Hobby_tbl WHERE Hobby_ID = $edit_ID1");
$row = $result->fetch_assoc();
$edit_name = $row['Hobby_Name'];

}

if(isset($_POST['edit2'])){
$edit_ID2 = (int) $_POST['edit_id2'];
$result = $conn->query("SELECT * FROM skill_tbl WHERE skill_ID = $edit_ID2");
$row = $result->fetch_assoc();
$edit_name2 = $row['Skill_Name'];

} 

if(isset($_POST['edit3'])){
$edit_ID3 = (int) $_POST['edit_id3'];
$result = $conn->query("SELECT * FROM Program_tbl WHERE Program_ID = $edit_ID3");
$row = $result->fetch_assoc();
$edit_name3 = $row['Program_Name'];

}



if(isset($_POST['delete'])){
    $delete = (int) $_POST['delete_id'];
    $conn->query("DELETE FROM Hobby_tbl WHERE Hobby_ID=$delete");
} else if(isset($_POST['delete2'])){
    $delete = (int) $_POST['delete_id'];
    $conn->query("DELETE FROM Skill_tbl WHERE Skill_ID=$delete");
} else if(isset($_POST['delete3'])){
    $delete = (int) $_POST['delete_id'];
    $conn->query("DELETE FROM Program_tbl WHERE Program_ID=$delete");
}




?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <link rel="stylesheet" href="/final_project/style/style_for_admin.css">
</head>
<body>

    <div class="head">
        <div class="nav">
            <div class="logo">
                <h1>Admin Control Area</h1>
            </div>
            <ul class="db">
            <li><h3></h3></li>
            <li><button style="background: Red; color: white; margin-top: 12px;" 
            onclick="if(confirm('Are you sure you want to logout?')) 
            { window.location='login.php'; } else { }">Logout</button></li>
        </ul>
        </div>
    </div>  

    <div class="body">
        <div class="card2">
            <h2 style="text-align: center;">Profile</h2>
            <div class="img">
                <img src="/final_project/img/jeric.jpg" alt=":)" style="border-radius: 40px;">
            </div>
               
        </div>
    </div>
    <div class="body">
        <div class="card">
                <h2 style="text-align: center;">About me</h2>

                <div class="para">
                     <p style="margin-bottom: 20px;">
                        Hello everyone, I am Jeric Keith M. Aung and I am 18 years old. I was born on 
                        January 29, 2006 in Didtaras Lambayong Sultan Kudarat. </p>
                    <p>
                        As an IT student, I have foundational knowledge in programming, and computer systems. 
                        My interest is pointed towards learning more about programming and then developing websites, 
                        but I would also like to learn about businesses or creating a company.
                    </p>

                </div>
               
        </div>
    </div>
    <div class="body">

        <div class="card_admin">
            <form method="POST">
                <H2>Hobby</H2>
                <input type="hidden" name="hobby_id" value="<?php echo $edit_ID1;?>">
             
                <input type="text" name="hobby" value="<?php echo $edit_name;?>" required><br>

                <button name="hobbybtn">
                    <?php echo $edit_ID1 ? " Update " : " Save " ;?>
                </button>
            </form>

            <div class="table">
            <table>
                <tr>
                    <th>Hobby</th>
                    <th>Action</th>
                </tr>
                <?php
                $result = $conn->query("SELECT * FROM Hobby_tbl");

                while($row = $result->fetch_assoc()){
                    echo "<tr>";
                    echo "<td>".$row['Hobby_Name']."</td>";
                    echo "<td>
                    <div class='inline'>
                    <form method='POST'>
                        <input type='hidden' name='edit_id1' value='".$row['Hobby_ID']."'>
                        <button style='background:gray; color:white; width: 50px; height: 30px; font-size: small;' name='edit'>Edit</button>
                    </form>

                    <form method='POST'>
                        <input type='hidden' name='delete_id' value='".$row['Hobby_ID']."'>
                        <button style='background:red; color:white; width: 50px; height: 30px; font-size: small;' name='delete'>Delete</button>
                    </form>
                    </div>
                    </td>";

                    echo "</tr>";
                }
                ?>
            </table>
            </div>
        </div>

        <div class="card_admin">
            <form method="POST">
                <H2>Skill</H2>
                <input type="hidden" name="skill_id" value="<?php echo $edit_ID2;?>">
                
                <input type="text" name="skill" value="<?php echo $edit_name2;?>" required><br>

                <button name="skillbtn">
                    <?php echo $edit_ID2 ? " Update " : " Save " ;?>
                </button>
            </form>

            <div class="table">
            <table>
                <tr>
                    <th>Skill</th>
                    <th>Action</th>
                </tr>
                <?php
                $result = $conn->query("SELECT * FROM Skill_tbl");

                while($row = $result->fetch_assoc()){
                    echo "<tr>";
                    echo "<td>".$row['Skill_Name']."</td>";
                    echo "<td>
                    <div class='inline'>
                    <form method='POST'>
                        <input type='hidden' name='edit_id2' value='".$row['Skill_ID']."'>
                        <button style='background:gray; color:white; width: 50px; height: 30px; font-size: small;' name='edit2'>Edit</button>
                    </form>

                    <form method='POST'>
                        <input type='hidden' name='delete_id' value='".$row['Skill_ID']."'>
                        <button style='background:red; color:white; width: 50px; height: 30px; font-size: small;' name='delete2'>Delete</button>
                    </form>
                    </div>
                    </td>";

                    echo "</tr>";
                }
                ?>
            </table>
            </div>

        </div>

        
        <div class="card_admin">
            <form method="POST">
                <H2>Programming Language</H2>
                <input type="hidden" name="prog_id" value="<?php echo $edit_ID3;?>">
              
                <input type="text" name="prog" value="<?php echo $edit_name3;?>" required><br>

                <button name="progbtn">
                    <?php echo $edit_ID3 ? " Update " : " Save " ;?>
                </button>
            </form>

            <div class="table">
            <table>
                <tr>
                    <th>Programming Language</th>
                    <th>Action</th>
                </tr>
                <?php
                $result = $conn->query("SELECT * FROM Program_tbl");

                while($row = $result->fetch_assoc()){
                    echo "<tr>";
                    echo "<td>".$row['Program_Name']."</td>";
                    echo "<td>
                    <div class='inline'>
                    <form method='POST'>
                        <input type='hidden' name='edit_id3' value='".$row['Program_ID']."'>
                        <button style='background:gray; color:white; width: 50px; height: 30px; font-size: small;' name='edit3'>Edit</button>
                    </form>

                    <form method='POST'>
                        <input type='hidden' name='delete_id' value='".$row['Program_ID']."'>
                        <button style='background:red; color:white; width: 50px; height: 30px; font-size: small;' name='delete3'>Delete</button>
                    </form>
                    </div>
                    </td>";

                    echo "</tr>";
                }
                ?>
            </table>
            </div>
            </div>

         </div>





    </div>
    </div>

    <div class="body">
        
                
        <div class="card_">
            <h2 style="text-align: center;">Favourite Quote</h2>

                 <p style="margin-bottom: 20px;">
                    "Kapag May Itinanim, May Aanihin". </p>
                <h5>- Jhon Welmer Lascuna</h5>
               
        </div>
        

    </div>


</body>
</html>
<?php $conn->close();?>