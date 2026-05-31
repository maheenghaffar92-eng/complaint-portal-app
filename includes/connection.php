<?php
$connection = mysqli_connect("localhost", "root", "", "complaint_portal");
if(!$connection){
    die("Database Connection Failed: " . mysqli_connect_error());
}