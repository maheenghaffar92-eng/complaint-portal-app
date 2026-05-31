<?php
include("../includes/connection.php");
include("../includes/auth.php");
require_admin();
include("../includes/header.php");
$id = intval($_GET['id']);
$res = mysqli_query($connection, "SELECT c.*, u.name as user_name FROM complaints c JOIN users u ON c.user_id=u.id WHERE c.id=$id LIMIT 1");
if(!$row = mysqli_fetch_assoc($res)){
    echo '<div class="alert alert-warning">Not found</div>';
    include('../includes/footer.php');
    exit;
}
?>
<h3 class="text-white"><?php echo htmlspecialchars($row['title']); ?></h3>
<p class="text-white"><strong>User:</strong> <?php echo htmlspecialchars($row['user_name']); ?></p>
<p class="text-white"><strong>Category:</strong> <?php echo htmlspecialchars($row['category']); ?></p>
<p class="text-white"><strong>Description:</strong><br><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>
<?php if($row['image']): ?>
  <p class="text-white "><img src="../uploads/<?php echo htmlspecialchars($row['image']); ?>" class="img-fluid" style="max-width:400px;"></p>
<?php endif; ?>
<p class="text-white"><strong>Status:</strong> <?php echo $row['status']; ?></p>
<form method="post" action="update_status.php">
  <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
  <div class="form-row align-items-center">
    <div class="col-auto">
      <select name="status" class="form-control">
        <option <?php if($row['status']=='Pending') echo 'selected'; ?>>Pending</option>
        <option <?php if($row['status']=='In Progress') echo 'selected'; ?>>In Progress</option>
        <option <?php if($row['status']=='Resolved') echo 'selected'; ?>>Resolved</option>
      </select>
    </div>
    <div class="col-auto">
      <button class="btn btn-primary">Update Status</button>
    </div>
  </div>
</form>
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
  color: #0A3D62; 
}

.cu{
  color: #0A3D62;
}

.tdu{
height: 45px !important;  

}
  @media (max-width: 576px) {
 .footer{
 font-size:13px; 
 
 }
 
.jd{

}


  }

</style>

</head>
<body>
  
</body>
</html>
 