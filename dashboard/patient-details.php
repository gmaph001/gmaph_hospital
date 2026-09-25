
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
                $status2 = $row['status'];
            }
        }
    }
    
    $query2 = "SELECT * FROM patients";
    $result2 = mysqli_query($db, $query2);

    if($result2){
        for($i=0; $i<mysqli_num_rows($result2); $i++){
            $row = mysqli_fetch_array($result2);

            if($key === $row['patient_key']){
                $firstname = $row['firstname'];
                $secondname = $row['secondname'];
                $lastname = $row['lastname'];
                $gender = $row['gender'];
                $phone = $row['phone'];
                $emergency = $row['emergency_contact'];
                $birthdate = $row['birthdate'];
                $address = $row['address'];
                $weight = $row['weight'];
                $height = $row['height'];
                $blood_pressure = $row['blood_pressure'];
            }
        }
    }

    $name = $firstname." ".$secondname." ".$lastname;

    $command = [];
    $notes = [];
    $issued_by = [];
    $issued_to = [];
    $admin1 = [];
    $admin2 = [];
    $department1 = [];
    $department2 = [];
    $command_date = [];
    $command_time = [];
    $status = [];
    $fulfill_date = [];
    $fulfill_time = [];
    $bill_status = [];
    $size = 0;

    $query3 = "SELECT * FROM patient_history";
    $result3 = mysqli_query($db, $query3);

    if(mysqli_num_rows($result3)>0){
        for($i=0; $i<mysqli_num_rows($result3); $i++){
            $row = mysqli_fetch_array($result3);

            if($key === $row['patient_key']){
                $command[$size] = $row['command'];
                $notes[$size] = $row['notes'];
                $admin1[$size] = $row['issued_by'];
                $admin2[$size] = $row['issued_to'];

                $query4 = "SELECT * FROM admin";
                $result4 = mysqli_query($db, $query4);

                if($result4){
                    for($j=0; $j<mysqli_num_rows($result4); $j++){
                        $row2 = mysqli_fetch_array($result4);

                        if($admin1[$size] === $row2['admin_key']){
                            $issued_by[$size] = $row2['firstname']." ".$row2['secondname']." ".$row2['lastname'];
                        }
                        if($admin2[$size] === $row2['admin_key']){
                            $issued_to[$size] = $row2['firstname']." ".$row2['secondname']." ".$row2['lastname'];
                        }
                    }
                }

                $query5 = "SELECT * FROM medical_officers";
                $result5 = mysqli_query($db, $query5);

                if($result5){
                    for($j=0; $j<mysqli_num_rows($result5); $j++){
                        $row3 = mysqlI_fetch_array($result5);

                        if($admin1[$size] === $row3['admin_key']){
                            $department1[$size] = $row3['department'];
                        }

                        if($admin2[$size] === $row3['admin_key']){
                            $department2[$size] = $row3['department'];
                        }
                    }
                }

                $bill_key = $row['bill_key'];

                $query6 = "SELECT * FROM billing WHERE bill_key = '$bill_key'";
                $result6 = mysqli_query($db, $query6);

                if($result6){
                    for($j=0; $j<mysqli_num_rows($result6); $j++){
                        $row4 = mysqli_fetch_array($result6);

                        if($bill_key === $row4['bill_key']){
                            $bill_status[$size] = $row4['bill_status'];
                        }
                    }
                }

                $command_date[$size] = $row['command_date'];
                $command_time[$size] = $row['command_time'];
                $status[$size] = $row['status'];
                $fulfill_date[$size] = $row['fulfill_date'];
                $fulfill_time[$size] = $row['fulfill_time'];
                $size++;
            }
        }
    }

    $departments = [];
    $size2 = 0;

    $query4 = "SELECT * FROM departments";
    $result4 = mysqli_query($db, $query4);

    if($result4){
        for($i=0; $i<mysqli_num_rows($result4); $i++){
            $row = mysqli_fetch_array($result4);

            if($row['dept_name'] !== "Receptionist"){
                $dept_name = $row['dept_name'];
                $exist = false;

                $query6 = "SELECT * FROM medical_officers WHERE department = '$dept_name'";
                $result6 = mysqli_query($db, $query6);

                if(mysqli_num_rows($result6)>0){
                    $exist = true;
                }

                if($exist){
                    $departments[$size2] = $row['dept_key'];
                    $size2++;
                }
            }
        }
    }

    $svc_name = [];
    $svc_price = [];
    $size3 = 0;

    for($i=0; $i<$size2; $i++){
        $query5 = "SELECT * FROM services";
        $result5 = mysqli_query($db, $query5);

        if(mysqli_num_rows($result5)>0){
            for($j=0; $j<mysqli_num_rows($result5); $j++){
                $row = mysqli_fetch_array($result5);

                if($departments[$i] === $row['dept_key']){
                    if($row['service_name'] !== "Admission" && $row['service_name'] !== "Re-Admission"){
                        $svc_name[$size3] = $row['service_name'];
                        $svc_price[$size3] = $row['service_price'];
                        $size3++;
                    }
                }
            }
        }
    }

    if($status2 !== "Approved"){
        if($role === "Receptionist" || $role === "Cashier"){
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
                            <a class='nav-link active' href='patients.php'>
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
                            <a class='nav-link active' href='patients.php'>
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
                        <p class="eyebrow mb-1">Management</p>
                        <h1 class="h3 mb-1">Patient's Details</h1>
                        <p class="text-muted mb-0">Check the patient's progress and issue commands to be executed on the patient.</p>
                    </div>
                    </div>
                    <div class="heading-actions">
                        <a class="btn btn-outline-secondary btn-sm" href="commands.php">
                            <i class="bi bi-arrow-left" aria-hidden="true"></i> Back to Commands
                        </a>
                    </div>
                </div>

                <section class="row g-3">
                    <div class="col-12 col-xl-4">
                        <div class="panel h-100 text-center profile-card">
                            <div class="profile-cover"><img src="assets/images/png/dasher-ui-bootstrap-5.jpg" alt="User workspace preview"></div>
                            <div class="profile-hero">
                                <?php
                                    echo 
                                        "
                                                <h2 class='h5 mb-1'>$name</h2>
                                                <p class='text-muted mb-3'>$gender</p>
                                            </div>
                                            <div class='info-list mt-4 text-start'>
                                            <div><span>Phone</span><strong>$phone</strong></div>
                                            <div><span>Emergency Contact</span><strong>$emergency</strong></div>
                                            <div><span>Date of Birth</span><strong>$birthdate</strong></div>
                                            <div><span>Weight (Kg)</span><strong>$weight</strong></div>
                                            <div><span>Height (cm)</span><strong>$height</strong></div>
                                            <div><span>Blood Pressure (mmHg)</span><strong>$blood_pressure</strong></div>
                                            <a href='update-patient.php?key=$key' class='btn btn-primary'>Update Patient's Details</a>
                                        ";
                                ?>
                            </div>
                        </div>
                    </div>
                    <?php  
                            if ($role !== "Nurse" && $role !== "Receptionist" && $role !== "Cashier" && $role !== "Director"){
                                if($role === "Laboratory"){
                    ?>
                    <div class="col-12 col-xl-8">
                        <div class='col-12 col-xl-8'>
                            <?php echo "<form action='update_patient.php?key=$key' method='POST' enctype='multipart/form-data' class='panel needs-validation'>";?>
                                <div class='d-flex justify-content-end mt-4'>
                                    <button class='btn btn-primary' type='submit' name='results'><i class='bi bi-send' aria-hidden='true'></i> Diagnosis & Results</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <?php
                                }
                                else{
                    ?>
                    <div class="col-12 col-xl-8">
                        <div class='col-12 col-xl-8'>
                            <?php echo "<form action='update_patient.php?key=$key' method='POST' enctype='multipart/form-data' class='panel needs-validation'>";?>
                                <div class='panel-header'>
                                    <h2 class='h5 mb-1 section-title'>
                                        <i class='bi bi-ui-checks-grid' aria-hidden='true'></i><span>Command Area</span>
                                    </h2>
                                </div>
                                <div class='row g-3'>
                                    <div class='col-md-6'>
                                        <label class='form-label' for='formName'>Command</label>
                                        <select name="command" class='form-select' required>
                                            <option value="">Choose Command</option>
                                            <?php
                                                for($i=$size3-1; $i>=0; $i--){
                                                    echo 
                                                        "
                                                            <option value='$svc_name[$i]'>$svc_name[$i] - TZS. $svc_price[$i]</option>
                                                        ";
                                                }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label" for="notes">Notes</label>
                                        <textarea class="form-control" name="notes" id="nt" rows="4" placeholder="Enter notes for the professional to execute this command"></textarea>
                                    </div>
                                    <input type="text" name="cmd_date" style="display: none;" id="d_attend">
                                    <input type="text" name="cmd_time" style="display: none;" id="t_attend">
                                </div>
                                <div class='d-flex justify-content-end mt-4'>
                                    <button class='btn btn-primary' type='submit' name='issue'><i class='bi bi-send' aria-hidden='true'></i> Issue Command</button>
                                </div>
                            </form>
                            <?php echo "<form action='update_patient.php?key=$key' method='POST' enctype='multipart/form-data' class='panel needs-validation'>";?>
                                <div class='d-flex justify-content-end mt-4'>
                                    <button class='btn btn-primary' type='submit' name='results'><i class='bi bi-send' aria-hidden='true'></i> Diagnosis & Results</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    </section>
                    <section class="panel mt-3">
                        <div class="panel-header">
                            <div>
                                <h2 class="h5 mb-1 section-title"><i class="bi bi-people" aria-hidden="true"></i><span>Issued Commands</span></h2>
                                <p class="text-muted mb-0">The commands you have issued to other employees.</p>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col">COMMAND</th>
                                        <th scope="col">NOTES</th>
                                        <th scope="col">ISSUED BY</th>
                                        <th scope="col">FROM (DEPT)</th>
                                        <th scope="col">ISSUED TO</th>
                                        <th scope="col">TO (DEPT)</th>
                                        <th scope="col">CMD DATE</th>
                                        <th scope="col">CMD TIME</th>
                                        <th scope="col">STATUS</th>
                                        <th scope="col">BILL STATUS</th>
                                        <th scope="col">FULFILL DATE</th>
                                        <th scope="col">FULFILL TIME</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php
                                        if($size>0){
                                            for($i=$size-1; $i>=0; $i--){
                                                echo 
                                                    "
                                                        <tr>
                                                            <td>$command[$i]</td>
                                                            <td>$notes[$i]</td>
                                                            <td>$issued_by[$i]</td>
                                                            <td>$department1[$i]</td>
                                                            <td>$issued_to[$i]</td>
                                                            <td>$department2[$i]</td>
                                                            <td>$command_date[$i]</td>
                                                            <td>$command_time[$i]</td>
                                                    ";
                                                if($status[$i] === "not fulfilled"){
                                                        if($admin2[$i] === $userkey){
                                                            echo 
                                                                "
                                                                        <td><span class='badge text-bg-warning'>$status[$i]</span></td>
                                                                ";
                                                        }
                                                        else{
                                                            echo 
                                                                "
                                                                        <td><span class='badge text-bg-warning'>$status[$i]</span></td>
                                                                ";
                                                        }
                                                    }
                                                    else{
                                                        echo 
                                                            "
                                                                <td><span class='badge text-bg-success'>$status[$i]</span></td>
                                                            ";
                                                    }
                                                    if($bill_status[$i] === "paid"){
                                                        echo 
                                                            "
                                                                    <td><span class='badge text-bg-success'>$bill_status[$i]</span></td>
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
                                                            <td>$fulfill_date[$i]</td>
                                                            <td>$fulfill_time[$i]</td>
                                                        </tr>
                                                    ";
                                            }
                                        }
                                        else{
                                            echo 
                                                "
                                                    <tr>
                                                        <td style='text-align:center;' colspan='13'>No Commands Issued yet</td>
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
                            else if($role === "Nurse"){
                    ?>
                    <section class="panel mt-3">
                        <div class="panel-header">
                            <div>
                                <h2 class="h5 mb-1 section-title"><i class="bi bi-people" aria-hidden="true"></i><span>Issued Commands</span></h2>
                                <p class="text-muted mb-0">The commands you have issued to other employees.</p>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col">COMMAND</th>
                                        <th scope="col">NOTES</th>
                                        <th scope="col">ISSUED BY</th>
                                        <th scope="col">FROM (DEPT)</th>
                                        <th scope="col">ISSUED TO</th>
                                        <th scope="col">TO (DEPT)</th>
                                        <th scope="col">CMD DATE</th>
                                        <th scope="col">CMD TIME</th>
                                        <th scope="col">STATUS</th>
                                        <th scope="col">BILL STATUS</th>
                                        <th scope="col">FULFILL DATE</th>
                                        <th scope="col">FULFILL TIME</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php
                                        if($size>0){
                                            for($i=$size-1; $i>=0; $i--){
                                                if($command[$i] === "Admission" || $command[$i] === "Re-Admission"){
                                                    echo 
                                                        "
                                                            <tr>
                                                                <td>$command[$i]</td>
                                                                <td>$notes[$i]</td>
                                                                <td>$issued_by[$i]</td>
                                                                <td>$department1[$i]</td>
                                                                <td>$issued_to[$i]</td>
                                                                <td>$department2[$i]</td>
                                                                <td>$command_date[$i]</td>
                                                                <td>$command_time[$i]</td>
                                                        ";
                                                    
                                                    if($status[$i] === "not fulfilled"){
                                                        if($admin2[$i] === $userkey){
                                                            echo 
                                                                "
                                                                        <td><span class='badge text-bg-warning'>$status[$i]</span></td>
                                                                ";
                                                        }
                                                        else{
                                                            echo 
                                                                "
                                                                        <td><span class='badge text-bg-warning'>$status[$i]</span></td>
                                                                ";
                                                        }
                                                    }
                                                    else{
                                                        echo 
                                                            "
                                                                <td><span class='badge text-bg-success'>$status[$i]</span></td>
                                                            ";
                                                    }
                                                    if($bill_status[$i] === "paid"){
                                                        echo 
                                                            "
                                                                    <td><span class='badge text-bg-success'>$bill_status[$i]</span></td>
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
                                                                <td>$fulfill_date[$i]</td>
                                                                <td>$fulfill_time[$i]</td>
                                                            </tr>
                                                        ";
                                                }
                                            }
                                        }
                                        else{
                                            echo 
                                                "
                                                    <tr>
                                                        <td style='text-align:center;' colspan='13'>No Commands Issued yet</td>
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
                        
                    ?>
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

        console.log(today);
        console.log(time);
        
    </script>
</body>
</html>
