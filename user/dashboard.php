<?php
include("../includes/connection.php");
include("../includes/auth.php");
require_login();
include("../includes/header.php");

$user_id = $_SESSION['user_id'];
$name_q = mysqli_query($connection, "SELECT name FROM users WHERE id=$user_id");
$name = mysqli_fetch_assoc($name_q)['name'];

$complaints_count_q = mysqli_query($connection, "SELECT COUNT(*) as cnt FROM complaints WHERE user_id=$user_id");
$complaints_count = mysqli_fetch_assoc($complaints_count_q)['cnt'];
?>
<div class="row">
  <div class="col-md-8">
    <h3 class="text-white h2">Hello, <?php echo htmlspecialchars($name); ?></h3>
    <p class="text-white h5">Total complaints submitted: <strong><?php echo $complaints_count; ?></strong></p>
    <a class="btn cow" href="submit_complaint.php">Submit New Complaint</a>
    <a class="btn btn-info" href="my_complaints.php">My Complaints</a>
  </div>
</div>
<?php include("../includes/footer.php"); ?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <style>
.cl{
background-color:whitesmoke;   
 
}

.cow{
background-color: #00C332;  
color:#FFFF;  
}

.cow:hover{
color:#0A3D62;    
}

.cp{
color:black;    
}

body{
  background-color:#0A3D62;    
}

.cf{
background-color:rgba(0, 0, 0, 0.1);
}

.cf:hover{
box-shadow:0 0 60px #00c331bb ;    
}

.um{
    background-color:#0A3D62;   
}


.cou{
background-color: #00C332;  
color:#0A3D62;   
border-radius:10px ;

}


.cou{
background-color: #00C332;  
color:#0A3D62;   
border-radius:10px ;

}


html, body {
  height: 100%;
  margin: 0;
}

body {
  display: flex;
  flex-direction: column;
}

.footer {
  margin-top: auto; 
  background-color: whitesmoke;   
  text-align: center;
  padding: 15px 0;
  color:black;
  font-size: 14px;

}

.footer span {
  font-weight: 900;
  color: #0A3D62; /* name */
}

.cu{
  color: #0A3D62;
}

.tdu{
height: 45px !important;  

}



@media (max-width: 576px) {
 .footer{
  width:auto ;  
 font-size:13px; 

  
}
}


</style>


</head>
<body>
  
</body>
</html>