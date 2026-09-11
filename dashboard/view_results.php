<?php
    session_start();
    ini_set('display_errors', 1);
    ini_set('display_start_up_errors', 1);
    error_reporting(E_ALL);

    require_once "check2.php";
    require_once "timer.php";
    require_once "connection.php";
    require_once "classes/Crypto.php";

    $connection = new Link();
    $crypto = new Crypto();
    $db = $connection->connect();

    $userkey = $_SESSION['userkey'];
    $token = $_SESSION['ses_token'];
    $key = $_GET['key'];

    $test_ID = [];
    $tester = [];
    $svc_name = [];
    $test = [];
    $svc_price = [];
    $svc_key = [];
    $test_results = [];
    $test_units = [];
    $test_date = [];
    $test_time = [];
    $test_key = [];
    $size = 0;

    $service = [];
    $service_key = [];
    $billkey = [];
    $exist = [];
    $size2 = 0;

    $query = "SELECT * FROM admin";
    $result = mysqli_query($db, $query);

    if(mysqli_num_rows($result)>0){
      for($i=0; $i<mysqli_num_rows($result); $i++){
        $row = mysqli_fetch_array($result);

        if($row['admin_key'] == $userkey && $row['admin_token'] === $token){
          $username = $row['username'];
          $photo = $row['photo'];
          $role = $row['role'];
          $status2 = $row['status'];
        }
      }
    }

    $query2 = "SELECT * FROM medical_tests";
    $result2 = mysqli_query($db, $query2);

    if(mysqli_num_rows($result2)>0){
        for($i=0; $i<mysqli_num_rows($result2); $i++){
            $row = mysqli_fetch_array($result2);

            if($key === $row['patient_key']){
                $test_ID[$size] = $row['test_ID'];
                $admin_key = $row['admin_key'];

                $query3 = "SELECT * FROM admin WHERE admin_key = '$admin_key'";
                $result3 = mysqli_query($db, $query3);

                if($result3){
                    for($j=0; $j<mysqli_num_rows($result3); $j++){
                        $row2 = mysqli_fetch_array($result3);

                        $tester[$size] = $row2['firstname']." ".$row2['secondname']." ".$row2['lastname'];
                    }
                }

                $svc_key[$size] = $row['service_key'];

                $query4 = "SELECT * FROM services WHERE service_key = '$svc_key[$size]'";
                $result4 = mysqli_query($db, $query4);

                if($result4){
                    for($j=0; $j<mysqli_num_rows($result4); $j++){
                        $row3 = mysqli_fetch_array($result4);

                        $svc_name[$size] = $row3['service_name'];
                        $svc_price[$size] = $row3['service_price'];
                    }
                }

                $test[$size] = $crypto->decrypt($row['test']);
                $test_results[$size] = $crypto->decrypt($row['result']);
                $test_units[$size] = $row['unit'];
                if($test_units[$size] !== "NILL"){
                  $test_units[$size] = $crypto->decrypt($test_units[$size]);
                }
                $test_date[$size] = $row['test_date'];
                $test_time[$size] = $row['test_time'];
                $test_key[$size] = $row['test_key'];
                $size++;
            }
        }
    }

    $patient_name = "none";

    $query5 = "SELECT * FROM patients WHERE patient_key = '$key'";
    $result5 = mysqli_query($db, $query5);

    if($result5){
        for($i=0; $i<mysqli_num_rows($result5); $i++){
            $row = mysqli_fetch_array($result5);

            $patient_name = $row['firstname']." ".$row['secondname']." ".$row['lastname'];
        }
    }

    $query6 = "SELECT * FROM patient_history";
    $result6 = mysqli_query($db, $query6);

    if($result6){
        for($i=0; $i<mysqli_num_rows($result6); $i++){
            $row = mysqli_fetch_array($result6);

            if($key == $row['patient_key'] && $row['status'] === "fulfilled"){
                $svcs_nm = $row['command'];
                
                $query7 = "SELECT * FROM services";
                $result7 = mysqli_query($db, $query7);

                if($result7){
                    for($j=0; $j<mysqli_num_rows($result7); $j++){
                        $row2 = mysqli_fetch_array($result7);
                        
                        if($svcs_nm === $row2['service_name']){
                            $key2 = $row2['dept_key'];

                            $query8 = "SELECT * FROM departments WHERE dept_key = '$key2'";
                            $result8 = mysqli_query($db, $query8);

                            if($result8){
                                for($k=0; $k<mysqli_num_rows($result8); $k++){
                                    $row3 = mysqli_fetch_array($result8);

                                    if($row3['dept_name'] === "Laboratory"){
                                        $service[$size2] = $row2['service_name'];
                                        $service_key[$size2] = $row2['service_key'];
                                        $billkey[$size2] = $row['bill_key'];
                                        $size2++;
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
    }
    

    if($status2 === "Approved"){
      if($role !== "Laboratory" && $role !== "Doctor"){
        header("location: dashboard2.php");
      }
    }
    else{
      header("location: bridge.php");
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="adminHMD professional admin dashboard template">
  <title>GMH | Departments</title>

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
        <?php echo "<a class='nav-link' href='bridge2.php?key=$key' aria-current='page'>";?>
          <span class="nav-icon"><i class="bi bi-speedometer2" aria-hidden="true"></i></span>
          <span class="nav-text">Dashboard</span>
        </a>
        <?php echo "<a class='nav-link active' href='view_results.php?key=$key' aria-current='page'>";?>
          <span class="nav-icon"><i class="bi bi-house" aria-hidden="true"></i></span>
          <span class="nav-text">Tests & Results</span>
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
                <h1 class="h3 mb-1">Tests for <?php echo $patient_name;?></h1>
                <p class="text-muted mb-0">Welcome <?php echo $role ?></p>
              </div>
            </div>
          </div>
            <?php
                if($role === "Laboratory"){
                    for($j=$size2-1; $j>=0; $j--){
            ?>
          <section class="panel mt-3">
            <div class="panel-header">
              <div>
                <h2 class="h5 mb-1 section-title"><i class="bi bi-people" aria-hidden="true"></i><span>Tests for <?php echo $service[$j];?></span></h2>
              </div>
              <?php
                        echo 
                            "
                                <a class='btn btn-primary btn-sm' href='add_test.php?key=$key&&svc=$service_key[$j]&&cmd=$billkey[$j]'>
                                    <i class='bi bi-house' aria-hidden='true'></i> Add Test
                                </a>
                            ";
                    
                ?>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Test ID</th>
                            <th scope="col">Medical Officer</th>
                            <th scope="col">Service</th>
                            <th scope="col">Service Price</th>
                            <th scope="col">Test</th>
                            <th scope="col">Test Results</th>
                            <th scope="col">Test Units</th>
                            <th scope="col">Test Date</th>
                            <th scope="col">Test Time</th>
                            <th scope="col" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>

                    <?php
                        if($size>0){
                            for($i=$size-1; $i>=0; $i--){
                                if($svc_key[$i] == $service_key[$j]){
                                    echo 
                                        "
                                            <tr>
                                                <td>$test_ID[$i]</td>
                                                <td>$tester[$i]</td>
                                                <td>$svc_name[$i]</td>
                                                <td>$svc_price[$i]</td>
                                                <td>$test[$i]</td>
                                                <td>$test_results[$i]</td>
                                                <td>$test_units[$i]</td>
                                                <td>$test_date[$i]</td>
                                                <td>$test_time[$i]</td>
                                                <td class='text-center'><a class='btn btn-light btn-sm' href='service-details.php?key=$test_key[$i]&&dept=$key'>Update</a></td>
                                            </tr>
                                        ";
                                }
                            }
                        }
                        else{
                          echo 
                              "
                                <tr>
                                  <td colspan='10' style='text-align: center;'>There are no any tests for the patient yet!</td>
                                </tr>
                              ";
                        }
                    ?>
                    
                    </tbody>
                </table>
            </div>
        </section>
        <?php
                    }
                }
                else if($role === "Doctor"){
                    for($j=$size2-1; $j>=0; $j--){
        ?>
        <section class="panel mt-3">
            <div class="panel-header">
              <div>
                <h2 class="h5 mb-1 section-title"><i class="bi bi-people" aria-hidden="true"></i><span>Tests for <?php echo $service[$j];?></span></h2>
              </div>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Test ID</th>
                            <th scope="col">Medical Officer</th>
                            <th scope="col">Service</th>
                            <th scope="col">Service Price</th>
                            <th scope="col">Test</th>
                            <th scope="col">Test Results</th>
                            <th scope="col">Test Units</th>
                            <th scope="col">Test Date</th>
                            <th scope="col">Test Time</th>
                            <th scope="col" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>

                    <?php
                        if($size>0){
                            for($i=$size-1; $i>=0; $i--){
                                if($svc_key[$i] === $service_key[$j]){
                                    echo 
                                        "
                                            <tr>
                                                <td>$test_ID[$i]</td>
                                                <td>$tester[$i]</td>
                                                <td>$svc_name[$i]</td>
                                                <td>$svc_price[$i]</td>
                                                <td>$test[$i]</td>
                                                <td>$test_results[$i]</td>
                                                <td>$test_units[$i]</td>
                                                <td>$test_date[$i]</td>
                                                <td>$test_time[$i]</td>
                                                <td class='text-center'>None</td>
                                            </tr>
                                        ";
                                }
                            }
                        }
                        else{
                          echo 
                              "
                                <tr>
                                  <td colspan='10' style='text-align: center;'>There are no any tests for the patient yet!</td>
                                </tr>
                              ";
                        }
                    ?>
                    
                    </tbody>
                </table>
            </div>
        </section>
        <?php 
                }
            }
        ?>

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
