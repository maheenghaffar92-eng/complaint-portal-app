<?php
include("../includes/connection.php");
include("../includes/auth.php");
require_login();

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $complaint_id = intval($_POST['complaint_id']);
    $rating = intval($_POST['rating']);
    $message = mysqli_real_escape_string($connection, $_POST['message']);
    mysqli_query($connection, "INSERT INTO feedback (complaint_id, rating, message) VALUES ('$complaint_id','$rating','$message')");
    header('Location: my_complaints.php');
    exit;
}

include("../includes/header.php");
$complaint_id = intval($_GET['id']);
?>
<div class="row justify-content-center">
  <div class="col-md-8">
    <h3>Feedback for Complaint #<?php echo $complaint_id; ?></h3>
    <form method="post">
      <input type="hidden" name="complaint_id" value="<?php echo $complaint_id; ?>">
      <div class="form-group"><label>Rating (1-5)</label><input type="number" name="rating" min="1" max="5" class="form-control" required></div>
      <div class="form-group"><label>Message</label><textarea name="message" class="form-control"></textarea></div>
      <button class="btn btn-primary">Submit Feedback</button>
    </form>
  </div>
</div>
<?php include("../includes/footer.php"); ?>
