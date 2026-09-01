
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

    $departments = [];
    $size = 0;

    $departments2 = [];
    $size2 = 0;

    $query2 = "SELECT * FROM medical_officers";
    $result2 = mysqli_query($db, $query2);

    if(mysqli_num_rows($result2)>0){
        for($i=0; $i<mysqli_num_rows($result2); $i++){
            $row = mysqlI_fetch_array($result2);

            if($row['department'] !== "Receptionist" && $row['department'] !== "Pharmacist" && $row['department'] !== "Nurse" && $row['department'] !== "Cashier"){
                $departments[$size] = $row['department'];
                $size++;
            }
        }
    }

    for($i=0; $i<$size; $i++){
        if($size2 == 0){
            $departments2[$size2] = $departments[$i];
            $size2++;
        }
        else{
            $check = false;
            for($j=0; $j<$size2; $j++){
                if($departments[$i] === $departments2[$j]){
                    $check = true;
                    break;
                }
            }
            if(!$check){
                $departments2[$size2] = $departments[$i];
                $size2++;
            }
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
                        <h1 class="h3 mb-1">Patient's Details Entry</h1>
                        <p class="text-muted mb-0">Add a patient to be admitted to the hospital.</p>
                    </div>
                    </div>
                    <div class="heading-actions">
                        <a class="btn btn-outline-secondary btn-sm" href="patients.php">
                            <i class="bi bi-arrow-left" aria-hidden="true"></i> Back to Patients
                        </a>
                    </div>
                </div>

                <section class="row g-2">
                    <div class="col-12 col-xl-14">
                        <div class='col-12 col-xl-13'>
                            <form action='add_patient_details.php' method='POST' enctype='multipart/form-data' class='panel needs-validation'>
                                <div class='panel-header'>
                                    <h2 class='h5 mb-1 section-title'>
                                        <i class='bi bi-ui-checks-grid' aria-hidden='true'></i><span>Admission Area</span>
                                    </h2>
                                </div>
                                <div class='row g-3'>
                                    <div class='col-md-6'>
                                        <label class='form-label' for='formName'>First Name</label>
                                        <input type='text' name='firstname' class='form-control' id='fname' placeholder="John" required>
                                    </div>
                                    <div class='col-md-6'>
                                        <label class='form-label' for='formName'>Second Name</label>
                                        <input type='text' name='secondname' class='form-control' id='sname' placeholder="Doe" required>
                                    </div>
                                    <div class='col-md-6'>
                                        <label class='form-label' for='formName'>Last Name</label>
                                        <input type='text' name='lastname' class='form-control' id='lname' placeholder="Martin" required>
                                    </div>
                                    <div class='col-md-6'>
                                        <label class='form-label' for='formPlan'>Gender</label>
                                        <select name='gender' class='form-select' id='formPlan' required>
                                            <option value=''>Choose Gender</option>
                                            <option value='Male'>Male</option>
                                            <option value='Female'>Female</option>
                                        </select>
                                    </div>
                                    <div class='col-md-6'>
                                        <label class='form-label' for='formName'>Birth Date</label>
                                        <input type='date' name='birthdate' class='form-control' id='lname' required>
                                    </div>
                                    <div class='col-md-6'>
                                        <label class='form-label' for='formName'>Phone Number</label>
                                        <input type='tel' name='phone' class='form-control' id='regPhone' placeholder="0710 000 000" required onkeyup="checkPhoneNumber()">
                                        <div class='invalid-feedback' id='phoneAlert'></div>
                                    </div>
                                    <div class='col-md-6'>
                                        <label class='form-label' for='formName'>Emergency Contact</label>
                                        <input type='tel' name='emergency' class='form-control' id='emgPhone' placeholder="0710 000 000" required onkeyup="checkPhoneNumber2()">
                                        <div class='invalid-feedback' id='emgAlert'></div>
                                    </div>
                                    <div class='col-md-6'>
                                        <label class='form-label' for='formPlan'>Department Involved</label>
                                        <select name='department' class='form-select' id='formPlan' required>
                                            <option value=''>Choose Department</option>
                                            <?php
                                                for($i=0; $i<$size2; $i++){
                                                    echo 
                                                        "
                                                            <option value='$departments2[$i]'>$departments2[$i]</option>
                                                        ";
                                                }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label" for="notes">Address</label>
                                        <textarea class="form-control" name="address" id="notes" rows="4" placeholder="Enter patient's current address"></textarea>
                                    </div>
                                    <input type="text" name="date_attended" style="display: none;" id="d_attend">
                                    <input type="text" name="time_attended" style="display: none;" id="t_attend">
                                </div>
                                <div class='d-flex justify-content-end mt-4'>
                                    <button class='btn btn-primary' type='submit' name='approve' onclick='checkApproval()'><i class='bi bi-send' aria-hidden='true'></i> Submit Form</button>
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

        function checkPhoneNumber(){
            let numbfield = document.getElementById("regPhone");
            let numb = document.getElementById("regPhone").value;
            let phonealert = document.getElementById("phoneAlert");
            let size = numb.length;
            if(!isNaN(numb)){
                if(size == 10){
                    valid = true;
                    for(let i=0; i<10; i++){
                        if(isNaN(numb[i])){
                            valid = false;
                            break;
                        }
                    }
                    if(valid){
                        phonealert.style.display = "none";
                        console.log(size);
                        return true;
                    }       
                }
                else{
                    phonealert.style.display = "block";
                    phonealert.innerHTML = "Invalid phone Number!";
                    return false;
                }
            }
            else{
                phonealert.style.display = "block";
                phonealert.innerHTML = "Invalid phone Number!";
                return false;
            }
        }

        function checkPhoneNumber2(){
            let numbfield = document.getElementById("emgPhone");
            let numb = document.getElementById("emgPhone").value;
            let phonealert = document.getElementById("emgAlert");
            let size = numb.length;
            if(!isNaN(numb)){
                if(size == 10){
                    phonealert.style.display = "none";
                    console.log(size);
                    return true;
                    
                }
                else{
                    phonealert.style.display = "block";
                    phonealert.innerHTML = "Invalid phone Number!";
                    return false;
                }
            }
            else{
                phonealert.style.display = "block";
                phonealert.innerHTML = "Invalid phone Number!";
                return false;
            }
            console.log(size);
        }

        function checkApproval(){
            if(!checkPhoneNumber()){
                event.preventDefault();
                alert("Invalid Phone Number!");
            }
        }
    </script>
</body>
</html>