<?php 
$con=msqli_connect("localhost:8012","root","");
if($con)
{
    echo "It is successful";
}
else{
    echo "not successful";
}
$db="CREATE DATABASE machine";
$db1=mysqli_query($con,$db);
if($db1)
{
    echo "database is created";
}
else{
    echo "NO database";
}
mysqli_select_db($con,"Machine");
$q1="CREATE TABLE student(RollNo varchar(100),year varchar(50),Address varchar(100),primary key(RollNO))";
$stat=mysqli_query($con,$q1);
if($stat)
{
    echo "table is created";
}
else {
    echo "no table";
}
$q2="INSERT INTO student(RollNo,year,Address) VALUES ('1','Third','Monywa') ";
$q3="INSERT INTO student(RollNo,year,Address) VALUES ('2','Third','Yangon') ";
$q4="INSERT INTO student(RollNo,year,Address) VALUES ('3','Third','Mandalay') ";
$q5=mysqli_query($con,$q2);
$q6=mysqli_query($con,$q3);
$q7=mysqli_query($con,$q4);

$q8="SELECT * FROM student";
$result=mysqli_query($con,$q8);
$num=mysqli_num_rows($result);
echo "<table border='1' width='50%'><table border='1' width='50%'><tr><th>RollNo</th><th>Year</th><th>Address</th></tr>;"
for($i=0;$i<$num;$i++)
{
    $row=mysqli_fetch_array($result);
    $rno=$row['RollNo'];
    $address=$row['Address'];
    $year=$row['year'];
    echo "<tr><td>$rno</td><td>$year</td><td>$address</td></tr></table>;"
}
?>

