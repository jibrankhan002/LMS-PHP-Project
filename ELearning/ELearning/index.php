<?php
include('./maininclude/header.php');
?>
  <!-- end navigaion -->
   <!-- start video background -->
  <div class="container-fluid remove-vid-marg">
  <div class="vid-parent"> 
    <video autoplay muted loop id="bg-video" playsinline autoplay muted loop>
      <source src="video/backvid.mp4.mp4" type="video/mp4">
      
    </video>
    <div class="vid-overlay"></div>
  </div>
</div>



</div>
<div class="vid-content">
  <h1 class="my-content">Welcome to iSchool</h1>
  <small class="my-content">Learn and Implement</small> <br>
<?php
if(!isset($_SESSION['is_login'])){
  echo '  <a href="#" class="btn btn-danger"data-bs-toggle="modal"  data-bs-target="#stuRegModalCen" >Get Started</a>';
} else{
  echo '<a href="#" class="btn btn-primary mt-3">My Profile</a></li>';
}
?>

 
  
</div>


    </div>
<!-- end video background -->
 <!-- start  Text banner -->
 
<div class="container-fluid bg-danger txt-banner">
    <div class="row bottom-banner text-center text-white">

        <div class="col-sm">
            <h5>
                <i class="fas fa-book-open mr-3"></i>
                100+ Online Courses
            </h5>
        </div>

        <div class="col-sm">
            <h5>
                <i class="fas fa-users mr-3"></i>
                Expert Instructors
            </h5>
        </div>

        <div class="col-sm">
            <h5>
                <i class="fas fa-keyboard mr-3"></i>
                Lifetime Access
            </h5>
        </div>

        <div class="col-sm">
            <h5>
                <i class="fa-solid fa-indian-rupee-sign"></i>
                Money Back Guarantee*
            </h5>
        </div>

    </div>
</div>
<!-- End Text Banner -->
  <!-- start Most popular Course -->
   <!-- Popular Course Section -->
<div class="container mt-5">
  <h1 class="text-center mb-4">Popular Courses</h1>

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
          <a href="#" class="btn btn-primary btn-sm">Enroll</a>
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

  <div class="text-center mt-4">
    <a href="#" class="btn btn-danger btn-sm">View All Courses</a>
  </div>
</div>


<!-- Contact Us Section with Small Form and Large Address -->
<?php
include('./contact.php');
?>
<!-- end contact section -->
<!-- Student's Feedback Section -->
<div class="container mt-5 mb-5">
  <h2 class="text-center mb-4">Student's Feedback</h2>
  <div class="row">

    <!-- Feedback 1 -->
    <div class="col-md-4 col-sm-12 mb-4">
      <div class="card h-100">
        <img src="image/student1 (1).jpg" class="card-img-top" alt="Captain Marvel">
        <div class="card-body">
          <h5 class="card-title">Captain Marvel</h5>
          <h6 class="card-subtitle mb-2 text-muted">Web Designer</h6>
          <p class="card-text">
            My life at iSchool made me stronger and took me a step ahead for being an independent woman. I am thankful to all the teachers who supported us and corrected us throughout our career. I am very grateful to the iSchool for providing us the best of placement opportunities and finally I got placed in DC Marvel.
          </p>
        </div>
      </div>
    </div>

    <!-- Feedback 2 -->
    <div class="col-md-4 col-sm-12 mb-4">
      <div class="card h-100">
        <img src="image/student1 (2).jpg" class="card-img-top" alt="Ant Man">
        <div class="card-body">
          <h5 class="card-title">Ant Man</h5>
          <h6 class="card-subtitle mb-2 text-muted">Web Developer</h6>
          <p class="card-text">
            I am grateful to iSchool — both the faculty and the Training & Placement Department. They have made efforts ensuring maximum number of placed students. Due to the efforts made by the faculty and placement cell, I was able to bag a job in the second company.
          </p>
        </div>
      </div>
    </div>

    <!-- Feedback 3 -->
    <div class="col-md-4 col-sm-12 mb-4">
      <div class="card h-100">
        <img src="image/student1 (3).jpg" class="card-img-top" alt="Dr Strange">
        <div class="card-body">
          <h5 class="card-title">Dr Strange</h5>
          <h6 class="card-subtitle mb-2 text-muted">Web Developer</h6>
          <p class="card-text">
            iSchool is a place of learning, fun, culture, lore, literature and many such life preaching activities. Studying at the iSchool brought an added value to my life.
          </p>
        </div>
      </div>
    </div>

  </div>
</div>
<!-- Start Social Follow -->
<div class="container-fluid bg-danger">
  <div class="row text-white text-center p-2">

    <div class="col-sm">
      <a class="text-white social-hover" href="#">
        <i class="fab fa-facebook-f"></i> Facebook
      </a>
    </div>

    <div class="col-sm">
      <a class="text-white social-hover" href="#">
        <i class="fab fa-twitter"></i> Twitter
      </a>
    </div>

    <div class="col-sm">
      <a class="text-white social-hover" href="#">
        <i class="fab fa-whatsapp"></i> WhatsApp
      </a>
    </div>

    <div class="col-sm">
      <a class="text-white social-hover" href="#">
        <i class="fab fa-instagram"></i> Instagram
      </a>
    </div>

  </div>
</div>
<!-- Start About Section -->
<div class="container-fluid p-4" style="background-color: #E9ECEF">
  <div class="container" style="background-color: #E9ECEF">
    <div class="row text-center">
      <div class="col-sm">
        <h5>About Us</h5>
        <p>iSchool provides universal access to the world’s best education, partnering with top universities and organizations to offer courses online.</p>
      </div>
      <div class="col-sm">
        <h5>Category</h5>
        <a class="text-dark" href="#">Web Development</a><br />
        <a class="text-dark" href="#">Web Designing</a><br />
        <a class="text-dark" href="#">Android App Dev</a><br />
        <a class="text-dark" href="#">iOS Development</a><br />
        <a class="text-dark" href="#">Data Analysis</a><br />
      </div>
      <div class="col-sm">
        <h5>Contact Us</h5>
        <p>iSchool pvt Ltd <br> Near police camp II <br> islamabad <br>ph .00000000000</p>
      </div>
    </div>
  </div>
</div>
<!-- Start Footer -->
<?php
include('./maininclude/footer.php');
?>
<!-- End Footer -->

<!-- start student registration -->
<!-- Button trigger modal -->


<!-- Modal -->

<!-- end admin login modal -->








    

