<?php
$server="localhost";
$username="root";
$password="";
$database="collegedata";
$conn=mysqli_connect($server,$username,$password,$database);
if(!$conn){
    die("connection established failed");
}

?>