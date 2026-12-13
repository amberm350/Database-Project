
<?php
include "menu.php";
include "dbconn.php";

echo "<table border = 1><tr><th>Total Amount</th><th>Purchase Date</th><th>Item Bought</th><th>Customer Email</th><th>Order Number</th><th>Order Status</th></tr>";
$sql = "select * from Orders";
$result = $conn->query($sql);
if($result->num_rows>0) {
    while($row= $result->fetch_assoc()) {
        echo "<tr><td>" . $row["Total_Amount"] . "</td><td>" . $row["Purchase_Date"] . "</td><td>"  . $row["Item_Bought"] . "</td><td>" 
        . $row["customer_email"]  . "</td><td>" 
        . $row["order_number"]  . "</td><td>" 
        . $row["orderstatus"]  
        . "</td><td> <a href = 'delorders.php?customer_email=" . $row["customer_email"] . "'>Delete</a>"
        . "</td><td> <a href = 'editorders.php?customer_email=" . $row["customer_email"] . "'>Edit</a>"
        . "</td><td> <a href = 'processorder.php?order_number=" . $row["order_number"] . "'>Process this order</a>"
        
        . "</td></tr>";
    }
}
echo "</table>";
$conn->close();
?>
<a href="addorders.html">Add New</a>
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
   color:darkblue;
 }
</style>
<a href="project.html">Back to Homepage</a>