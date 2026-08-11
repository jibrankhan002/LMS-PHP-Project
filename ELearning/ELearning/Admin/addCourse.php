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





if(isset($_REQUEST['courseSubmitBtn'])){
    // Checking for Empty Fields
    if(($_REQUEST['course_name'] == "") || 
       ($_REQUEST['course_desc'] == "") || 
       ($_REQUEST['course_author'] == "") || 
       ($_REQUEST['course_duration'] == "") || 
       ($_REQUEST['course_price'] == "") || 
       ($_REQUEST['course_original_price'] == "")) {
        $msg = '<div class="alert alert-warning col-sm-6 ml-5 mt-2">Fill All Fields</div>';
    } else{
        $course_name = $_REQUEST['course_name'];
        $course_desc = $_REQUEST['course_desc'];
        $course_author = $_REQUEST['course_author'];
        $course_duration = $_REQUEST['course_duration'];
         $course_price = $_REQUEST['course_price'];
         $course_original_price = $_REQUEST['course_original_price'];
         $course_image = $_FILES['course_img']['name'];
         $course_image_temp = $_FILES['course_img']['tmp_name'];
         $img_folder = '../image/courseimg/'.$course_image;
         move_uploaded_file($course_image_temp,$img_folder);

      $sql = "INSERT INTO course (course_name, course_desc, course_author, course_img, course_duration, course_price, course_original_price) 
        VALUES ('$course_name', '$course_desc', '$course_author', '$img_folder', '$course_duration', '$course_price', '$course_original_price')";

        if($conn->query($sql) ==True){
            $msg = '<div class="alert alert-success col-sm-6 ml-5 mt-2">Course Added Succesfully</div>';

        } else{
            $msg = '<div class="alert alert-danger col-sm-6 ml-5 mt-2">Unable to Add Course</div>';

        }


    }
}






 ?>
<div class="container" style="max-width: 600px; margin-top: 60px;">
  <div class="card shadow" style="background-color: #f8f9fa;">
    <div class="card-header bg-primary text-white text-center">
      <h5 class="mb-0">Add New Course</h5>
    </div>
    <div class="card-body">
      <form action="#" method="POST" enctype="multipart/form-data">
        <div class="form-group mb-3">
          <label for="course_name">Course Name</label>
          <input type="text" class="form-control" id="course_name" name="course_name" required>
        </div>

        <div class="form-group mb-3">
          <label for="course_desc">Course Description</label>
          <textarea class="form-control" id="course_desc" name="course_desc" rows="2" style="resize: none;" required></textarea>
        </div>

        <div class="form-group mb-3">
          <label for="course_author">Author</label>
          <input type="text" class="form-control" id="course_author" name="course_author" required>
        </div>

        <div class="form-group mb-3">
          <label for="course_duration">Course Duration</label>
          <input type="text" class="form-control" id="course_duration" name="course_duration" required>
        </div>

        <div class="form-group mb-3">
          <label for="course_original_price">Course Original Price</label>
          <input type="number" class="form-control" id="course_original_price" name="course_original_price" required>
        </div>

        <div class="form-group mb-3">
          <label for="course_price">Course Selling Price</label>
          <input type="number" class="form-control" id="course_price" name="course_price" required>
        </div>

        <div class="form-group mb-4">
          <label for="course_img">Course Image</label>
          <input type="file" class="form-control-file" id="course_img" name="course_img" required>
        </div>

        <div class="text-center">
          <button type="submit" class="btn btn-success mr-2" id="courseSubmitBtn" name="courseSubmitBtn">Submit</button>
          <a href="courses.php" class="btn btn-secondary">Close</a>
          
        </div>
        <?php
       if(isset($msg)) {echo $msg;}
        ?>
      </form>
    </div>
  </div>
</div>
  <?php
 include('./admininclude/footer.php');
 ?>