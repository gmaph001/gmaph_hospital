<?php
    session_start();
    ini_set('display_errors', 1);
    ini_set('display_start_up_errors', 1);
    error_reporting(E_ALL);

    require_once "classes/Patient.php";
    require_once "classes/Admin.php";
    require_once "check.php";
    require_once "timer.php";

    $message = "";
    $key = $_GET['key'];

    $patient = new Patient();

    if(isset($_POST['issue'])){
        $msg = $patient->create_Command($key);

        if($msg === "success"){
            header("location: patient-details.php?key=$key");
        }
        else{
            $message = $msg;
        }
    }
    else if(isset($_POST['update'])){
        $msg = $patient->updatePatient($key);

        if($msg === "success"){
            header("location: patient-details.php?key=$key");
        }
        else{
            $message = $msg;
        }
    }
    else if(isset($_POST['readd'])){
        $msg = $patient->readdPatient($key);

        if($msg === "success"){
            header("location: patients.php");
        }
        else{
            $message = $msg;
        }
    }
    else if(isset($_POST['results'])){
      header("location:admin_verify.php?key=$key");
    }
    else if(isset($_POST['verify_view'])){
      $admin = new Admin($key);
      $msg = $admin->view_results();

      if($msg === "success"){
        header("location: view_results.php?key=$key");
      }
      else{
        $message = $msg;
      }
    }
           
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>System Alert - Gmaph Hospital</title>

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
  <link href="../assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="../assets/css/main.css" rel="stylesheet">
  <link href="../assets/css/status.css" rel="stylesheet">

</head>

<body class="status-page">

  <div class="status-wrapper">

    <!-- Hospital Branding -->
    <div class="brand-header">
      <a href="bridge.php" class="sitename">Gmaph Hospital</a>
    </div>

    <!-- Error Status Card -->
    <div class="status-card">

      <!-- Card Header -->
      <div class="status-card-header">
        <div class="status-icon-wrapper status-icon-danger" id="statusIcon">
          <i class="bi bi-exclamation-triangle-fill"></i>
        </div>
        <h2 class="status-card-title" id="statusTitle">Error!</h2>
      </div>

      <!-- Card Body -->
      <div class="status-card-body">

        <!-- Error Meta Details Box -->
        <div class="error-details-box border-danger" id="errorMetaBox">
          <p style="text-align: center;">
            <?php
                   
                echo $message;

            ?>
          </p>
        </div>

        <!-- Action Buttons -->
        <div class="status-actions">
          <button type="button" class="btn-hospital-primary" id="primaryActionBtn" onclick="goBack()">
            <i class="bi bi-arrow-left me-2"></i> Go Back
          </button>
          <a href="../index.html" class="btn-hospital-outline" id="secondaryActionBtn">
            <i class="bi bi-house me-2"></i> Home Page
          </a>
        </div>

      </div>

    </div><!-- End Status Card -->

    <!-- Footer Emergency Note -->
    <div class="status-footer-note">
      Need immediate assistance? Contact system administrator at 
      <a href="mailto:gmaphtechnologies@gmail.com">gmaphtechnologies@gmail.com</a> or call 
      <strong>+255 760 954 889</strong>.
    </div>

  </div>

</body>

<script>
    function goBack() {
      if (window.history.length > 1) {
        window.history.back();
      } else {
        window.location.href = "login.html";
      }
    }
</script>

</html>