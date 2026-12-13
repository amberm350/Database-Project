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

$sql = "SELECT * FROM products where Item_Bought=?";
$Item_Bought = $_REQUEST["Item_Bought"];
$stmt = $conn->prepare($sql);
$stmt->bind_param("s",$Item_Bought);
$stmt->execute();
$result = $stmt->get_result();
if($result->num_rows >0) {
    $row = $result->fetch_assoc();
}
?>
<form action="upproducts.php">
    <label for "size">Size:</label><br>
    <input type ="text" id = "size" name ="size" value="<?php echo $row["size"]?>"><br>
    <br>
    <label for "price">Price:</label><br>
    <input type ="text" id = "price" name ="price" value="<?php echo $row["price"]?>"><br>
    <br>
    <label for "discount">Discount:</label><br>
    <input type ="text" id = "discount" name ="discount" value="<?php echo $row["discount"]?>"><br>
    <br>
    <label for "Item_Bought">Item Bought:</label><br>
    <input type ="text" id = "Item_Bought" name ="Item_Bought" value="<?php echo $row["Item_Bought"]?>"><br>
    <br>
    <input type ="hidden" id = "Item_Bought" name ="Item_Bought" value="<?php echo $row["Item_Bought"]?>"><br>
    <input type = "submit" value= "Submit">
</form>
<a href="project.html">Home</a>