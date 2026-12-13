
<?php
include "menu.php";
include "dbconn.php";
echo "<table border = 1><tr><th>Fabric</th><th>Lining Fabric</th><th>Interfacing</th><th>Item Bought</th></tr>";
$sql = "select * from materials";
$result = $conn->query($sql);
if($result->num_rows>0) {
    while($row= $result->fetch_assoc()) {
        echo "<tr><td>" . $row["fabric"] . "</td><td>" . $row["lining_fabric"] . "</td><td>"  . $row["interfacing"] . "</td><td>" 
        . $row["Item_Bought"]  

        . "</td></tr>";
    }
}
echo "</table>";
$conn->close();
?>

<link rel="stylesheet" href="project.css">
<style>
table{
   background-color:lightgrey;

   border-style: solid;
   border-color: powderblue; 
   color: darkblue;
   text-align: center;
 }
 a {
   color: darkblue;
 }
</style>
<a href="project.html">Back to Homepage</a>