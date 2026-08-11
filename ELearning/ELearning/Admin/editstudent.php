<?php
if (!isset($_SESSION)) {
    session_start();
}

include('./admininclude/header.php');
include('../dbConnection.php');

if (isset($_SESSION['is_admin_login'])) {
    $adminEmail = $_SESSION['adminLogEmail'];
} else {
    echo "<script> location.href='../index.php'; </script>";
    exit;
}

// ================= FETCH STUDENT DATA =================
if (isset($_POST['edit'])) {
    $id = $_POST['id'];

    $sql = "SELECT * FROM student WHERE stu_id='$id'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
    }
}

// ================= UPDATE STUDENT DATA =================
if (isset($_POST['updateStuBtn'])) {

    $id    = $_POST['stu_id'];
    $name  = $_POST['stu_name'];
    $email = $_POST['stu_email'];
    $pass  = $_POST['stu_pass'];
    $occ   = $_POST['stu_occ'];

    if ($name == "" || $email == "" || $pass == "" || $occ == "") {
        $msg = '<div class="alert alert-warning">All Fields Required</div>';
    } else {
        $sql = "UPDATE student SET 
                stu_name='$name',
                stu_email='$email',
                stu_pass='$pass',
                stu_occ='$occ'
                WHERE stu_id='$id'";

        if ($conn->query($sql) === TRUE) {
            echo "<script>
                alert('Student Updated Successfully');
                window.location.href='students.php';
            </script>";
        } else {
            $msg = '<div class="alert alert-danger">Unable to Update</div>';
        }
    }
}
?>

<div class="col-sm-6 mt-5 mx-3 jumbotron">
<h3 class="text-center">Update Student Detail</h3>

<form method="POST">

<div class="form-group">
<label>Student ID</label>
<input type="text" class="form-control" name="stu_id"
value="<?php if(isset($row['stu_id'])) echo $row['stu_id']; ?>" readonly>
</div>

<div class="form-group">
<label>Name</label>
<input type="text" class="form-control" name="stu_name"
value="<?php if(isset($row['stu_name'])) echo $row['stu_name']; ?>">
</div>

<div class="form-group">
<label>Email</label>
<input type="email" class="form-control" name="stu_email"
value="<?php if(isset($row['stu_email'])) echo $row['stu_email']; ?>">
</div>

<div class="form-group">
<label>Password</label>
<input type="text" class="form-control" name="stu_pass"
value="<?php if(isset($row['stu_pass'])) echo $row['stu_pass']; ?>">
</div>

<div class="form-group">
<label>Occupation</label>
<input type="text" class="form-control" name="stu_occ"
value="<?php if(isset($row['stu_occ'])) echo $row['stu_occ']; ?>">
</div>

<div class="text-center">
<button type="submit" class="btn btn-danger" name="updateStuBtn">
Update
</button>
<a href="students.php" class="btn btn-secondary">Close</a>
</div>

<?php if(isset($msg)) { echo $msg; } ?>

</form>
</div>

<?php include('./admininclude/footer.php'); ?>
