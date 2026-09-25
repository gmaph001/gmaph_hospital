<?php
  require_once "dashboard/connection.php";

  $conn = new Link();
  $db = $conn->connect();

  $departments = [];
  $size = 0;

  $departments2 = [];
  $size2 = 0;

  $query = "SELECT * FROM departments";
  $result = mysqli_query($db, $query);

  if(mysqli_num_rows($result)>0){
    for($i=0; $i<mysqli_num_rows($result); $i++){
      $row = mysqli_fetch_array($result);

      $departments[$size] = $row['dept_title'];
      $size++;
    }
  }

  for($i=0; $i<$size; $i++){
    if($size2 == 0){
      $departments2[$size2] = $departments[$i];
      $size2++;
    }
    else{
      $exist = false;
      for($j=0; $j<$size2; $j++){
        if($departments[$i] === $departments2[$j]){
          $exist = true;
          break;
        }
      }
      if(!$exist){
        $departments2[$size2] = $departments[$i];
        $size2++;
      }
    }
  }
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Account Access - Gmaph Hospital</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="media/icons/logo2.svg" rel="icon" type="image/png">
  <link href="media/icons/logo2.svg" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap"
    rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">

  <!-- Inline Style Adjustments for Auth Card Component -->
  <style>
    .auth-container {
      background: #ffffff;
      border-radius: 12px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
      padding: 2.5rem;
      border: 1px solid rgba(0, 0, 0, 0.05);
    }

    .auth-nav .nav-link {
      color: #555555;
      font-weight: 600;
      border: none;
      border-bottom: 2px solid transparent;
      padding: 0.75rem 1.5rem;
      font-family: 'Montserrat', sans-serif;
    }

    .auth-nav .nav-link.active {
      color: var(--accent-color, #1977cc);
      border-bottom: 2px solid var(--accent-color, #1977cc);
      background: transparent;
    }

    .form-control:focus, .form-select:focus {
      border-color: var(--accent-color, #1977cc);
      box-shadow: 0 0 0 0.2rem rgba(25, 119, 204, 0.15);
    }

    .auth-btn {
      background-color: var(--accent-color, #1977cc);
      color: #ffffff;
      border: none;
      padding: 0.75rem 1.5rem;
      border-radius: 4px;
      font-weight: 600;
      transition: all 0.3s ease;
      width: 100%;
    }

    .auth-btn:hover {
      background-color: #1565b0;
      color: #ffffff;
    }

    .social-auth-btn {
      border: 1px solid #e0e0e0;
      background: #ffffff;
      color: #333333;
      padding: 0.6rem 1rem;
      border-radius: 4px;
      font-size: 0.9rem;
      font-weight: 500;
      width: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      transition: background 0.2s ease;
    }

    .social-auth-btn:hover {
      background: #f8f9fa;
    }

    .divider-text {
      position: relative;
      text-align: center;
      margin: 1.5rem 0;
    }

    .divider-text::before {
      content: "";
      position: absolute;
      top: 50%;
      left: 0;
      right: 0;
      height: 1px;
      background: #e0e0e0;
      z-index: 1;
    }

    .divider-text span {
      position: relative;
      background: #ffffff;
      padding: 0 1rem;
      color: #777777;
      font-size: 0.85rem;
      z-index: 2;
    }

    .password-toggle-btn {
      cursor: pointer;
      background: #ffffff;
      border-left: none;
      color: #777777;
    }

    .password-toggle-btn:hover {
      color: var(--accent-color, #1977cc);
      background: #f8f9fa;
    }
  </style>
</head>

<body class="login-page">

  <header id="header" class="header fixed-top">

    <div class="topbar d-flex align-items-center dark-background">
      <div class="container d-flex justify-content-center justify-content-md-between">
        <div class="contact-info d-flex align-items-center">
          <i class="bi bi-envelope d-flex align-items-center"><a
              href="mailto:gmaphtechnologies@gmail.com">gmaphtechnologies@gmail.com</a></i>
          <i class="bi bi-phone d-flex align-items-center ms-4"><span>+255 760 954 889</span></i>
        </div>
        <div class="social-links d-none d-md-flex align-items-center">
          <a href="https://wa.me/255760954889" class="whatsapp" target="_blank"><i class="bi bi-whatsapp"></i></a>
          <a href="https://t.me/gmaph001" class="telegram" target="_blank"><i class="bi bi-telegram"></i></a>
          <a href="https://instagram.com/gmaph__001" class="instagram" target="_blank"><i class="bi bi-instagram"></i></a>
          <a href="https://threads.com/@gmaph__001" class="threads" target="_blank"><i class="bi bi-threads-fill"></i></a>
        </div>
      </div>
    </div><!-- End Top Bar -->

    <div class="branding d-flex align-items-center">

      <div class="container position-relative d-flex align-items-center justify-content-between">
        <a href="index.html" class="logo d-flex align-items-center">
          <h1 class="sitename">Gmaph Hospital</h1>
        </a>

        <nav id="navmenu" class="navmenu">
          <ul>
            <li><a href="index.html">Home</a></li>
            <li><a href="about.html">About</a></li>
            <li><a href="departments.html">Departments</a></li>
            <li><a href="services.html">Services</a></li>
            <li><a href="doctors.html">Doctors</a></li>
            <li class="dropdown"><a href="#"><span>More Pages</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
            <ul>
              <li><a href="department-details.html">Department Details</a></li>
              <li><a href="service-details.html">Service Details</a></li>
              <li><a href="contact.html">Contact</a></li>
              <li><a href="testimonials.html">Testimonials</a></li>
              <li><a href="faq.html">Frequently Asked Questions</a></li>
              <li><a href="gallery.html">Gallery</a></li>
              <li><a href="terms.html">Terms</a></li>
              <li><a href="privacy.html">Privacy</a></li>
            </ul>
            </li>
            <li><a href="appointment.php">Appointment</a></li>
            <li><a href="login.php" class="active">Login</a></li>
          </ul>
          <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>

      </div>

    </div>

  </header>

  <main class="main">

    <!-- Page Title -->
    <div class="page-title">
      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1 class="heading-title">Patient & Member Portal</h1>
              <p class="mb-0">
                Access your personalized healthcare records, manage appointments, and connect securely with your medical team.
              </p>
            </div>
          </div>
        </div>
      </div>
      <nav class="breadcrumbs">
        <div class="container">
          <ol>
            <li><a href="index.html">Home</a></li>
            <li class="current">Account Access</li>
          </ol>
        </div>
      </nav>
    </div><!-- End Page Title -->

    <!-- Auth Section -->
    <section id="auth-section" class="auth-section section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row justify-content-center">
          <div class="col-lg-7 col-md-9">

            <div class="auth-container">

              <!-- Navigation Tabs -->
              <ul class="nav nav-tabs auth-nav justify-content-center mb-4" id="authTab" role="tablist">
                <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="login-tab" data-bs-toggle="tab" data-bs-target="#login-pane" type="button" role="tab" aria-controls="login-pane" aria-selected="true">
                    Sign In
                  </button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="register-tab" data-bs-toggle="tab" data-bs-target="#register-pane" type="button" role="tab" aria-controls="register-pane" aria-selected="false">
                    Register Account
                  </button>
                </li>
              </ul>

              <!-- Tab Contents -->
              <div class="tab-content" id="authTabContent">

                <!-- LOGIN TAB -->
                <div class="tab-pane fade show active" id="login-pane" role="tabpanel" aria-labelledby="login-tab" tabindex="0">
                  <form action="login2.php" method="post">
                    <div class="mb-3">
                      <label for="loginEmail" class="form-label font-weight-bold">Email Address or Username</label>
                      <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" name="username" class="form-control" id="loginEmail" placeholder="name@example.com/username" required>
                      </div>
                    </div>

                    <div class="mb-3">
                      <div class="d-flex justify-content-between align-items-center">
                        <label for="loginPassword" class="form-label font-weight-bold">Password</label>
                        <a href="#!" class="small text-decoration-none text-muted">Forgot password?</a>
                      </div>
                      <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" class="form-control" id="loginPassword" placeholder="••••••••" required>
                        <button type="button" class="input-group-text password-toggle-btn" data-target="loginPassword">
                          <i class="bi bi-eye"></i>
                        </button>
                      </div>
                    </div>

                    <div class="mb-4 form-check">
                      <input type="checkbox" class="form-check-input" id="rememberMe">
                      <label class="form-check-label small" for="rememberMe">Keep me logged in on this device</label>
                    </div>

                    <button type="submit" name="login" class="auth-btn mb-3">
                      <i class="bi bi-box-arrow-in-right me-2"></i> Sign In to Portal
                    </button>
                  </form>
                </div>

                <!-- REGISTER TAB -->
                <div class="tab-pane fade" id="register-pane" role="tabpanel" aria-labelledby="register-tab" tabindex="0">
                  <form id="registerForm" action="login2.php" method="post">
                    
                    <!-- Names Row: First Name, Second Name, Last Name -->
                    <div class="row g-2 mb-3">
                      <div class="col-md-4">
                        <label for="regFirstName" class="form-label">First Name</label>
                        <input type="text" name="firstname" class="form-control" id="regFirstName" placeholder="John" required>
                      </div>
                      <div class="col-md-4">
                        <label for="regSecondName" class="form-label">Second Name</label>
                        <input type="text" name="secondname" class="form-control" id="regSecondName" placeholder="Edward">
                      </div>
                      <div class="col-md-4">
                        <label for="regLastName" class="form-label">Last Name</label>
                        <input type="text" name="lastname" class="form-control" id="regLastName" placeholder="Doe" required>
                      </div>
                    </div>

                    <!-- Username & Role Row -->
                    <div class="row g-2 mb-3">
                      <div class="col-md-6">
                        <label for="regUsername" class="form-label">Username</label>
                        <div class="input-group">
                          <span class="input-group-text"><i class="bi bi-at"></i></span>
                          <input type="text" name="username" class="form-control" id="regUsername" placeholder="johndoe" required>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <label for="regRole" class="form-label">Role</label>
                        <div class="input-group">
                          <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                          <select class="form-select" name="role" id="regRole" required>
                            <option value="" selected disabled>Select Role...</option>
                            <?php
                              for($i=0; $i<$size2; $i++){
                                echo 
                                    "
                                      <option value='$departments2[$i]'>$departments2[$i]</option>
                                    ";
                              }
                            ?>
                          </select>
                        </div>
                      </div>
                    </div>

                    <div class="mb-3">
                      <label for="regEmail" class="form-label">Email Address</label>
                      <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" class="form-control" id="regEmail" placeholder="name@example.com" required>
                      </div>
                    </div>

                    <div class="mb-3">
                      <label for="regPhone" class="form-label">Phone Number</label>
                      <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                        <input type="tel" name="phone" class="form-control" id="regPhone" placeholder="0700 000 000" onkeyup="checkPhoneNumber()" required>
                      </div>
                    </div>

                    <p style="color: red; font-size: 08pt; display: none;" id="phoneAlert"></p>

                    <!-- Password and Confirm Password Row with Toggles -->
                    <div class="row g-2 mb-3">
                      <div class="col-md-6">
                        <label for="regPassword" class="form-label">Create Password</label>
                        <div class="input-group">
                          <span class="input-group-text"><i class="bi bi-lock"></i></span>
                          <input type="password" name="password" class="form-control" id="regPassword" placeholder="••••••••" required>
                          <button type="button" class="input-group-text password-toggle-btn" data-target="regPassword">
                            <i class="bi bi-eye"></i>
                          </button>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <label for="regConfirmPassword" class="form-label">Confirm Password</label>
                        <div class="input-group">
                          <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                          <input type="password" class="form-control" id="regConfirmPassword" placeholder="••••••••" required>
                          <button type="button" class="input-group-text password-toggle-btn" data-target="regConfirmPassword">
                            <i class="bi bi-eye"></i>
                          </button>
                        </div>
                      </div>
                    </div>

                    <!-- Password Match Error Message Container -->
                    <div id="passwordError" class="alert alert-danger py-2 small d-none" role="alert">
                      <i class="bi bi-exclamation-circle me-1"></i> Passwords do not match. Please try again.
                    </div>

                    <div class="mb-4 form-check">
                      <input type="checkbox" class="form-check-input" id="termsCheck" required>
                      <label class="form-check-label small" for="termsCheck">
                        I agree to the <a href="terms.html" target="_blank">Terms of Service</a> and <a href="privacy.html" target="_blank">Privacy Policy</a>.
                      </label>
                    </div>

                    <input type="text" name="date" style="display: none;" id="d_attend">
                    <input type="text" name="time" style="display: none;" id="t_attend">

                    <button type="submit" class="auth-btn" name="register" onclick="checkInputs()">
                      <i class="bi bi-person-plus me-2"></i> Create Account
                    </button>
                  </form>
                </div>

              </div><!-- End Tab Content -->

            </div>

          </div>
        </div>

      </div>

    </section><!-- /Auth Section -->

  </main>

  <footer id="footer" class="footer-16 footer position-relative">

    <div class="container">

      <div class="footer-main" data-aos="fade-up" data-aos-delay="100">
        <div class="row align-items-start">

          <div class="col-lg-5">
            <div class="brand-section">
              <a href="index.html" class="logo d-flex align-items-center mb-4">
                <span class="sitename">Gmaph Hospital</span>
              </a>
              <p class="brand-description">Providing comprehensive medical services and compassionate care to empower health and wellness across our community.</p>

              <div class="contact-info mt-5">
                <div class="contact-item">
                  <i class="bi bi-geo-alt"></i>
                  <span>Dar es Salaam, Tanzania</span>
                </div>
                <div class="contact-item">
                  <i class="bi bi-telephone"></i>
                  <span>+255 760 954 889</span>
                </div>
                <div class="contact-item">
                  <i class="bi bi-envelope"></i>
                  <span>gmaphtech@gmail.com</span>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-7">
            <div class="footer-nav-wrapper">
              <div class="row">

                <div class="col-6 col-lg-3">
                  <div class="nav-column">
                    <h6>Hospital</h6>
                    <nav class="footer-nav">
                      <a href="about.html">Our Story</a>
                      <a href="about.html">Quality & Safety</a>
                      <a href="doctors.html">Medical Staff</a>
                      <a href="testimonials.html">Patient Reviews</a>
                      <a href="about.html">Accreditations</a>
                    </nav>
                  </div>
                </div>

                <div class="col-6 col-lg-3">
                  <div class="nav-column">
                    <h6>Services</h6>
                    <nav class="footer-nav">
                      <a href="departments.html">Cardiology</a>
                      <a href="departments.html">Neurology</a>
                      <a href="departments.html">Pediatrics</a>
                      <a href="departments.html">Orthopedics</a>
                      <a href="appointment.php">Emergency Care</a>
                    </nav>
                  </div>
                </div>

                <div class="col-6 col-lg-3">
                  <div class="nav-column">
                    <h6>Patients</h6>
                    <nav class="footer-nav">
                      <a href="faq.html">Patient FAQ</a>
                      <a href="appointment.php">Book Appointment</a>
                      <a href="gallery.html">Facility Tour</a>
                      <a href="services.html">Health Screening</a>
                      <a href="contact.html">Visitor Info</a>
                    </nav>
                  </div>
                </div>

                <div class="col-6 col-lg-3">
                  <div class="nav-column">
                    <h6>Connect</h6>
                    <nav class="footer-nav">
                      <a href="appointment.php">Schedule Visit</a>
                      <a href="contact.html">Contact Us</a>
                      <a href="contact.html">Get Support</a>
                      <a href="about.html">Careers</a>
                      <a href="contact.html">Feedback</a>
                    </nav>
                  </div>
                </div>

              </div>
            </div>
          </div>

        </div>
      </div>

    </div>

    <div class="footer-bottom">
      <div class="container">
        <div class="bottom-content" data-aos="fade-up" data-aos-delay="300">
          <div class="row align-items-center">

            <div class="col-lg-6">
              <div class="copyright">
                <p>© <span class="sitename">Gmaph Hospital</span>. All rights reserved.</p>
              </div>
            </div>

            <div class="col-lg-6">
              <div class="legal-links">
                <a href="privacy.html">Privacy Policy</a>
                <a href="terms.html">Terms of Service</a>
                <a href="privacy.html">Cookie Policy</a>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#!" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
      class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>

  <!-- Password Match Validation & Toggle Visibility Script -->
  <script>
    let date = new Date();

        let year = date.getFullYear();
        let month = date.getMonth();
        month++;
        if(month<10){
            month = "0"+month;
        }
        let day = date.getDate();
        if(day<10){
            day = "0"+day;
        }

        let today = year+"-"+month+"-"+day;

        let hr = date.getHours();
        if(hr<10){
            hr = "0"+hr
        }
        let min = date.getMinutes();
        if(min<10){
            min = "0"+min;
        }

        let time = hr+":"+min;

        document.getElementById("d_attend").value = today;
        document.getElementById("t_attend").value = time;
        
    document.addEventListener("DOMContentLoaded", function () {
      // Toggle Password Visibility
      const toggleButtons = document.querySelectorAll(".password-toggle-btn");

      toggleButtons.forEach(button => {
        button.addEventListener("click", function () {
          const targetId = this.getAttribute("data-target");
          const targetInput = document.getElementById(targetId);
          const icon = this.querySelector("i");

          if (targetInput.type === "password") {
            targetInput.type = "text";
            icon.classList.remove("bi-eye");
            icon.classList.add("bi-eye-slash");
          } else {
            targetInput.type = "password";
            icon.classList.remove("bi-eye-slash");
            icon.classList.add("bi-eye");
          }
        });
      });

      // Password Matching Validation
      const registerForm = document.getElementById("registerForm");
      const passwordInput = document.getElementById("regPassword");
      const confirmPasswordInput = document.getElementById("regConfirmPassword");
      const passwordError = document.getElementById("passwordError");

      function checkPasswordMatch() {
        if (confirmPasswordInput.value.length > 0 && passwordInput.value !== confirmPasswordInput.value) {
          passwordError.classList.remove("d-none");
          confirmPasswordInput.classList.add("is-invalid");
          confirmPasswordInput.classList.remove("is-valid");
          return false;
        } else if (confirmPasswordInput.value.length > 0) {
          passwordError.classList.add("d-none");
          confirmPasswordInput.classList.remove("is-invalid");
          confirmPasswordInput.classList.add("is-valid");
          return true;
        }
        return false;
      }

      passwordInput.addEventListener("input", checkPasswordMatch);
      confirmPasswordInput.addEventListener("input", checkPasswordMatch);

      registerForm.addEventListener("submit", function (event) {
        if (passwordInput.value !== confirmPasswordInput.value) {
          event.preventDefault();
          event.stopPropagation();
          passwordError.classList.remove("d-none");
          confirmPasswordInput.classList.add("is-invalid");
          confirmPasswordInput.focus();
        }
      });
    });

    //Function for checking phone numbers
      
      function checkPhoneNumber(){
        let numbfield = document.getElementById("regPhone");
        let numb = document.getElementById("regPhone").value;
        let phonealert = document.getElementById("phoneAlert");
        let size = numb.length;
        if(!isNaN(numb)){
          if(size == 10){
              phonealert.style.display = "none";
              console.log(size);
              return true;
              
          }
          else{
              phonealert.style.display = "block";
              phonealert.innerHTML = "Invalid phone Number!";
              return false;
          }
        }
        else{
          phonealert.style.display = "block";
          phonealert.innerHTML = "Invalid phone Number!";
          return false;
        }
        console.log(size);
      }

      function checkInputs(){
        if(!checkPhoneNumber()){
            event.preventDefault();
            alert("Check your Phone Number");
        }
      }
  </script>

</body>

</html>