<?php
include("../includes/connection.php");
include("../includes/auth.php");
require_login();
include("../includes/header.php");

$id = intval($_GET['id']);
$res = mysqli_query($connection, "SELECT c.*, u.name as user_name FROM complaints c JOIN users u ON c.user_id=u.id WHERE c.id=$id LIMIT 1");
if(!$complaint = mysqli_fetch_assoc($res)){
    echo '<div class="alert alert-warning">Complaint not found.</div>';
    include('../includes/footer.php');
    exit;
}
?>
<h3 class="text-white"><?php echo htmlspecialchars($complaint['title']); ?></h3>
<p class="text-white"><strong class="text-white">Category:</strong> <?php echo htmlspecialchars($complaint['category']); ?></p>
<p class="text-white"><strong>Description:</strong><br><?php echo nl2br(htmlspecialchars($complaint['description'])); ?></p>
<?php if($complaint['image']): ?>
  <p><img src="../uploads/<?php echo htmlspecialchars($complaint['image']); ?>" 
    class="img_fluid" style="max-width:400px;">

</p>
<?php endif; ?>
<p class="text-white"><strong>Status:</strong> <?php echo $complaint['status']; ?></p>
<p class="text-white"><strong class="text-white">Submitted by:</strong> <?php echo htmlspecialchars($complaint['user_name']); ?> on <?php echo $complaint['created_at']; ?></p>

<?php if($complaint['status'] === 'Resolved'): ?>
  <a class="btn btn-success" href="feedback.php?id=<?php echo $complaint['id']; ?>">Give Feedback</a>
<?php endif; ?>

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
 font-size:13px; 
 
 }
 



  }

</style>

</head>
<body>
  
</body>
</html>
 