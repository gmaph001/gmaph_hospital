<?php

  require_once "dashboard/connection.php";

  $conn = new Link();
  $db = $conn->connect();

  $departments = [];
    $size = 0;

    $departments2 = [];
    $size2 = 0;

    $query2 = "SELECT * FROM admin WHERE role = 'Doctor'";
    $result2 = mysqli_query($db, $query2);

    if(mysqli_num_rows($result2)>0){
        for($i=0; $i<mysqli_num_rows($result2); $i++){
            $row = mysqlI_fetch_array($result2);

            $key = $row['admin_key'];

            $query3 = "SELECT * FROM medical_officers WHERE admin_key = '$key'";
            $result3 = mysqli_query($db, $query3);

            if(mysqli_num_rows($result3)>0){
              for($j=0; $j<mysqli_num_rows($result3); $j++){
                $row2 = mysqli_fetch_array($result3);

                $departments[$size] = $row2['department'];
              }
            }
            $size++;
        }
    }

    for($i=0; $i<$size; $i++){
        if($size2 == 0){
            $departments2[$size2] = $departments[$i];
            $size2++;
        }
        else{
            $check = false;
            for($j=0; $j<$size2; $j++){
                if($departments[$i] === $departments2[$j]){
                    $check = true;
                    break;
                }
            }
            if(!$check){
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
  <title>Appointment - Clinic Bootstrap Template</title>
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

  <!-- =======================================================
  * Template Name: Clinic
  * Template URL: https://bootstrapmade.com/clinic-bootstrap-template/
  * Updated: Jul 23 2025 with Bootstrap v5.3.7
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="appointment-page">

  <header id="header" class="header fixed-top">

    <div class="topbar d-flex align-items-center dark-background">
      <div class="container d-flex justify-content-center justify-content-md-between">
        <div class="contact-info d-flex align-items-center">
          <i class="bi bi-envelope d-flex align-items-center"><a
              href="mailto:contact@example.com">gmaphtechnologies@gmail.com</a></i>
          <i class="bi bi-phone d-flex align-items-center ms-4"><span>+255 760 954 889</span></i>
        </div>
        <div class="social-links d-none d-md-flex align-items-center">
          <a href="https://wa.me/255760954889" class="twitter" target="_blank"><i class="bi bi-whatsapp"></i></a>
          <a href="https://t.me/gmaph001" class="telegram" target="_blank"><i class="bi bi-telegram"></i></a>
          <a href="https://instagram.com/gmaph__001" class="instagram" target="_blank"><i class="bi bi-instagram"></i></a>
          <a href="https://threads.com/@gmaph__001" class="threads" target="_blank"><i class="bi bi-threads-fill"></i></a>
        </div>
      </div>
    </div><!-- End Top Bar -->

    <div class="branding d-flex align-items-cente">

      <div class="container position-relative d-flex align-items-center justify-content-between">
        <a href="index.html" class="logo d-flex align-items-center">
          <!-- Uncomment the line below if you also wish to use an image logo -->
          <!-- <img src="assets/img/logo.webp" alt=""> -->
          <h1 class="sitename">Gmaph Hospital</h1>
        </a>

        <nav id="navmenu" class="navmenu">
          <ul>
            <li><a href="index.html">Home</a></li>
            <li><a href="about.html">About</a></li>
            <li><a href="departments.html">Departments</a></li>
            <li><a href="services.html">Services</a></li>
            <li><a href="doctors.html">Doctors</a></li>
            <li class="dropdown"><a href="#" class="active"><span>More Pages</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
            <ul>
              <li><a href="department-details.html">Department Details</a></li>
              <li><a href="service-details.html">Service Details</a></li>
              <li><a href="appointment.php" class="active">Appointment</a></li>
              <li><a href="testimonials.html">Testimonials</a></li>
              <li><a href="faq.html">Frequently Asked Questions</a></li>
              <li><a href="gallery.html">Gallery</a></li>
              <li><a href="terms.html">Terms</a></li>
              <li><a href="privacy.html">Privacy</a></li>
            </ul>
            </li>
            <li><a href="contact.html">Contact</a></li>
            <li><a href="login.php">Login</a></li>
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
              <h1 class="heading-title">Book an Appointment</h1>
              <p class="mb-0">
                Easily schedule your medical consultation with our experienced specialists. Select your department, choose a preferred date, and take the first step toward better health today.
              </p>
            </div>
          </div>
        </div>
      </div>
      <nav class="breadcrumbs">
        <div class="container">
          <ol>
            <li><a href="index.html">Home</a></li>
            <li class="current">Appointment</li>
          </ol>
        </div>
      </nav>
    </div><!-- End Page Title -->

    <!-- Appointmnet Section -->
    <section id="appointmnet" class="appointmnet section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row">
          <div class="col-lg-8 mx-auto">
            <div class="booking-wrapper">
              <div class="booking-header text-center" data-aos="fade-up" data-aos-delay="200">
                <h2>Schedule Your Appointment</h2>
                <p>Book your medical appointment in just a few simple steps. Our experienced healthcare professionals
                  are ready to provide you with the best care possible.</p>
              </div>

              <div class="booking-steps" data-aos="fade-up" data-aos-delay="300">
                <div class="step">
                  <div class="step-icon">
                    <i class="bi bi-calendar-check"></i>
                  </div>
                  <div class="step-content">
                    <h4>Select Service</h4>
                    <p>Choose the medical service you need</p>
                  </div>
                </div>
                <div class="step">
                  <div class="step-icon">
                    <i class="bi bi-clock"></i>
                  </div>
                  <div class="step-content">
                    <h4>Pick Date &amp; Time</h4>
                    <p>Select your preferred appointment slot</p>
                  </div>
                </div>
                <div class="step">
                  <div class="step-icon">
                    <i class="bi bi-person-check"></i>
                  </div>
                  <div class="step-content">
                    <h4>Confirm Details</h4>
                    <p>Provide your information and confirm</p>
                  </div>
                </div>
              </div>

              <div class="appointment-form" data-aos="fade-up" data-aos-delay="400">
                <form action="book-appointment.php" method="post" class="php-email-form">
                  <div class="row gy-4">
                    <div class="col-md-6">
                      <input type="text" name="firstname" class="form-control" placeholder="First Name" required="">
                    </div>
                    <div class="col-md-6">
                      <input type="text" name="secondname" class="form-control" placeholder="Second Name" required="">
                    </div>
                    <div class="col-md-6">
                      <input type="text" name="lastname" class="form-control" placeholder="Last Name" required="">
                    </div>
                    <div class="col-md-6">
                      <input type="email" name="email" class="form-control" placeholder="Email: example@email.com" required="">
                    </div>
                    <div class="col-md-6">
                      <input type="tel" name="phone" class="form-control" id="regPhone" placeholder="Phone: 07XXXXXXXX" required="" onkeyup="checkPhoneNumber()">
                      <p class="alert" id="phoneAlert" style="display: none; color: red; font-size: 08pt;"></p>
                    </div>
                    <div class="col-md-6">
                      <select name="department" class="form-select" required="">
                        <option value="">Select Department</option>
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
                    <div class="col-md-6">
                      <input type="date" name="date" id="choice" class="form-control" required="" onchange="checkdate()">
                      <p class="alert" id="datealert" style="display: none; color: red; font-size: 08pt;"></p>
                    </div>
                    <div class="col-12">
                      <textarea name="address" class="form-control" rows="4"
                        placeholder="Enter your address..."></textarea>
                    </div>
                    <div class="col-12">
                      <button type="submit" name="submit" onclick="checkInputs()" class="btn-book">Book Appointment Now</button>
                    </div>
                  </div>
                </form>
              </div>

              <div class="emergency-info" data-aos="fade-up" data-aos-delay="500">
                <p><i class="bi bi-exclamation-triangle"></i> For medical emergencies, please call <strong>911</strong>
                  or go to the nearest emergency room.</p>
              </div>

            </div>
          </div>
        </div>

      </div>

    </section><!-- /Appointmnet Section -->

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
  <!-- <script src="assets/vendor/php-email-form/validate.js"></script> -->
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>
  <script>
    function checkdate(){
      let choice = document.getElementById("choice").value;
      let tar = new Date();

      let year = tar.getFullYear().toString();
      let month = tar.getMonth();
      month++;
      if(month<10){
          month = "0"+month;
      }
      month.toString();
      let day = tar.getDate();
      if(day<10){
          day = "0"+day;
      }
      day.toString();

      let today = year+month+day;

      let tarehe = parseInt(today, 10);

      let theday = ""

      for(let i=0; i<choice.length; i++){
          if(choice[i] === "-"){
              continue;
          }
          else{
              theday += choice[i]
          }
      }

      theday = parseInt(theday, 10);

      let result = theday - today;

      if(result>=0){
          document.getElementById("datealert").innerHTML = ""
          document.getElementById("datealert").style.display = "none";
          return true;
      }
      else{
          document.getElementById("datealert").innerHTML = "Invalid Date"
          document.getElementById("datealert").style.display = "block";
          return false;
      }
    }

    function checkPhoneNumber(){
      let numbfield = document.getElementById("regPhone");
      let numb = document.getElementById("regPhone").value;
      let phonealert = document.getElementById("phoneAlert");
      let size = numb.length;
      if(!isNaN(numb)){
        if(size == 10){
          valid = true;
          for(let i=0; i<10; i++){
            if(isNaN(numb[i])){
              valid = false;
              break;
            }
          }
          if(valid){
              phonealert.style.display = "none";
              console.log(size);
              return true;
          }       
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
    }

    function checkInputs(){
      if(!checkdate()){
        event.preventDefault();
        alert("Invalid Date");
      }
      if(!checkPhoneNumber()){
        event.preventDefault();
        alert("Invalid Phone Number!");
      }
    }
  </script>

</body>

</html>