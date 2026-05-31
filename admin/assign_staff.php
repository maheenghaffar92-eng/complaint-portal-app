<?php
include("../includes/connection.php");
include("../includes/auth.php");
require_admin();

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $id = intval($_POST['id']);
    $staff_id = intval($_POST['staff_id']);
    mysqli_query($connection, "UPDATE complaints SET assigned_to=$staff_id WHERE id=$id");
    header('Location: manage_complaints.php');
    exit;
}
include("../includes/header.php");
$id = intval($_GET['id']);
$staffs = mysqli_query($connection, "SELECT id, name FROM users WHERE role='staff'"); 
?>
<h3 class="text-white">Assign Staff</h3>
<form method="post">
  <input type="hidden" name="id" value="<?php echo $id; ?>">
  <div class="form-group">
    <label class="text-white">Select Staff</label>
    <select name="staff_id" class="form-control">
      <?php while($s = mysqli_fetch_assoc($staffs)): ?>
        <option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['name']); ?></option>
      <?php endwhile; ?>
    </select>
  </div>
  <button class="btn cow">Assign</button>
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





    </style>
</head>
<body>
  
</body>
</html>