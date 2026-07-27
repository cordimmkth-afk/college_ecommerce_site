<?php
$servername = "localhost";
$username ="root";
$passsword =""; 
$database = "pynshai_little_Store";

$conn = mysqli_connect($servername, $username, $passsword, $database);

if(!$conn)
{
    die("Connection Failed: ".mysqli_connect_error());
}
echo "";
?>