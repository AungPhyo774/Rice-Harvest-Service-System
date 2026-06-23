<?php 
require_once "burmaDB.php";
$con=Database::getConnection();
$sql="SELECT * FROM mytable";
$result=$con->query($sql);
while($row=$result->fetch_assoc())
{
    echo "<tr><td>$row[myanmar_text]</td></tr>";
}
?>
