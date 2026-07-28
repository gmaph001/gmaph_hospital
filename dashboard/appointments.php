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

    $appoint_ID = [];
    $firstname = [];
    $secondname = [];
    $lastname = [];
    $email = [];
    $doctor_name = [];
    $department = [];
    $phone = [];
    $address = [];
    $appoint_date = [];
    $appoint_status = [];
    $appoint_key = [];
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

    $query2 = "SELECT * FROM appointments";
    $result2 = mysqli_query($db, $query2);

    if(mysqli_num_rows($result2)>0){
        for($i=0; $i<mysqli_num_rows($result2); $i++){
            $row = mysqli_fetch_array($result2);

            $appoint_ID[$size] = $row['appoint_ID'];
            $firstname[$size] = $row['firstname'];
            $secondname[$size] = $row['secondname'];
            $lastname[$size] = $row['lastname'];
            $email[$size] = $row['email'];
            $phone[$size] = $row['phone'];
            $doctor = $row['doctor'];
            $department[$size] = $row['department'];
            $address[$size] = $row['address'];
            $appoint_date[$size] = $row['appoint_date'];
            $appoint_status[$size] = $row['status'];
            $appoint_key[$size] = $row['appoint_key'];

            $query3 = "SELECT * FROM admin WHERE admin_key = '$doctor'";
            $result3 = mysqli_query($db, $query3);

            if($result3){
                for($j=0; $j<mysqli_num_rows($result3); $j++){
                    $row2 = mysqli_fetch_array($result3);

                    $doctor_name[$size] = $row2['firstname']." ".$row2['secondname']." ".$row2['lastname'];
                }
            }

            $size++;
        }
    }

    if($status !== "Approved"){
        if($status !== "Receptionist"){
            header("location: bridge.php");
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="adminHMD professional admin dashboard template">
    <title>GMH | Patients</title>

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
                <a class="nav-link" href="dashboard2.php" aria-current="page">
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
                            <a class='nav-link active' href='appointments.php'>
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
                    <input class="form-control search-input" type="search" id="search" placeholder="Search users, orders, reports" aria-label="Search">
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
                                <h1 class="h3 mb-1">Appointments Panel</h1>
                                <p class="text-muted mb-0">Welcome <?php echo $role ?></p>
                            </div>
                        </div>
                    </div>

                    <section class="panel mt-3">
                        <div class="panel-header">
                            <div>
                                <h2 class="h5 mb-1 section-title"><i class="bi bi-people" aria-hidden="true"></i><span>Recent Patients</span></h2>
                                <p class="text-muted mb-0">Latest patients admitted to the hospital.</p>
                            </div>
                        </div>
                        <div class="table-responsive" style="display: none;" id="result2">
                            <?php 
                                if($role === "Receptionist" || $role === "Cashier"){
                            ?>
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col">APPOINTMENT ID</th>
                                        <th scope="col">FIRST NAME</th>
                                        <th scope="col">SECOND NAME</th>
                                        <th scope="col">LAST NAME</th>
                                        <th scope="col">EMAIL</th>
                                        <th scope="col">PHONE</th>
                                        <th scope="col">ADDRESS</th>
                                        <th scope="col">DOCTOR</th>
                                        <th scope="col">DEPARTMENT</th>
                                        <th scope="col">APPOINTMENT DATE</th>
                                        <th scope="col">TIME ADMITTED</th>
                                        <th scope="col" class="text-center">ACTION</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    
                                </tbody>
                            </table>
                            <?php
                                }
                            ?>
                        </div>
                        <div class="table-responsive" id="patient_details">
                            <?php 
                                if($role === "Receptionist" || $role === "Cashier"){
                            ?>
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col">APPOINTMENT ID</th>
                                        <th scope="col">FIRST NAME</th>
                                        <th scope="col">SECOND NAME</th>
                                        <th scope="col">LAST NAME</th>
                                        <th scope="col">EMAIL</th>
                                        <th scope="col">PHONE</th>
                                        <th scope="col">DOCTOR</th>
                                        <th scope="col">DEPARTMENT</th>
                                        <th scope="col">ADDRESS</th>
                                        <th scope="col">APPOINTMENT DATE</th>
                                        <th scope="col" class="text-center">STATUS</th>
                                        <th scope="col" class="text-center">ACTION</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        if($size>0){
                                            for($i=$size-1; $i>=0; $i--){
                                                echo 
                                                    "
                                                        <tr>
                                                            <td>$appoint_ID[$i]</td>
                                                            <td>$firstname[$i]</td>
                                                            <td>$secondname[$i]</td>
                                                            <td>$lastname[$i]</td>
                                                            <td>$email[$i]</td>
                                                            <td>$phone[$i]</td>
                                                            <td>$doctor_name[$i]</td>
                                                            <td>$department[$i]</td>
                                                            <td>$address[$i]</td>
                                                            <td>$appoint_date[$i]</td>  
                                                    ";
                                                if($appoint_status[$i] === "Admitted"){
                                                    echo 
                                                        "
                                                                <td><span class='badge text-bg-success'>Attended</span></td>
                                                                <td>None</td>
                                                            </tr>
                                                        ";
                                                }
                                                else{
                                                    echo 
                                                        "
                                                            <td><span class='badge text-bg-warning'>Not Attended</span></td>
                                                            <td class='text-center'><a class='btn btn-light btn-sm' href='admit-patient.php?key=$appoint_key[$i]'>Admit</a></td>
                                                            </tr>
                                                        ";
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
  <script src="../jquery/jquery.js"></script>
  <script>
        $(document).ready(function(){

            $("#search").keyup(function(){

                var input = $(this).val();
                // alert(input);

                if(input != ""){
                    $.ajax({
                        <?php echo "url: 'searchpatient.php'";?>,
                        method: "POST",
                        data: {input:input},

                        success:function(data){
                            $("#result2").html(data);
                            $("#result2").css("display","block");
                            $("#patient_details").css("display","none");
                        }
                    });
                }
                else{
                    $("#result2").css("display","none");
                    $("#patient_details").css("display","grid");
                }
            })
        })    
    </script>
</body>
</html>