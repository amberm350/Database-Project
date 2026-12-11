<?php 
include "dbconn.php";

$sql = "call addcustomer (?,?,?,?, @status)";
$fname = $_REQUEST["FirstName"];
$lname = $_REQUEST["Lastname"];
$customeremail = $_REQUEST["customer_email"];
$mailingaddress = $_REQUEST["MailingAddress"];
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss",$fname, $lname, $customeremail, $mailingaddress);
if($stmt->execute() ===TRUE) {
    $sql= "select @status as status";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    if($row['status']=="OK")
        echo "Customer has been added successfully";
    else 
        echo $row['status'];
    
}
else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
$conn->close();
?>
<br>
<a href="project.html">Back to Homepage</a>