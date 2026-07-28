<?php
    require_once "dashboard/connection.php";

    ini_set('display_errors', 1);
    ini_set('display_start_up_errors', 1);
    error_reporting(E_ALL);

    $message = "";
    $name = "";
    $key = $_GET['key'];

    $conn = new Link();
    $db = $conn->connect();

    $query = "SELECT * FROM appointments WHERE appoint_key = '$key'";
    $result = mysqli_query($db, $query);

    if(mysqli_num_rows($result)>0){
        for($i=0; $i<mysqli_num_rows($result); $i++){
            $row = mysqli_fetch_array($result);

            $doctor = $row['doctor'];
            $date = $row['appoint_date'];
        }
    }

    $query2 = "SELECT * FROM admin WHERE admin_key = '$doctor'";
    $result2 = mysqli_query($db, $query2);

    if($result2){
        for($i=0; $i<mysqli_num_rows($result2); $i++){
            $row = mysqli_fetch_array($result2);

            $name = $row['firstname']." ".$row['lastname'];
        }
    }

    $message = "Congratulations! <br> You have successfully booked an appointment with <b>Dr. $name</b> on <b>$date</b>. <br> Thank you for choosing us!";
           
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Action Successful - Gmaph Hospital</title>
  <meta name="description" content="System success notification page for Gmaph Hospital portal.">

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
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">
  <link href="assets/css/status.css" rel="stylesheet">

  <!-- Success Helper Styles (If not already present in status.css) -->
  <style>
    .status-icon-success {
      background-color: #e8f8f5;
      color: #2ec4b6;
    }

    .error-details-box.border-success {
      border-left-color: #2ec4b6 !important;
      background-color: #f4fbf9;
    }
  </style>

</head>

<body class="status-page">

  <div class="status-wrapper">

    <!-- Hospital Branding -->
    <div class="brand-header">
      <a href="index.html" class="sitename">Gmaph Hospital</a>
    </div>

    <!-- Success Status Card -->
    <div class="status-card">

      <!-- Card Header -->
      <div class="status-card-header">
        <div class="status-icon-wrapper status-icon-success" id="statusIcon">
          <i class="bi bi-check-circle-fill"></i>
        </div>
        <h2 class="status-card-title" id="statusTitle">Success!</h2>
      </div>

      <!-- Card Body -->
      <div class="status-card-body">

        <!-- Success Details Box -->
        <div class="error-details-box border-success" id="errorMetaBox">
          <p style="text-align: center; margin-bottom: 0;">
            <?php echo $message;?>
          </p>
        </div>

        <!-- Action Buttons -->
        <div class="status-actions">
          <button type="button" class="btn-hospital-primary" id="primaryActionBtn" onclick="goBack()">
            <i class="bi bi-arrow-left me-2"></i> Go Back
          </button>
          <a href="index.html" class="btn-hospital-outline" id="secondaryActionBtn">
            <i class="bi bi-house me-2"></i> Home Page
          </a>
        </div>

      </div>

    </div><!-- End Status Card -->

    <!-- Footer Assistance Note -->
    <div class="status-footer-note">
      Need further assistance? Contact system administrator at 
      <a href="mailto:gmaphtech@gmail.com">gmaphtech@gmail.com</a> or call 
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