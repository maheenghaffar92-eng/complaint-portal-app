<?php
include("../includes/connection.php");
include("../includes/auth.php");
require_admin();
include("../includes/header.php");

$by_cat = mysqli_query($connection, "SELECT category, COUNT(*) as c FROM complaints GROUP BY category");
$by_status = mysqli_query($connection, "SELECT status, COUNT(*) as c FROM complaints GROUP BY status");
?>
<h3 class="text-white">Reports</h3>
<div class="row">
  <div class="col-md-6">
    <h5 class="text-white">By Category</h5>
    <ul class="list-group">
      <?php while($r = mysqli_fetch_assoc($by_cat)): ?>
        <li class="list-group-item d-flex justify-content-between align-items-center">
          <?php echo htmlspecialchars($r['category']); ?>
          <span class="badge badge-primary badge-pill"><?php echo $r['c']; ?></span>
        </li>
      <?php endwhile; ?>
    </ul>
  </div>
  <div class="col-md-6">
    <h5 class="text-white">By Status</h5>
    <ul class="list-group">
      <?php while($r = mysqli_fetch_assoc($by_status)): ?>
        <li class="list-group-item d-flex justify-content-between align-items-center">
          <?php echo htmlspecialchars($r['status']); ?>
          <span class="badge badge-secondary badge-pill"><?php echo $r['c']; ?></span>
        </li>
      <?php endwhile; ?>
    </ul>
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
  background-color: whitesmoke;   /* Change if needed */
  text-align: center;
  padding: 15px 0;
  color:black;
  font-size: 14px;
}

.footer span {
  font-weight: 600;
  color: #0A3D62; /* Highlight your name */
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
  background-color: whitesmoke;   /* Change if needed */
  text-align: center;
  padding: 15px 0;
  color:black;
  font-size: 14px;
 
}

.footer span {
  font-weight: 900;
  color: #0A3D62; /* Highlight your name */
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
