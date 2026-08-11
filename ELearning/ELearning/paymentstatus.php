<?php
include('./maininclude/header.php');
?>
<!-- end include header -->
 <div class="container-fluid bg-dark">
  <div class="row">
    <img src="./image/course.jpg" alt="courses" 
         style="height:500px; width:100%; object-fit:cover; box-shadow:10px;" />
  </div>
</div>
<!-- end course banner -->
 <div class="container">
  <h2 class="text-center my-4">Payment Status</h2>
  <form method="post" action="">
    <div class="form-group row">
      <label class="offset-sm-3 col-form-label">Order ID:</label>
      <div>
        <input type="text" class="form-control mx-3">
      </div>
      <div>
        <input type="submit" class="btn btn-primary mx-4" value="View">
      </div>
    </div>
  </form>
</div>
<!-- contact page include -->
<?php
include('./contact.php');
?>

<?php
include('./maininclude/footer.php');
?>
<!-- footer include end -->