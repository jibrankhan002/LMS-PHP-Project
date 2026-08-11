<?php
include('./maininclude/header.php');
?>
<!-- end header -->
<div class="container-fluid bg-dark">
  <div class="row">
    <img src="./image/course.jpg" alt="courses" 
         style="height:500px; width:100%; object-fit:cover; box-shadow:10px;" />
  </div>
</div>
<!-- end image banner -->
 <!-- start courses -->
  <div class="container mt-5">
  <h1 class="text-center mb-4">All Courses</h1>

  <div class="row g-4">

    <!-- CARD 1 -->
    <div class="col-md-4">
      <div class="card h-100">
        <img src="image/guitar.jpg" class="card-img-top course-img" alt="Guitar">
        <div class="card-body">
          <h5 class="card-title">Learn Guitar</h5>
          <p class="card-text">Perfect for beginners.</p>
        </div>
        <div class="card-footer d-flex justify-content-between">
          <span><del>₹2000</del> <strong>₹200</strong></span>
          <a href="#" class="btn btn-primary btn-sm">Enroll</a>
        </div>
      </div>
    </div>

    <!-- CARD 2 -->
    <div class="col-md-4">
      <div class="card h-100">
        <img src="image/python.jpg" class="card-img-top course-img" alt="Python">
        <div class="card-body">
          <h5 class="card-title">Learn Python</h5>
          <p class="card-text">Beginner friendly course.</p>
        </div>
        <div class="card-footer d-flex justify-content-between">
          <span><del>₹2000</del> <strong>₹200</strong></span>
          <a href="coursedetail.php" class="btn btn-primary btn-sm">Enroll</a>
        </div>
      </div>
    </div>

    <!-- CARD 3 -->
    <div class="col-md-4">
      <div class="card h-100">
        <img src="image/web development.jpg" class="card-img-top course-img" alt="Web">
        <div class="card-body">
          <h5 class="card-title">Web Development</h5>
          <p class="card-text">HTML, CSS & JS.</p>
        </div>
        <div class="card-footer d-flex justify-content-between">
          <span><del>₹2000</del> <strong>₹200</strong></span>
          <a href="#" class="btn btn-primary btn-sm">Enroll</a>
        </div>
      </div>
    </div>

    <!-- CARD 4 -->
    <div class="col-md-4">
      <div class="card h-100">
        <img src="image/java.jpg" class="card-img-top course-img" alt="Java">
        <div class="card-body">
          <h5 class="card-title">Java Programming</h5>
          <p class="card-text">Core Java basics.</p>
        </div>
        <div class="card-footer d-flex justify-content-between">
          <span><del>₹2000</del> <strong>₹200</strong></span>
          <a href="#" class="btn btn-primary btn-sm">Enroll</a>
        </div>
      </div>
    </div>

    <!-- CARD 5 -->
    <div class="col-md-4">
      <div class="card h-100">
        <img src="image/php sql.jpg" class="card-img-top course-img" alt="PHP">
        <div class="card-body">
          <h5 class="card-title">PHP & MySQL</h5>
          <p class="card-text">Backend development.</p>
        </div>
        <div class="card-footer d-flex justify-content-between">
          <span><del>₹2000</del> <strong>₹200</strong></span>
          <a href="#" class="btn btn-primary btn-sm">Enroll</a>
        </div>
      </div>
    </div>

    <!-- CARD 6 -->
    <div class="col-md-4">
      <div class="card h-100">
        <img src="image/react.jpg" class="card-img-top course-img" alt="React">
        <div class="card-body">
          <h5 class="card-title">React JS</h5>
          <p class="card-text">Modern frontend.</p>
        </div>
        <div class="card-footer d-flex justify-content-between">
          <span><del>₹2000</del> <strong>₹200</strong></span>
          <a href="#" class="btn btn-primary btn-sm">Enroll</a>
        </div>
      </div>
    </div>

  </div>

</div>
<!-- end courses -->

<?php
include('./maininclude/footer.php');
?>
<!-- end footer -->
 