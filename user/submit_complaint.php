<?php
include("../includes/connection.php");
include("../includes/auth.php");
require_login();

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $user_id = $_SESSION['user_id'];
    $category = mysqli_real_escape_string($connection, $_POST['category']);
    $title = mysqli_real_escape_string($connection, $_POST['title']);
    $description = mysqli_real_escape_string($connection, $_POST['description']);
    $image_name = null;

    if(isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK){
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image_name = time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $target = __DIR__ . '/../uploads/' . $image_name;
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    }

    $insert = "INSERT INTO complaints (user_id, category, title, description, image) VALUES ('$user_id','$category','$title','$description','" . ($image_name ? $image_name : '') . "')";
    mysqli_query($connection, $insert);
    header('Location: my_complaints.php');
    exit;
}

include("../includes/header.php");
?>
<div class="row justify-content-center">
  <div class="col-md-8">
    <h3 class="text-white">Submit Complaint</h3>
    <form method="post" enctype="multipart/form-data">
      <div class="form-group"><label class="text-white">Category</label>
        <select name="category" class="form-control" required>
          <option>Technical Issue</option>
          <option>Classroom Issue</option>
          <option>Maintenance Problem</option>
          <option>Internet Issue</option>
          <option>Library Issue</option>
        
          <option>Other</option>
        </select>
      </div>
      <div class="form-group"><label class="text-white">Title</label><input class="form-control" name="title" required></div>
      <div class="form-group"><label class="text-white">Description</label><textarea class="form-control" name="description" rows="5"></textarea></div>
      <div class="form-group text-white"><label >Image (optional)</label><input type="file" name="image" class="form-control-file"></div>
      <button class="btn cow">Submit</button>
    </form>
  </div>
</div>
<?php include("../includes/footer.php"); ?>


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
  width:auto ;  
 font-size:13px; 

  
}
}


</style>
