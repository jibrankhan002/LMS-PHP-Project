<?php
if (!isset($_SESSION)) {
    session_start();
}

include('./adminInclude/header.php');
include('../dbConnection.php');


if (!isset($_SESSION['is_admin_login'])) {
    echo "<script> location.href='../index.php'; </script>";
    exit;
}

$adminEmail = $_SESSION['adminLogEmail'];


if (isset($_REQUEST['adminPassUpdatebtn'])) {
    if ($_REQUEST['adminPass'] == "") {
        $passmsg = '<div class="alert alert-warning col-sm-6 ml-5 mt-2" role="alert">Please fill the password field.</div>';
    } else {
        $adminPass = $_REQUEST['adminPass'];
        $sql = "UPDATE admin SET admin_pass = '$adminPass' WHERE admin_email = '$adminEmail'";
        if ($conn->query($sql) === TRUE) {
            $passmsg = '<div class="alert alert-success col-sm-6 ml-5 mt-2" role="alert">Password updated successfully.</div>';
        } else {
            $passmsg = '<div class="alert alert-danger col-sm-6 ml-5 mt-2" role="alert">Unable to update password.</div>';
        }
    }
}
?>


<div class="col-sm-9 mt-5">
  <div class="row">
    <div class="col-sm-6">
      <form class="mt-5 mx-5" method="POST">
        <div class="form-group">
          <label for="inputEmail">Email</label>
          <input type="email" class="form-control" id="inputEmail" 
                 value="<?php echo $adminEmail ?>" readonly>
        </div>

        <div class="form-group">
          <label for="inputnewpassword">New Password</label>
          <input type="text" class="form-control" id="inputnewpassword" 
                 placeholder="New Password" name="adminPass">
        </div>

        <button type="submit" class="btn btn-danger mr-4 mt-4" name="adminPassUpdatebtn">Update</button>
        <button type="reset" class="btn btn-secondary mt-4">Reset</button>

        <?php if(isset($passmsg)) { echo $passmsg; } ?>
      </form>
    </div>
  </div>
</div>

<?php include('./adminInclude/footer.php'); ?>
