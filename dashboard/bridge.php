<?php
    session_start();
    ini_set('display_errors', 1);
    ini_set('display_start_up_errors', 1);
    error_reporting(E_ALL);

    require_once "connection.php";
    require_once "check.php";
    require_once "timer.php";

    $userkey = $_SESSION['userkey'];
    $token = $_SESSION['ses_token'];

    $message = "";

    $connect = new Link();
    $db = $connect->connect();

    $query = "SELECT * FROM admin";
    $result = mysqli_query($db, $query);

    if(mysqli_num_rows($result)){
        for($i=0; $i<mysqli_num_rows($result); $i++){
            $row = mysqli_fetch_array($result);

            if($row['admin_key'] == $userkey && $row['admin_token'] === $token){
                $status = $row['status'];
                $role = $row['role'];
            }
        }
    }

    if($status === "Approved"){
      if($role === "Director"){
        header("location: dashboard.php");
      }
      else{
        header("location: dashboard2.php");
      }
    }
    else{
        $message = $status;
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
      <a href="index.html" class="sitename">Gmaph Hospital</a>
    </div>

    <!-- Error Status Card -->
    <div class="status-card">

      <!-- Card Header -->
      <div class="status-card-header">
        <div class="status-icon-wrapper status-icon-danger" id="statusIcon">
          <i class="bi bi-exclamation-triangle-fill"></i>
        </div>
        <h2 class="status-card-title" id="statusTitle">Message</h2>
      </div>

      <!-- Card Body -->
      <div class="status-card-body">

        <!-- Error Meta Details Box -->
        <div class="error-details-box border-danger" id="errorMetaBox">
          <p style="text-align: center;">
            <?php
                   
                echo 
                    "
                        Your account is currently <b>$status</b>.<br>
                        You currently have no privileges to continue into the system.<br>
                        Please wait for approval!
                    ";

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