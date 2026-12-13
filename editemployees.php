<link rel="stylesheet" href="project.css">
<style>
label{
   background-color:lightgrey;
   border-style: solid;
   border-color: powderblue; 
   color: darkblue;
   text-align: center;
 }
input{
   background-color:lightgrey;
   border-style: solid;
   border-color: powderblue; 
   color: darkblue
   text-align: center;
 }
</style>
<?php
include "dbconn.php";

$sql = "SELECT * FROM employees where job_title=?";
$job_title = $_REQUEST["job_title"];
$stmt = $conn->prepare($sql);
$stmt->bind_param("s",$job_title);
$stmt->execute();
$result = $stmt->get_result();
if($result->num_rows >0) {
    $row = $result->fetch_assoc();
}
?>
<form action="upemployees.php">
    <label for "full_name">Full Name:</label><br>
    <input type ="text" id = "full_name" name ="full_name" value="<?php echo $row["full_name"]?>"><br>
    <br>
    <label for "job_title">Job Title:</label><br>
    <input type ="text" id = "job_title" name ="job_title" value="<?php echo $row["job_title"]?>"><br>
    <br>
    <label for "email">Email:</label><br>
    <input type ="email" id = "email" name ="email" value="<?php echo $row["email"]?>"><br>
    <br>
    <input type ="hidden" id = "job_title" name ="job_title" value="<?php echo $row["job_title"]?>"><br>
    <input type = "submit" value= "Submit">
</form>
<a href="project.html">Home</a>