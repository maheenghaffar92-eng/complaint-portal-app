<?php
include("../includes/connection.php");
session_start();
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $email = mysqli_real_escape_string($connection, $_POST['email']);
    $password = $_POST['password'];
    $sql = "SELECT * FROM users WHERE email='$email' AND role='admin' LIMIT 1";
    $res = mysqli_query($connection, $sql);
    if($user = mysqli_fetch_assoc($res)){
        if(password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            header('Location: /admin/dashboard.php');
            exit;
        }
    }
    $error = 'Invalid admin credentials.';
}
include("../includes/header.php"); ?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <h3>Admin Login</h3>
    <?php if(isset($error)): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
    <form method="post">
      <div class="form-group"><label>Email</label><input class="form-control" name="email" type="email" required></div>
      <div class="form-group"><label>Password</label><input class="form-control" name="password" type="password" required></div>
      <button class="btn btn-primary">Login</button>
    </form>
  </div>
</div>
<?php include("../includes/footer.php"); ?>
