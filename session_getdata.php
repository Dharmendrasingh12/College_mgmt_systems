<?php
session_start();
if(isset($_SESSION['user'])){

echo "welcome your name ".$_SESSION['user'];
echo"<br> your password is".$_SESSION['password'];
}
else{
    echo "please login to continue";
}
?>