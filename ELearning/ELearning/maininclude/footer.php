<footer class="container-fluid bg-dark text-center p-2">
  <small class="text-white">Copyright &copy; 2019 || Designed By E-Learning || <a href="#login" data-bs-toggle="modal"  data-bs-target="#adminLoginModalCenter">Admin Login</a></small>
</footer>
<!-- modal start -->
 <div class="modal fade" id="stuRegModalCen" tabindex="-1" aria-labelledby="stuRegModalCenLabel" aria-hidden="true">
  <div class="modal-dialog  modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="stuRegModalCenLabel">Student Registration </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <!-- form code -->
         <!-- student registeration form start -->
          <?php include('studentregistration.php'); ?>
          <!-- student registeration form end-->
          

      </div>
      <div class="modal-footer">
        <span id="successMsg"></span>
        <button type="button" class="btn btn-primary" onclick="addstu()" id="signup">Sign Up</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <
      </div>
    </div>
  </div>
</div>

<!-- end student registrstart  -->
<!-- start student login -->
 <div class="modal fade" id="stuLoginModalCen" tabindex="-1" aria-labelledby="stuLoginModalCenLabel" aria-hidden="true">
  <div class="modal-dialog  modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="stuLoginModalCenLabel">Student Login </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <!-- form code -->
        

  <form id="stuLoginForm">

  <!-- Email Field -->
  <div class="form-group">
    <i class="fas fa-envelope"></i>
    <label for="stulogemail" class="pl-2 font-weight-bold">Email</label>
    <input type="email" class="form-control" placeholder="Email" name="stulogemail" id="stulogemail">
    <small class="form-text">We'll never share your email with anyone else.</small>
  </div>
<br>
  <!-- Password Field -->
  <div class="form-group">
    <i class="fas fa-key"></i>
    <label for="stulogpass" class="pl-2 font-weight-bold">Password</label>
    <input type="password" class="form-control" placeholder="Password" name="stulogpass" id="stulogpass">
  </div>
</form>
      </div>
      <div class="modal-footer">
        <small id="statusLogMsg"></small>
        <small id = "statusLogMsg"></small>
        <button type="button" class="btn btn-primary" id="stuLoginBtn" onclick="checkStuLogin()">Login</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <
      </div>
    </div>
  </div>
</div>
<!-- end student login -->
 <!-- start admin login modal -->
 <!-- Admin Login Modal -->
<!-- Admin Login Modal -->
<!-- Admin Login Modal -->
<!-- Admin Login Modal -->
<div class="modal fade" id="adminLoginModalCenter" tabindex="-1" aria-labelledby="adminLoginModalCenterLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="adminLoginModalCenterLabel">Admin Login</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="adminLoginForm">
          <div class="mb-3">
            <label for="adminLogemail" class="form-label">Email</label>
            <input type="email" class="form-control" id="adminLogemail" name="adminLogemail" placeholder="Enter admin email" required>
          </div>
          <div class="mb-3">
            <label for="adminLogpass" class="form-label">Password</label>
            <input type="password" class="form-control" id="adminLogpass" name="adminLogpass" placeholder="Enter password" required>
          </div>
          <div id="statusAdminLogMsg" class="mt-2"></div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="adminLoginBtn" onclick="checkAdminLogin()">Login</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </div>
  </div>
</div>


<script src="js/jquery.main.js"></script>
<script src="js/popper.main.js"></script>
<script src="js/bootstrap.main.js"></script>
<script src="js/all.min.js"></script>
<!-- student testimnnial owl slider js -->
 <!-- Student Testimonial OWL Slider JS -->
<script type="text/javascript" src="js/owl.min.js"></script>
<script type="text/javascript" src="js/testyslider.js"></script>

<script type="text/javascript" src="js/ajaxrequest.js"></script>
<!-- admin ajax call javascript -->
<script type="text/javascript" src="js/adminajaxrequest.js"></script>
</body>
</html>