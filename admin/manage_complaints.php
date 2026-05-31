<?php
include("../includes/connection.php");
include("../includes/auth.php");
require_admin();
include("../includes/header.php");

$res = mysqli_query($connection, "SELECT c.*, u.name FROM complaints c 
JOIN users u ON c.user_id=u.id 
ORDER BY c.created_at DESC");
?>

<!-- Page Heading -->
<h3 class="text-white">Manage Complaints</h3>

<!-- Responsive Table -->
<div class="table-responsive">
<table class="table table-bordered bg-white table-striped table-hover align-middle ">
<thead class="table-dark text-center">
<tr>
  <th>#</th>
  <th>Title</th>
  <th>User</th>
  <th>Category</th>
  <th>Status</th>
  <th>Assigned To</th>
  <th>Created</th>
  <th>Actions</th>
</tr>
</thead>

<tbody>
<?php while($r = mysqli_fetch_assoc($res)): ?>
<tr>
  <td><?php echo $r['id']; ?></td>
  <td><?php echo htmlspecialchars($r['title']); ?></td>
  <td><?php echo htmlspecialchars($r['name']); ?></td>
  <td><?php echo htmlspecialchars($r['category']); ?></td>
  <td><?php echo $r['status']; ?></td>
  <td><?php echo $r['assigned_to'] ? $r['assigned_to'] : '-'; ?></td>
  <td><?php echo $r['created_at']; ?></td>

  <td class="text-center">
    <div class="d-flex flex-wrap gap-1 justify-content-center">

      <a class="btn btn-sm btn-info" href="view.php?id=<?php echo $r['id']; ?>">View</a>

      <a class="btn btn-sm btn-secondary" href="assign_staff.php?id=<?php echo $r['id']; ?>">Assign</a>

      <form method="post" action="update_status.php" class="d-flex flex-wrap gap-1">
        <input type="hidden" name="id" value="<?php echo $r['id']; ?>">

        <select name="status" class="form-control form-control-sm" style="width:120px;">
          <option <?php if($r['status']=='Pending') echo 'selected'; ?>>Pending</option>
          <option <?php if($r['status']=='In Progress') echo 'selected'; ?>>In Progress</option>
          <option <?php if($r['status']=='Resolved') echo 'selected'; ?>>Resolved</option>
        </select>

        <button class="btn btn-sm btn-primary">Update</button>
      </form>

    </div>
  </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>

<!-- Styles (only CSS, no HTML structure) -->
<style>
.footer {
  
  background-color: whitesmoke;
  text-align: center;
  padding: 15px 0;
  color:black;
  font-size: 14px;
  margin-top:225px;
}

.footer span {
  font-weight: 900;
  color: #0A3D62;
}

.cu { color: #0A3D62; }
.tdu { height: 45px !important; }

@media (max-width: 576px) {
  .table td, .table th {
    font-size: 13px;
    padding: 6px;
  }
  .d-flex.flex-wrap.gap-1 {
    flex-direction: column;
    align-items: center;
  }
  select.form-control-sm, .btn-sm {
    width: 100% !important;
  }
  .footer{
   font-size:13px; 
  }
}
</style>

<?php include("../includes/footer.php"); ?>
