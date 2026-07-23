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

    $usernames = [];
    $emails = [];
    $pic = [];
    $roles = [];
    $status = [];
    $userkeys = [];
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
        else{
          $usernames[$size] = $row['username'];
          $emails[$size] = $row['email'];
          $pic[$size] = $row['photo'];
          $roles[$size] = $row['role'];
          $status[$size] = $row['status'];
          $userkeys[$size] = $row['admin_key'];
          $size++;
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
        <a class="nav-link active" href="dashboard.php" aria-current="page">
          <span class="nav-icon"><i class="bi bi-speedometer2" aria-hidden="true"></i></span>
          <span class="nav-text">Dashboard</span>
        </a>
        <a class="nav-link" href="users.php">
          <span class="nav-icon"><i class="bi bi-people" aria-hidden="true"></i></span>
          <span class="nav-text">Users</span>
        </a>
        <a class="nav-link" href="add-user.html">
          <span class="nav-icon"><i class="bi bi-person-plus" aria-hidden="true"></i></span>
          <span class="nav-text">Add User</span>
        </a>
        <a class="nav-link" href="profile.html">
          <span class="nav-icon"><i class="bi bi-person-badge" aria-hidden="true"></i></span>
          <span class="nav-text">Profile</span>
        </a>
        </a>
        <a class="nav-link" href="settings.html">
          <span class="nav-icon"><i class="bi bi-gear" aria-hidden="true"></i></span>
          <span class="nav-text">Settings</span>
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
              <button class="icon-button" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications">
                <span class="notification-dot"></span>
                <i class="bi bi-bell" aria-hidden="true"></i>
              </button>
              <div class="dropdown-menu dropdown-menu-end notification-menu">
                <div class="dropdown-header fw-bold text-body">Notifications</div>
                <a class="dropdown-item" href="users.html">
                  <span class="notification-title">New user registered</span>
                  <span class="notification-time">4 minutes ago</span>
                </a>
                <a class="dropdown-item" href="charts.html">
                  <span class="notification-title">Revenue target reached</span>
                  <span class="notification-time">32 minutes ago</span>
                </a>
                <a class="dropdown-item" href="settings.html">
                  <span class="notification-title">Security review completed</span>
                  <span class="notification-time">1 hour ago</span>
                </a>
              </div>
            </div>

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
                <li><a class="dropdown-item" href="profile.html">Profile</a></li>
                <li><a class="dropdown-item" href="settings.html">Account settings</a></li>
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
                <h2 class="h5 mb-1 section-title"><i class="bi bi-people" aria-hidden="true"></i><span>Recent Users</span></h2>
                <p class="text-muted mb-0">Latest account activity across the workspace.</p>
              </div>
              <a class="btn btn-outline-secondary btn-sm" href="users.html">Manage Users</a>
            </div>
            <div class="table-responsive">
              <table class="table align-middle mb-0">
                <thead><tr><th scope="col">User</th><th scope="col">Role</th><th scope="col">Status</th><th scope="col" class="text-end">Action</th></tr></thead>
                <tbody>

                  <?php
                    if($size>0){
                      if($size<5){
                        for($i=$size-1; $i>=0; $i--){
                          echo 
                              "
                                <tr>
                                  <td>
                                    <div class='d-flex align-items-center gap-2'>
                                      <img class='avatar-img avatar-sm' src='../$pic[$i]' alt='$usernames[$i]'>
                                      <div>
                                        <p class='fw-semibold mb-0'>$usernames[$i]</p>
                                        <p class='text-muted small mb-0'>$emails[$i]</p>
                                      </div>
                                    </div>
                                  </td>
                                  <td>$roles[$i]</td>
                              ";
                          if($status[$i] === "Approved"){
                            echo 
                                "
                                    <td><span class='badge text-bg-success'>$status[$i]</span></td>
                                ";
                          }
                          else{
                            echo 
                                "
                                    <td><span class='badge text-bg-warning'>$status[$i]</span></td>
                                ";
                          }
                          echo
                              "
                                  <td class='text-end'><a class='btn btn-light btn-sm' href='user-details.php?key=$userkeys[$i]'>View</a></td>
                                </tr>
                              ";
                        }
                      }
                      else{
                        for($i=$size-1; $i>=$size-5; $i--){
                          echo 
                              "
                                <tr>
                                  <td>
                                    <div class='d-flex align-items-center gap-2'>
                                      <img class='avatar-img avatar-sm' src='../$pic[$i]' alt='$usernames[$i]'>
                                      <div>
                                        <p class='fw-semibold mb-0'>$usernames[$i]</p>
                                        <p class='text-muted small mb-0'>$emails[$i]</p>
                                      </div>
                                    </div>
                                  </td>
                                  <td>$roles[$i]</td>
                              ";
                          if($status[$i] === "Approved"){
                            echo 
                                "
                                    <td><span class='badge text-bg-success'>$status[$i]</span></td>
                                ";
                          }
                          else{
                            echo 
                                "
                                    <td><span class='badge text-bg-warning'>$status[$i]</span></td>
                                ";
                          }
                          echo
                              "
                                  <td class='text-end'><a class='btn btn-light btn-sm' href='user-details.php?key=$userkeys[$i]'>View</a></td>
                                </tr>
                              ";
                        }
                      }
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
