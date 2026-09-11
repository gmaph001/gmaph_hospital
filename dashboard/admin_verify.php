<?php
    session_start();
    ini_set('display_errors', 1);
    ini_set('display_start_up_errors', 1);
    error_reporting(E_ALL);

    require_once "check.php";
    require_once "timer.php";
    require_once "connection.php";

    $connection = new Link();
    $db = $connection->connect();

    $userkey = $_SESSION['userkey'];
    $token = $_SESSION['ses_token'];
    $key = $_GET['key'];

    $query = "SELECT * FROM admin";
    $result = mysqli_query($db, $query);

    if(mysqli_num_rows($result)>0){
        for($i=0; $i<mysqli_num_rows($result); $i++){
            $row = mysqli_fetch_array($result);

            if($row['admin_key'] == $userkey && $row['admin_token'] === $token){
                $username = $row['username'];
                $photo = $row['photo'];
                $role = $row['role'];
                $status = $row['status'];
            }
        }
    }

    if($status !== "Approved"){
        header("location: bridge.php");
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
  <link href="../media/icons/logo2.svg" rel="icon" type="image/png">
  <link href="../media/icons/logo2.svg" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap"
    rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="../assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="../assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="../assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="../assets/css/main.css" rel="stylesheet">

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

  </header>

  <main class="main">

    <!-- Page Title -->
    <div class="page-title">
      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1 class="heading-title">Password Verification</h1>
              <p class="mb-0">
                For security reasons you need to enter your account's password to view the tests and results of the patient.
              </p>
            </div>
          </div>
        </div>
      </div>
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
                    Verify Passsword
                  </button>
                </li>
              </ul>

              <!-- Tab Contents -->
              <div class="tab-content" id="authTabContent">

                <!-- LOGIN TAB -->
                <div class="tab-pane fade show active" id="login-pane" role="tabpanel" aria-labelledby="login-tab" tabindex="0">
                  <?php echo "<form action='update_patient.php?key=$key' method='post'>";?>

                    <div class="mb-3">
                      <div class="d-flex justify-content-between align-items-center">
                        <label for="loginPassword" class="form-label font-weight-bold">Password</label>
                      </div>
                      <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" class="form-control" id="loginPassword" placeholder="••••••••" required>
                        <button type="button" class="input-group-text password-toggle-btn" data-target="loginPassword">
                          <i class="bi bi-eye"></i>
                        </button>
                      </div>
                    </div>

                    <input type="text" name="date" style="display: none;" id="d_attend">
                    <input type="text" name="time" style="display: none;" id="t_attend">

                    <button type="submit" name="verify_view" class="auth-btn mb-3">
                      <i class="bi bi-box-arrow-in-right me-2"></i> Verify Password
                    </button>
                  </form>
                </div>

          </div>
        </div>

      </div>

    </section><!-- /Auth Section -->

  </main>

  <footer id="footer" class="footer-16 footer position-relative">

    <div class="footer-bottom">
      <div class="container">
        <div class="bottom-content" data-aos="fade-up" data-aos-delay="300">
          <div class="row align-items-center">

            <div class="col-lg-6">
              <div class="copyright">
                <p>© <span class="sitename">Gmaph Hospital</span>. All rights reserved.</p>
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
  <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/vendor/php-email-form/validate.js"></script>
  <script src="../assets/vendor/aos/aos.js"></script>
  <script src="../assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="../assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="../assets/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Main JS File -->
  <script src="../assets/js/main.js"></script>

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
    })

      function checkInputs(){
        if(!checkPhoneNumber()){
            event.preventDefault();
            alert("Check your Phone Number");
        }
      }
  </script>

</body>

</html>