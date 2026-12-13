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
   color: darkblue;
   text-align: center;
 }
</style>
<?php
include "dbconn.php";

$sql = "SELECT * FROM customers where customer_email=?";
$email = $_REQUEST["customer_email"];
$stmt = $conn->prepare($sql);
$stmt->bind_param("s",$email);
$stmt->execute();
$result = $stmt->get_result();
if($result->num_rows >0) {
    $row = $result->fetch_assoc();
}
?>
<form action="upcustomers.php">
    <label for "FirstName">First Name:</label><br>
    <input type ="text" id = "FirstName" name ="FirstName" value="<?php echo $row["FirstName"]?>"><br>
    <br>
    <label for "Lastname">Last Name:</label><br>
    <input type ="text" id = "Lastname" name ="Lastname" value="<?php echo $row["Lastname"]?>"><br>
    <br>
    <label for "customer_email">Email:</label><br>
    <input type ="email" id = "customer_email" name ="customer_email" value="<?php echo $row["customer_email"]?>"><br>
    <br>
    <label for "MailingAddress">Mailing Address:</label><br>
    <input type ="text" id = "MailingAddress" name ="MailingAddress" value="<?php echo $row["MailingAddress"]?>"><br>
    
    <input type ="hidden" id = "customer_email" name ="customer_email" value="<?php echo $row["customer_email"]?>"><br>
    <input type = "submit" value= "Submit">
</form>
<a href="project.html">Home</a>
