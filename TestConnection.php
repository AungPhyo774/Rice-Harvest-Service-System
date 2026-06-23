<?php 
require_once "testDb.php";
$con=Database::getConnection();
$check=Database::isChecked();
if($check)
{
    echo "the server get database Connection";
}
else{
    echo "no connection";
}
?>