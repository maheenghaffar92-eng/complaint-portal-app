<?php
include("../includes/connection.php");
include("../includes/auth.php");
require_admin();

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $id = intval($_POST['id']);
    $status = mysqli_real_escape_string($connection, $_POST['status']);
    mysqli_query($connection, "UPDATE complaints SET status='$status' WHERE id=$id");
}
header('Location: manage_complaints.php');
exit;