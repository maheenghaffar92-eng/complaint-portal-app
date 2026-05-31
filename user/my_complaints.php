<?php
include("../includes/connection.php");
include("../includes/auth.php");
require_login();
include("../includes/header.php");

$user_id = $_SESSION['user_id'];
$res = mysqli_query($connection, "SELECT * FROM complaints WHERE user_id=$user_id ORDER BY created_at DESC");
?>
<h3 class="text-white">My Complaints</h3>
<div class="table-responsive">
<table class="table table-striped  bg-white">
  <thead><tr><th>#</th><th>Title</th><th>Category</th><th>Status</th><th>Created</th><th>Actions</th></tr></thead>
  <tbody>
  <?php while($row = mysqli_fetch_assoc($res)): ?>
    <tr >
      <td><?php echo $row['id']; ?></td>
      <td><?php echo htmlspecialchars($row['title']); ?></td>
      <td><?php echo htmlspecialchars($row['category']); ?></td>
      <td><?php echo $row['status']; ?></td>
      <td><?php echo $row['created_at']; ?></td>
      <td><a class="btn btn-sm btn-info" href="view_complaint.php?id=<?php echo $row['id']; ?>">View</a></td>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table>
  </div>
<?php include("../includes/footer.php"); ?>
<style>
  .footer{
   height:45px; 
 
  }

  .footer span{
    font-weight:900;
  }

  @media (max-width: 576px) {
 .footer{
 font-size:13px; 
 /* margin-top:33px !important; */
 }
 



  }

  </style>