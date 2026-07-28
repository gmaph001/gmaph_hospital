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

    $patient_ID = [];
    $firstname = [];
    $secondname = [];
    $lastname = [];
    $gender = [];
    $emergency = [];
    $phone = [];
    $birthdate = [];
    $address = [];
    $height = [];
    $weight = [];
    $blood_pressure = [];
    $patient_status = [];
    $date_attended = [];
    $time_attended = [];
    $patient_key = [];
    $bill_status = [];
    $size = 0;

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

    $query2 = "SELECT * FROM patients";
    $result2 = mysqli_query($db, $query2);

    if(mysqli_num_rows($result2)>0){
        for($i=0; $i<mysqli_num_rows($result2); $i++){
            $row = mysqli_fetch_array($result2);

            $patient_ID[$size] = $row['patient_ID'];
            $firstname[$size] = $row['firstname'];
            $secondname[$size] = $row['secondname'];
            $lastname[$size] = $row['lastname'];
            $gender[$size] = $row['gender'];
            $phone[$size] = $row['phone'];
            $emergency[$size] = $row['emergency_contact'];
            $birthdate[$size] = $row['birthdate'];
            $address[$size] = $row['address'];
            $weight[$size] = $row['weight'];
            $height[$size] = $row['height'];
            $blood_pressure[$size] = $row['blood_pressure'];
            $date_attended[$size] = $row['date_attended'];
            $time_attended[$size] = $row['time_attended'];
            $patient_key[$size] = $row['patient_key'];

            $query3 = "SELECT * FROM patient_history";
            $result3 = mysqli_query($db, $query3);

            if($result3){
                for($j=0; $j<mysqli_num_rows($result3); $j++){
                    $row2 = mysqli_fetch_array($result3);

                    if($patient_key[$size] === $row2['patient_key']){
                        $patient_status[$size] = $row2['status'];
                        $bill_key = $row2['bill_key'];
                    }
                }
            }

            $query4 = "SELECT * FROM billing WHERE bill_key = '$bill_key'";
            $result4 = mysqli_query($db, $query4);

            if($result4){
                for($j=0; $j<mysqli_num_rows($result4); $j++){
                    $row3 = mysqli_fetch_array($result4);

                    if($bill_key === $row3['bill_key']){
                        $bill_status[$size] = $row3['bill_status'];
                    }
                }
            }

            $size++;
        }
    }

    if($status !== "Approved"){
      header("location: bridge.php");
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="adminHMD professional admin dashboard template">
  <title>GMH | Dashboard</title>

  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/vendors/bootstrap-icons/bootstrap-icons.css">
  <link rel="stylesheet" href="assets/css/style.css">

  <link href="../media/icons/logo2.svg" rel="icon" type="image/png">
  <link href="../media/icons/logo2.svg" rel="apple-touch-icon">
</head>

<body>
  <div class="admin-shell">
    <div class="sidebar-backdrop" data-sidebar-close></div>

    <aside class="admin-sidebar" id="adminSidebar" aria-label="Main navigation">
      <div class="sidebar-header">
        <a class="brand-mark" href="dashboard.php" aria-label="adminHMD dashboard">
          <span class="brand-icon"><img src="../media/icons/logo2.svg" class="bi bi-grid-1x2-fill" aria-hidden="true"></i></span>
          <span class="brand-copy">
            <span class="brand-title">Gmaph Hospital</span>
          </span>
        </a>
      </div>

      <nav class="sidebar-nav">
        <a class="nav-link active" href="dashboard2.php" aria-current="page">
          <span class="nav-icon"><i class="bi bi-speedometer2" aria-hidden="true"></i></span>
          <span class="nav-text">Dashboard</span>
        </a>
        <?php
          if($role === "Cashier"){
            echo 
                "
                  <a class='nav-link' href='bills.php'>
                    <span class='nav-icon'><i class='bi bi-person-plus' aria-hidden='true'></i></span>
                    <span class='nav-text'>Bills</span>
                  </a>
                ";
          }
          else if($role === "Receptionist"){
            echo 
                "
                  <a class='nav-link' href='patients.php'>
                    <span class='nav-icon'><i class='bi bi-people' aria-hidden='true'></i></span>
                    <span class='nav-text'>Patients</span>
                  </a>
                  <a class='nav-link' href='appointments.php'>
                    <span class='nav-icon'><i class='bi bi-people' aria-hidden='true'></i></span>
                    <span class='nav-text'>Appointments</span>
                  </a>
                  <a class='nav-link' href='commands.php'>
                    <span class='nav-icon'><i class='bi bi-person-plus' aria-hidden='true'></i></span>
                    <span class='nav-text'>Commands</span>
                  </a>
                ";
          }
          else{
            echo 
                "
                  <a class='nav-link' href='patients.php'>
                    <span class='nav-icon'><i class='bi bi-people' aria-hidden='true'></i></span>
                    <span class='nav-text'>Patients</span>
                  </a>
                  <a class='nav-link' href='commands.php'>
                    <span class='nav-icon'><i class='bi bi-person-plus' aria-hidden='true'></i></span>
                    <span class='nav-text'>Commands</span>
                  </a>
                ";
          }
        ?>
        <a class="nav-link" href="profile.php">
          <span class="nav-icon"><i class="bi bi-person-badge" aria-hidden="true"></i></span>
          <span class="nav-text">Profile</span>
        </a>
        </a>
      </nav>

      <div class="sidebar-user">
        <?php 
          echo 
            "
              <img class='avatar-img avatar-md sidebar-user-avatar' src='../$photo' alt='profile'>
              <strong> $username</strong>
            ";
        ?>
        <small>Active Workspace</small>
      </div>

      <div class="sidebar-footer">
        <span class="status-dot"></span>
        <span class="sidebar-footer-text">System running smoothly</span>
      </div>
    </aside>

    <div class="admin-main">
      <nav class="navbar admin-navbar navbar-expand bg-white">
        <div class="container-fluid px-3 px-lg-4">
          <button class="sidebar-toggle" type="button" data-sidebar-toggle aria-controls="adminSidebar" aria-expanded="true" aria-label="Toggle sidebar">
            <span></span>
            <span></span>
            <span></span>
          </button>

          <form class="d-none d-md-flex ms-3 flex-grow-1" role="search">
            <input class="form-control search-input" type="search" placeholder="Search users, orders, reports" aria-label="Search">
          </form>

          <div class="navbar-actions ms-auto">
            <button class="icon-button theme-toggle" type="button" data-theme-toggle aria-label="Switch color theme" title="Switch color theme">
              <i class="bi bi-moon-stars" data-theme-icon aria-hidden="true"></i>
            </button>

            <div class="dropdown">
              <button class="profile-button dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <?php 
                  echo 
                      "
                        <img class='avatar-img avatar-sm' src='../$photo' alt='profile'>
                        <span class='profile-name d-none d-sm-inline'>$username</span>
                      ";
                ?>
              </button>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="logout.php">Sign out</a></li>
              </ul>
            </div>
          </div>
        </div>
      </nav>

      <main class="dashboard-content">
        <div class="container-fluid px-3 px-lg-4 py-4">
          <div class="page-heading">
            <div class="page-heading-copy">
              <span class="page-icon"><i class="bi bi-speedometer2" aria-hidden="true"></i></span>
              <div>
                <p class="eyebrow mb-1">Overview</p>
                <h1 class="h3 mb-1">Dashboard</h1>
                <p class="text-muted mb-0">Welcome <?php echo $role ?></p>
              </div>
            </div>
          </div>

          <section class="row g-3 mt-1" aria-label="Dashboard metrics">
            <div class="col-12 col-sm-6 col-xl-3">
              <article class="metric-card metric-primary">
                <div class="metric-top">
                  <span class="metric-label">Revenue</span>
                  <span class="metric-icon"><i class="bi bi-currency-dollar" aria-hidden="true"></i></span>
                </div>
                <div class="metric-value">$48,240</div>
                <div class="metric-meta">
                  <span class="text-success">+12.5%</span>
                  <span>from last month</span>
                </div>
              </article>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
              <article class="metric-card metric-success">
                <div class="metric-top">
                  <span class="metric-label">Orders</span>
                  <span class="metric-icon"><i class="bi bi-bag-check" aria-hidden="true"></i></span>
                </div>
                <div class="metric-value">1,284</div>
                <div class="metric-meta">
                  <span class="text-success">+8.2%</span>
                  <span>new orders</span>
                </div>
              </article>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
              <article class="metric-card metric-warning">
                <div class="metric-top">
                  <span class="metric-label">Customers</span>
                  <span class="metric-icon"><i class="bi bi-people" aria-hidden="true"></i></span>
                </div>
                <div class="metric-value">8,742</div>
                <div class="metric-meta">
                  <span class="text-success">+5.1%</span>
                  <span>active users</span>
                </div>
              </article>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
              <article class="metric-card metric-danger">
                <div class="metric-top">
                  <span class="metric-label">Tickets</span>
                  <span class="metric-icon"><i class="bi bi-life-preserver" aria-hidden="true"></i></span>
                </div>
                <div class="metric-value">36</div>
                <div class="metric-meta">
                  <span class="text-danger">3 urgent</span>
                  <span>need review</span>
                </div>
              </article>
            </div>
          </section>

          <section class="panel mt-3">
            <div class="panel-header">
              <div>
                <h2 class="h5 mb-1 section-title"><i class="bi bi-people" aria-hidden="true"></i><span>Recent Patients</span></h2>
                <p class="text-muted mb-0">Latest patients admitted to the hospital.</p>
              </div>
              <a class="btn btn-outline-secondary btn-sm" href="patients.php">Manage Patients</a>
            </div>
            <div class="table-responsive">
              <?php
                if($role === "Receptionist" || $role === "Cashier"){
              ?>
              <table class='table align-middle mb-0'>
                <thead>
                    <tr>
                        <th scope='col'>PATIENT'S ID</th>
                        <th scope='col'>FIRST NAME</th>
                        <th scope='col'>SECOND NAME</th>
                        <th scope='col'>LAST NAME</th>
                        <th scope='col'>GENDER</th>
                        <th scope='col'>PHONE</th>
                        <th scope='col'>EMERGENCY</th>
                        <th scope='col'>BIRTH DATE</th>
                        <th scope='col'>ADDRESS</th>
                        <th scope='col'>DATE ADMITTED</th>
                        <th scope='col'>TIME ADMITTED</th>
                        <th scope='col'>PATIENT STATUS</th>
                        <th scope='col'>ACTION</th>
                        <th scope='col'>BILL STATUS</th>
                    </tr>
                </thead>
                <tbody>

                    <?php
                        if($size>0){
                            if($size<5){
                                for($i=$size-1; $i>=0; $i--){
                                    echo 
                                        "
                                            <tr>
                                                <td>$patient_ID[$i]</td>
                                                <td>$firstname[$i]</td>
                                                <td>$secondname[$i]</td>
                                                <td>$lastname[$i]</td>
                                                <td>$gender[$i]</td>
                                                <td>$phone[$i]</td>
                                                <td>$emergency[$i]</td>
                                                <td>$birthdate[$i]</td>
                                                <td>$address[$i]</td>
                                                <td>$date_attended[$i]</td>
                                                <td>$time_attended[$i]</td>
                                        ";
                                    if($patient_status[$i] === "fulfilled"){
                                        echo 
                                            "
                                                    <td><span class='badge text-bg-success'>Attended</span></td>
                                                    <td>Admitted</td>
                                            ";
                                    }
                                    else{
                                        echo 
                                            "
                                                  <td><span class='badge text-bg-warning'>Not Attended</span></td>
                                                  <td>Waiting Admission</td>
                                            ";
                                    }
                                    if($bill_status[$i] === "paid"){
                                      echo 
                                          "
                                                  <td><span class='badge text-bg-success'>$bill_status[$i]</span></td>
                                              </tr>
                                          ";
                                    }
                                    else{
                                      echo 
                                          "
                                                  <td><span class='badge text-bg-warning'>$bill_status[$i]</span></td>
                                              </tr>
                                          ";
                                    }
                                }
                            }
                            else{
                                for($i=$size-1; $i>=$size-5; $i--){
                                    echo 
                                        "
                                            <tr>
                                                <td>$patient_ID[$i]</td>
                                                <td>$firstname[$i]</td>
                                                <td>$secondname[$i]</td>
                                                <td>$lastname[$i]</td>
                                                <td>$gender[$i]</td>
                                                <td>$phone[$i]</td>
                                                <td>$emergency[$i]</td>
                                                <td>$birthdate[$i]</td>
                                                <td>$address[$i]</td>
                                                <td>$date_attended[$i]</td>
                                                <td>$time_attended[$i]</td>
                                        ";
                                    if($patient_status[$i] === "fulfilled"){
                                        echo 
                                            "
                                                    <td><span class='badge text-bg-success'>Attended</span></td>
                                                    <td>Admitted</td>
                                            ";
                                    }
                                    else{
                                        echo 
                                            "
                                                  <td><span class='badge text-bg-warning'>Not Attended</span></td>
                                                  <td>Waiting Admission</td>
                                            ";
                                    }
                                    if($bill_status[$i] === "paid"){
                                      echo 
                                          "
                                                  <td><span class='badge text-bg-success'>$bill_status[$i]</span></td>
                                              </tr>
                                          ";
                                    }
                                    else{
                                      echo 
                                          "
                                                  <td><span class='badge text-bg-warning'>$bill_status[$i]</span></td>
                                              </tr>
                                          ";
                                    }
                                }
                            }
                        }
                        else{
                            echo 
                                "
                                    <tr>
                                        <td style='text-align:center;' colspan='13'>No Patient Admitted yet</td>
                                    </tr>
                                ";
                        }
                    ?>
                
                </tbody>
              </table>
              <?php
                }
                else{
              ?>
              <table class='table align-middle mb-0'>
                <thead>
                    <tr>
                        <th scope='col'>PATIENT'S ID</th>
                        <th scope='col'>FIRST NAME</th>
                        <th scope='col'>SECOND NAME</th>
                        <th scope='col'>LAST NAME</th>
                        <th scope='col'>GENDER</th>
                        <th scope='col'>PHONE</th>
                        <th scope='col'>EMERGENCY</th>
                        <th scope='col'>BIRTH DATE</th>
                        <th scope='col'>ADDRESS</th>
                        <th scope='col'>WEIGHT</th>
                        <th scope='col'>HEIGHT</th>
                        <th scope='col'>BLOOD PRESSURE (mmHg)</th>
                        <th scope='col'>DATE ADMITTED</th>
                        <th scope='col'>TIME ADMITTED</th>
                        <th scope='col'>PATIENT STATUS</th>
                        <th scope='col'>ACTION</th>
                        <th scope='col'>BILL STATUS</th>
                    </tr>
                </thead>
                <tbody>

                    <?php
                        if($size>0){
                            if($size<5){
                                for($i=$size-1; $i>=0; $i--){
                                    echo 
                                        "
                                            <tr>
                                                <td>$patient_ID[$i]</td>
                                                <td>$firstname[$i]</td>
                                                <td>$secondname[$i]</td>
                                                <td>$lastname[$i]</td>
                                                <td>$gender[$i]</td>
                                                <td>$phone[$i]</td>
                                                <td>$emergency[$i]</td>
                                                <td>$birthdate[$i]</td>
                                                <td>$address[$i]</td>
                                                <td>$weight[$i]</td>
                                                <td>$height[$i]</td>
                                                <td>$blood_pressure[$i]</td>
                                                <td>$date_attended[$i]</td>
                                                <td>$time_attended[$i]</td>
                                        ";
                                    if($patient_status[$i] === "fulfilled"){
                                        echo 
                                            "
                                                    <td><span class='badge text-bg-success'>Attended</span></td>
                                                    <td>Admitted</td>
                                            ";
                                    }
                                    else{
                                        echo 
                                            "
                                                  <td><span class='badge text-bg-warning'>Not Attended</span></td>
                                                  <td>Waiting Admission</td>
                                            ";
                                    }
                                    if($bill_status[$i] === "paid"){
                                      echo 
                                          "
                                                  <td><span class='badge text-bg-success'>$bill_status[$i]</span></td>
                                              </tr>
                                          ";
                                    }
                                    else{
                                      echo 
                                          "
                                                  <td><span class='badge text-bg-warning'>$bill_status[$i]</span></td>
                                              </tr>
                                          ";
                                    }
                                }
                            }
                            else{
                                for($i=$size-1; $i>=$size-5; $i--){
                                    echo 
                                        "
                                            <tr>
                                                <td>$patient_ID[$i]</td>
                                                <td>$firstname[$i]</td>
                                                <td>$secondname[$i]</td>
                                                <td>$lastname[$i]</td>
                                                <td>$gender[$i]</td>
                                                <td>$phone[$i]</td>
                                                <td>$emergency[$i]</td>
                                                <td>$birthdate[$i]</td>
                                                <td>$address[$i]</td>
                                                <td>$weight[$i]</td>
                                                <td>$height[$i]</td>
                                                <td>$blood_pressure[$i]</td>
                                                <td>$date_attended[$i]</td>
                                                <td>$time_attended[$i]</td>
                                        ";
                                    if($patient_status[$i] === "fulfilled"){
                                        echo 
                                            "
                                                    <td><span class='badge text-bg-success'>Attended</span></td>
                                                    <td>Admitted</td>
                                            ";
                                    }
                                    else{
                                        echo 
                                            "
                                                  <td><span class='badge text-bg-warning'>Not Attended</span></td>
                                                  <td>Waiting Admission</td>
                                            ";
                                    }
                                    if($bill_status[$i] === "paid"){
                                      echo 
                                          "
                                                  <td><span class='badge text-bg-success'>$bill_status[$i]</span></td>
                                              </tr>
                                          ";
                                    }
                                    else{
                                      echo 
                                          "
                                                  <td><span class='badge text-bg-warning'>$bill_status[$i]</span></td>
                                              </tr>
                                          ";
                                    }
                                }
                            }
                        }
                        else{
                            echo 
                                "
                                    <tr>
                                        <td style='text-align:center;' colspan='13'>No Patient Admitted yet</td>
                                    </tr>
                                ";
                        }
                    ?>
                
                </tbody>
              </table>
              <?php
                }
              ?>
            </div>
          </section>
        </div>
      </main>

      <footer class="admin-footer">
        <div class="container-fluid px-3 px-lg-4">
          <?php
              $year = Date('Y');

              echo
                "
                  <span>&copy; Copyright $year Gmaph Hospital.</span>
                ";
          ?>
        </div>
      </footer>
    </div>
  </div>

  <script src="assets/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/main.js"></script>
</body>
</html>