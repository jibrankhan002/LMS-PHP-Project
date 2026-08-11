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





// Fetch course details
if (isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $sql = "SELECT * FROM course WHERE course_id = $id";
    $result = $conn->query($sql);
    if ($result && $result->num_rows == 1) {
        $row = $result->fetch_assoc();
    }
}

// Handle update request
if (isset($_POST['updateCourseBtn'])) {
    $id = intval($_POST['id']);
    $name = $_POST['course_name'];
    $desc = $_POST['course_desc'];
    $author = $_POST['course_author'];
    $duration = $_POST['course_duration'];
    $original_price = $_POST['course_original_price'];
    $price = $_POST['course_price'];

    // Handle image upload
    if (!empty($_FILES['course_img']['name'])) {
        $img = $_FILES['course_img']['name'];
        $img_temp = $_FILES['course_img']['tmp_name'];
        $img_folder = '../image/courseimg/' . $img;
        move_uploaded_file($img_temp, $img_folder);

        $sql = "UPDATE course SET 
                  course_name='$name', 
                  course_desc='$desc', 
                  course_author='$author', 
                  course_duration='$duration', 
                  course_original_price='$original_price', 
                  course_price='$price', 
                  course_img='$img_folder' 
                WHERE course_id=$id";
    } else {
        $sql = "UPDATE course SET 
                  course_name='$name', 
                  course_desc='$desc', 
                  course_author='$author', 
                  course_duration='$duration', 
                  course_original_price='$original_price', 
                  course_price='$price' 
                WHERE course_id=$id";
    }

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Course Updated Successfully'); window.location.href='course.php';</script>";
    } else {
        echo "Unable to Update Data: " . $conn->error;
    }
}
?>

<div class="container" style="max-width: 600px; margin-top: 60px;">
  <div class="card shadow" style="background-color: #f8f9fa;">
    <div class="card-header bg-primary text-white text-center">
      <h5 class="mb-0">Update Course Details</h5>
    </div>
    <div class="card-body">
      <form action="" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $row['course_id']; ?>">

        <div class="form-group mb-3">
          <label for="course_name">Course Name</label>
          <input type="text" class="form-control" id="course_name" name="course_name"
                 value="<?php echo isset($row['course_name']) ? $row['course_name'] : ''; ?>" required>
        </div>

        <div class="form-group mb-3">
          <label for="course_desc">Course Description</label>
          <textarea class="form-control" id="course_desc" name="course_desc" rows="2" style="resize: none;" required><?php echo isset($row['course_desc']) ? $row['course_desc'] : ''; ?></textarea>
        </div>

        <div class="form-group mb-3">
          <label for="course_author">Author</label>
          <input type="text" class="form-control" id="course_author" name="course_author"
                 value="<?php echo isset($row['course_author']) ? $row['course_author'] : ''; ?>" required>
        </div>

        <div class="form-group mb-3">
          <label for="course_duration">Course Duration</label>
          <input type="text" class="form-control" id="course_duration" name="course_duration"
                 value="<?php echo isset($row['course_duration']) ? $row['course_duration'] : ''; ?>" required>
        </div>

        <div class="form-group mb-3">
          <label for="course_original_price">Course Original Price</label>
          <input type="number" class="form-control" id="course_original_price" name="course_original_price"
                 value="<?php echo isset($row['course_original_price']) ? $row['course_original_price'] : ''; ?>" required>
        </div>

        <div class="form-group mb-3">
          <label for="course_price">Course Selling Price</label>
          <input type="number" class="form-control" id="course_price" name="course_price"
                 value="<?php echo isset($row['course_price']) ? $row['course_price'] : ''; ?>" required>
        </div>

        <div class="form-group mb-4">
          <label for="course_img">Course Image</label><br>
          <?php if(isset($row['course_img'])) { ?>
            <img src="<?php echo $row['course_img']; ?>" alt="Course Image" style="height:100px;"><br><br>
          <?php } ?>
          <input type="file" class="form-control-file" id="course_img" name="course_img">
        </div>

        <div class="text-center">
          <button type="submit" class="btn btn-success mr-2" name="updateCourseBtn">Update</button>
          <a href="course.php" class="btn btn-secondary">Cancel</a>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include('./admininclude/footer.php'); ?>
