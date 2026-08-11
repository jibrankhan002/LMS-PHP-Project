<?php
if (!isset($_SESSION)) {
    session_start();
}

include('./admininclude/header.php');
include('../dbConnection.php');

// if (isset($_SESSION['is_admin_login'])) {
//     $adminEmail = $_SESSION['adminLogEmail'];
// } else {
//     echo "<script> location.href='../index.php'; </script>";
//     exit;
// }
?>


<div class="col-sm-9 mt-5">
  <p class="bg-dark text-white p-2 text-center">List of Students</p>
  <?php
  $sql = "SELECT * FROM student";
  $result = $conn->query($sql);
  if ($result && $result->num_rows > 0) {
  ?>
  <table class="table table-bordered table-sm text-center w-100">
    <thead class="thead-light">
      <tr style="font-size: 14px;">
        <th scope="col">student ID</th>
        <th scope="col">Name</th>
        <th scope="col">Email</th>
        <th scope="col">Action</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
          <th scope="row"><?php echo $row['stu_id']; ?></th>
          <td><?php echo $row['stu_name']; ?></td>
          <td><?php echo $row['stu_email']; ?></td>
          <td>
            <!-- Edit Button -->
            <form action="editstudent.php" method="POST" class="d-inline">
              <input type="hidden" name="id" value="<?php echo $row['stu_id']; ?>">
              <button type="submit" class="btn btn-warning btn-sm mr-2" name="edit" value="Edit">
                <i class="fas fa-pen"></i>
              </button>
            </form>

            <!-- Delete Button -->
            <form action="" method="POST" class="d-inline">
              <input type="hidden" name="id" value="<?php echo $row['stu_id']; ?>">
              <button type="submit" class="btn btn-danger btn-sm" name="delete" value="Delete"
                onclick="return confirm('Are you sure you want to delete this course?');">
                <i class="far fa-trash-alt"></i>
              </button>
            </form>
          </td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
  <?php } else {
    echo "<p class='text-center'>No Records Found</p>";
  }   

  // Handle delete request
  if (isset($_POST['delete'])) {
    $id = intval($_POST['id']);
    $sql = "DELETE FROM student WHERE stu_id = $id";
    if ($conn->query($sql) === TRUE) {
      echo '<meta http-equiv="refresh" content="0;URL=?deleted" />';
    } else {
      echo "Unable to Delete Data: " . $conn->error;
    }
  }
  ?>
</div>

<!-- Floating Add Button -->
<div style="position: fixed; bottom: 20px; right: 20px; border-radius: 50%; padding: 15px; z-index: 1000;">
  <a class="btn btn-danger" href="./addnewstudent.php">
    <i class="fas fa-plus fa-2x"></i>
  </a>
</div>

<?php include('./admininclude/footer.php'); ?>

