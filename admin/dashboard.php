<?php
include("../includes/connection.php");
include("../includes/auth.php");
require_admin();
include("../includes/header.php");

$total = mysqli_fetch_assoc(mysqli_query($connection, "SELECT COUNT(*) as c FROM complaints"))['c'];
$pending = mysqli_fetch_assoc(mysqli_query($connection, "SELECT COUNT(*) as c FROM complaints WHERE status='Pending'"))['c'];
$inprogress = mysqli_fetch_assoc(mysqli_query($connection, "SELECT COUNT(*) as c FROM complaints WHERE status='In Progress'"))['c'];
$resolved = mysqli_fetch_assoc(mysqli_query($connection, "SELECT COUNT(*) as c FROM complaints WHERE status='Resolved'"))['c'];

?>
<div class="row">
  <div class="col-md-12 ">
    <h3 class="text-white h1">Admin Dashboard</h3>
    <p class="text-white  h4">Total complaints: <strong><?php echo $total; ?></strong></p>
    <div class="mb-5 ">
      <span class="btn  badge-warning mt-md-1">Pending: <?php echo $pending; ?></span>
      <span class="btn badge-info mt-md-1">In Progress: <?php echo $inprogress; ?></span>
      <span class="btn cow mt-md-1">Resolved: <?php echo $resolved; ?></span>
    </div>
    <a class="btn btn-primary mt-0" href="manage_complaints.php">Manage Complaints</a>
    <a href="reports.php" class="btn cow mt-0 ">View Reports</a>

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
    .footer {
  margin-top: auto; 
  background-color: whitesmoke; 
  text-align: center;
  padding: 15px 0;
  color:black;
  font-size: 14px;
}

.footer span {
  font-weight: 600;
  color: #0A3D62;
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
  color: #0A3D62; /*  name */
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
