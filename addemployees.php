<?php 
include "dbconn.php";

$sql = "insert into employees (full_name,job_title,email) VALUES(?,?,?)";
$fullname = $_REQUEST["full_name"];
$job_title = $_REQUEST["job_title"];
$email = $_REQUEST["email"];
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss",$fullname, $job_title, $email);
if($stmt->execute() ===TRUE) {
    echo "<script>window.location.href = 'employees.php'</script>";
}
else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
$conn->close();
?>
<a href="project.html">Back to Homepage</a>