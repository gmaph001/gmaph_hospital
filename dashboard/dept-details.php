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

    $svc_ID = [];
    $svc_name = [];
    $svc_price = [];
    $svc_key = [];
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
          $status2 = $row['status'];
        }
      }
    }

    $query2 = "SELECT * FROM departments WHERE dept_key = '$key'";
    $result2 = mysqli_query($db, $query2);

    if(mysqli_num_rows($result2)>0){
        for($i=0; $i<mysqli_num_rows($result2); $i++){
            $row = mysqli_fetch_array($result2);

            $dept_name = $row['dept_name'];
            $dept_title = $row['dept_title'];
        }
    }

    $query3 = "SELECT * FROM services WHERE dept_key = '$key'";
    $result3 = mysqli_query($db, $query3);

    if(mysqli_num_rows($result3)>0){
        for($i=0; $i<mysqli_num_rows($result3); $i++){
            $row = mysqli_fetch_array($result3);

            $svc_ID[$size] = $row['service_ID'];
            $svc_name[$size] = $row['service_name'];
            $svc_price[$size] = $row['service_price'];
            $svc_key[$size] = $row['service_key'];

            $size++;
        }
    }

    $usernames = [];
    $names = [];
    $date_joined = [];
    $time_joined = [];
    $statuses = [];
    $admin_keys = [];
    $size2 = 0;

    $query4 = "SELECT * FROM medical_officers";
    $result4 = mysqli_query($db, $query4);

    if(mysqli_num_rows($result4)>0){
        for($i=0; $i<mysqli_num_rows($result4); $i++){
            $row = mysqli_fetch_array($result4);

            if($row['department'] === $dept_name){
                $admin_keys[$size2] = $row['admin_key'];
                $statuses[$size2] = $row['status'];

                $query5 = "SELECT * FROM admin WHERE admin_key = '$admin_keys[$size2]'";
                $result5 = mysqli_query($db, $query5);

                if($result5){
                    for($j=0; $j<mysqli_num_rows($result5); $j++){
                        $row2 = mysqli_fetch_array($result5);

                        $usernames[$size2] = $row2['username'];
                        $names[$size2] = $row2['firstname']." ".$row2['secondname']." ".$row2['lastname'];
                        $date_joined[$size2] = $row2['date_joined'];
                        $time_joined[$size2] = $row2['time_joined'];
                    }
                }

                $size2++;
            }
        }
    }

    if($status2 === "Approved"){
      if($role !== "Director"){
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
        <a class="nav-link" href="dashboard.php" aria-current="page">
          <span class="nav-icon"><i class="bi bi-speedometer2" aria-hidden="true"></i></span>
          <span class="nav-text">Dashboard</span>
        </a>
        <a class="nav-link active" href="department.php" aria-current="page">
          <span class="nav-icon"><i class="bi bi-house" aria-hidden="true"></i></span>
          <span class="nav-text">Departments</span>
        </a>
        <a class="nav-link" href="users.php">
          <span class="nav-icon"><i class="bi bi-people" aria-hidden="true"></i></span>
          <span class="nav-text">Users</span>
        </a>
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
                <h1 class="h3 mb-1"><?php echo $dept_name;?> Department</h1>
                <p class="text-muted mb-0">Welcome <?php echo $role ?></p>
              </div>
            </div>
          </div>

          <section class="panel mt-3">
            <div class="panel-header">
              <div>
                <h2 class="h5 mb-1 section-title"><i class="bi bi-people" aria-hidden="true"></i><span>Services</span></h2>
              </div>
              <?php 
                    if($role === "Director"){
                        echo 
                            "
                                <a class='btn btn-primary btn-sm' href='add_service.php?key=$key'>
                                    <i class='bi bi-house' aria-hidden='true'></i> Add Service
                                </a>
                            ";
                    }
                ?>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Service ID</th>
                            <th scope="col">Service Name</th>
                            <th scope="col">Service Price</th>
                            <th scope="col" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>

                    <?php
                        if($size>0){
                            for($i=$size-1; $i>=0; $i--){
                            echo 
                                "
                                    <tr>
                                    <td>
                                        $svc_ID[$i]
                                    </td>
                                    <td>$svc_name[$i]</td>
                                    <td>$svc_price[$i]</td>
                                    <td class='text-center'><a class='btn btn-light btn-sm' href='service-details.php?key=$svc_key[$i]&&dept=$key'>Update</a></td>
                                    </tr>
                                ";
                            }
                        }
                        else{
                          echo 
                              "
                                <tr>
                                  <td colspan='4' style='text-align: center;'>Department has no Services Available yet!</td>
                                </tr>
                              ";
                        }
                    ?>
                    
                    </tbody>
                </table>
            </div>
          </section>

            <section class="panel mt-3">
                <div class="panel-header">
                    <div>
                        <h2 class="h5 mb-1 section-title"><i class="bi bi-people" aria-hidden="true"></i><span>Members</span></h2>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Username</th>
                                <th scope="col">Full Name</th>
                                <th scope="col">Date Joined</th>
                                <th scope="col">Time Joined</th>
                                <th scope="col">Role</th>
                                <th scope="col" class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>

                        <?php
                            if($size2>0){
                                for($i=$size2-1; $i>=0; $i--){
                                echo 
                                    "
                                        <tr>
                                        <td>
                                            $usernames[$i]
                                        </td>
                                        <td>$names[$i]</td>
                                        <td>$date_joined[$i]</td>
                                        <td>$time_joined[$i]</td>
                                        <td>$statuses[$i]</td>
                                        <td class='text-center'><a class='btn btn-light btn-sm' href='user-details.php?key=$admin_keys[$i]'>View</a></td>
                                        </tr>
                                    ";
                                }
                            }
                            else{
                            echo 
                                "
                                    <tr>
                                    <td colspan='6' style='text-align: center;'>Department has no any Members Available yet!</td>
                                    </tr>
                                ";
                            }
                        ?>
                        
                        </tbody>
                    </table>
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
