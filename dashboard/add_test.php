<?php
    session_start();
    ini_set('display_errors', 1);
    ini_set('display_start_up_errors', 1);
    error_reporting(E_ALL);

    $key = $_GET['key'];

    require_once "check2.php";
    require_once "timer.php";
    require_once "connection.php";

    $connection = new Link();
    $db = $connection->connect();

    $userkey = $_SESSION['userkey'];
    $token = $_SESSION['ses_token'];
    $svc = $_GET['svc'];
    $bill = $_GET['cmd'];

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

    $query2 = "SELECT * FROM services WHERE service_key = '$svc'";
    $result2 = mysqli_query($db, $query2);

    if($result2){
        for($i=0; $i<mysqli_num_rows($result2); $i++){
            $row = mysqli_fetch_array($result2);

            $svc_name = $row['service_name'];
        }
    }

    $query3 = "SELECT * FROM billing WHERE bill_key = '$bill'";
    $result3 = mysqli_query($db, $query3);

    if($result3){
        for($i=0; $i<mysqli_num_rows($result3); $i++){
            $row = mysqli_fetch_array($result3);

            $amount = $row['amount'];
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
    <title>GMH | User Details</title>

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
                    <span class="page-icon"><i class="bi bi-person-lines-fill" aria-hidden="true"></i></span>
                    <div>
                        <p class="eyebrow mb-1">Laboratory</p>
                        <h1 class="h3 mb-1"><?php echo "$svc_name (TZS. $amount/=)";?> Panel</h1>
                        <p class="text-muted mb-0">Add a test you are performing to the patient.</p>
                    </div>
                    </div>
                    <div class="heading-actions">
                        <?php echo "<a class='btn btn-outline-secondary btn-sm' href='view_results.php?key=$key'>";?>
                            <i class="bi bi-arrow-left" aria-hidden="true"></i> Back to Tests
                        </a>
                    </div>
                </div>

                <section class="row g-2">
                    <div class="col-12 col-xl-14">
                        <div class='col-12 col-xl-13'>
                            <?php echo "<form action='add_test_details.php?key=$key&&svc=$svc&&cmd=$bill' method='POST' enctype='multipart/form-data' class='panel needs-validation'>";?>
                                <div class='panel-header'>
                                    <h2 class='h5 mb-1 section-title'>
                                        <i class='bi bi-ui-checks-grid' aria-hidden='true'></i><span>Test Area</span>
                                    </h2>
                                </div>
                                <div class='row g-3'>
                                    <div class='col-md-6'>
                                        <label class='form-label' for='Test'>Test</label>
                                        <input type='text' name='test' class='form-control' id='fname' placeholder="Eg: WBC Count, etc..." required>
                                        <p style="font-size: 08pt; color: red;">* Required *</p>
                                    </div>
                                    <div class='col-md-6'>
                                        <label class='form-label' for='formPlan'>Status</label>
                                        <select name='status' class='form-select' id='formPlan' required>
                                            <option value=''>Add Status (Present/Absent)</option>
                                            <option value='Present'>Present</option>
                                            <option value='Absent'>Absent</option>
                                        </select>
                                        <p style="font-size: 08pt; color: red;">* Required *</p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label" for="Resultss">Results</label>
                                        <input type="text" class="form-control" name="results" id="results" placeholder="Eg: UTI present, etc...." required>
                                        <p style="font-size: 08pt; color: red;">* Required *</p>
                                    </div>
                                    <div class='col-md-6'>
                                        <label class='form-label' for='Units'>Units</label>
                                        <input type='text' name='units' class='form-control' id='lname' placeholder="Eg: 50 g/dl, etc...">
                                    </div>
                                    
                                    <input type="text" name="date" style="display: none;" id="d_attend">
                                    <input type="text" name="time" style="display: none;" id="t_attend">
                                </div>
                                <div class='d-flex justify-content-end mt-4'>
                                    <button class='btn btn-primary' type='submit' name='add_test'><i class='bi bi-send' aria-hidden='true'></i> Add Test</button>
                                </div>
                            </form>
                        </div>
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
    </script>
</body>
</html>