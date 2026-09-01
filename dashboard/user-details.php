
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
            else if($key == $row['admin_key']){
                $firstname = $row['firstname'];
                $secondname = $row['secondname'];
                $lastname = $row['lastname'];
                $username2 = $row['username'];
                $email = $row['email'];
                $phone = $row['phone'];
                $role2 = $row['role'];
                $status = $row['status'];
                $photo2 = $row['photo'];
                $join_date = $row['date_joined'];
                $join_time = $row['time_joined'];
            }
        }
    }
    $name = $firstname." ".$secondname." ".$lastname;

    if($status === "Approved"){
        $query2 = "SELECT * FROM medical_officers WHERE admin_key = '$key'";
        $result2 = mysqli_query($db, $query2);

        if($result2){
            for($i=0; $i<mysqli_num_rows($result2); $i++){
                $row = mysqli_fetch_array($result2);

                $birthdate = $row['birthdate'];
                $rank = $row['status'];
                $department = $row['department'];
            }
        }
    }

    $departments = [];
    $size = 0;

    $query3 = "SELECT * FROM departments";
    $result3 = mysqli_query($db, $query3);

    if($result3){
        for($i=0; $i<mysqli_num_rows($result3); $i++){
            $row = mysqli_fetch_array($result3);

            if($row['dept_title'] === "Doctor"){
                $departments[$size] = $row['dept_name'];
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
                <a class="nav-link" href="dashboard.php">
                    <span class="nav-icon"><i class="bi bi-speedometer2" aria-hidden="true"></i></span>
                    <span class="nav-text">Dashboard</span>
                </a>
                <a class="nav-link" href="department.php" aria-current="page">
                    <span class="nav-icon"><i class="bi bi-house" aria-hidden="true"></i></span>
                    <span class="nav-text">Departments</span>
                </a>
                <a class="nav-link active" href="users.php" aria-current="page">
                    <span class="nav-icon"><i class="bi bi-people" aria-hidden="true"></i></span>
                    <span class="nav-text">Users</span>
                </a>
                <a class="nav-link" href="profile.php">
                    <span class="nav-icon"><i class="bi bi-person-badge" aria-hidden="true"></i></span>
                    <span class="nav-text">Profile</span>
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
                    <span class="page-icon"><i class="bi bi-person-lines-fill" aria-hidden="true"></i></span>
                    <div>
                        <p class="eyebrow mb-1">Management</p>
                        <h1 class="h3 mb-1">User Details</h1>
                        <p class="text-muted mb-0">Inspect account status, profile data, permissions, and recent activity.</p>
                    </div>
                    </div>
                    <div class="heading-actions">
                        <a class="btn btn-outline-secondary btn-sm" href="users.php">
                            <i class="bi bi-arrow-left" aria-hidden="true"></i> Back to Users
                        </a>
                    </div>
                </div>

                <section class="row g-2">
                    <div class="col-12 col-xl-4">
                        <div class="panel h-100 text-center profile-card">
                            <div class="profile-cover"><img src="assets/images/png/dasher-ui-bootstrap-5.jpg" alt="User workspace preview"></div>
                            <div class="profile-hero">
                                <?php
                                    echo 
                                        "
                                            <img class='avatar-img avatar-xl profile-photo' src='../$photo2' alt='$username2'>
                                            <h2 class='h5 mb-1'>$name</h2>
                                            <p class='text-muted mb-3'>$username2</p>
                                        ";
                                    if($status === "Approved"){
                                        echo 
                                            "
                                                <span class='badge text-bg-success'>$status</span>
                                            ";
                                    }
                                    else{
                                        echo 
                                            "
                                                <span class='badge text-bg-warning'>$status</span>
                                            ";
                                    }
                                    echo 
                                        "
                                            </div>
                                            <div class='info-list mt-4 text-start'>
                                            <div><span>Username</span><strong>$username2</strong></div>
                                            <div><span>Email</span><strong>$email</strong></div>
                                            <div><span>Phone</span><strong>$phone</strong></div>
                                            <div><span>Role</span><strong>$role2</strong></div>
                                        ";

                                    if($status === "Approved"){
                                        echo 
                                            "
                                                <div><span>Department</span><strong>$department</strong></div>
                                                <div><span>Rank</span><strong>$rank</strong></div>
                                                <div><span>Birthdate</span><strong>$birthdate</strong></div>
                                                <div><span>Rank</span><strong>$rank</strong></div>
                                                <div><span>DOA</span><strong>$join_date</strong></div>
                                                <div><span>TOA</span><strong>$join_time</strong></div>
                                            ";
                                    }
                                ?>
                            </div>
                        </div>
                    </div>
                    <?php 
                        if($status !== "Approved" && $role === "Director"){
                    ?>
                    <div class="col-12 col-xl-8">
                        <div class='col-12 col-xl-8'>
                            <?php echo "<form action='approval.php?key=$key' method='POST' enctype='multipart/form-data' class='panel needs-validation'>";?>
                                <div class='panel-header'>
                                    <h2 class='h5 mb-1 section-title'>
                                        <i class='bi bi-ui-checks-grid' aria-hidden='true'></i><span>Approval Area</span>
                                    </h2>
                                </div>
                                <div class='row g-3'>
                                    <?php
                                        if($role2 === "Doctor"){
                                            echo 
                                                "
                                                    <div class='col-md-6'>
                                                        <label class='form-label' for='formPlan'>Department</label>
                                                        <select name='name' class='form-select' id='formPlan' required>
                                                            <option value=''>Choose Department</option>";
                                            for($i=0; $i<$size; $i++){
                                                echo 
                                                    "
                                                        <option value='$departments[$i]'>$departments[$i]</option>
                                                    ";
                                            }
                                            echo
                                                "
                                                            
                                                        </select>
                                                        <div class='invalid-feedback'>Choose Status.</div>
                                                    </div>
                                                ";
                                        }

                                    ?>
                                    <div class='col-md-6'>
                                        <label class='form-label' for='formPlan'>Status</label>
                                        <select name="status" class='form-select' id='formPlan' required>
                                            <option value=''>Choose Status</option>
                                            <option value='HOD'>Head of Department</option>
                                            <option value='Normal'>Normal Employee</option>
                                        </select>
                                        <div class='invalid-feedback'>Choose Status.</div>
                                    </div>
                                    <div class='col-md-6'>
                                        <label class='form-label' for='formName'>License Upload</label>
                                        <input type='file' name='license' class='form-control' id='leseni' required accept='.pdf' onchange='licenseCheck()'>
                                        <div class='invalid-feedback' id='licensealert'>License is required.</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class='form-label' for='formName'>Resume Upload</label>
                                        <input type='file' name='resume' class='form-control' id='cv' required accept='.pdf' onchange='resumeCheck()'>
                                        <div class='invalid-feedback' id='resumealert'>Resume is required.</div>
                                    </div>
                                    <div class='col-md-6'>
                                        <label class='form-label' for='formName'>Employee's Birthdate</label>
                                        <input type='date' name='birthdate' class='form-control' id='birth' required onchange='checkAge()'>
                                        <div class='invalid-feedback' id='birthalert'>Birthdate is required.</div>
                                    </div>
                                    <input type="text" name="date" style="display: none;" id="d_attend">
                                    <input type="text" name="time" style="display: none;" id="t_attend">
                                </div>
                                <div class='d-flex justify-content-end mt-4'>
                                    <?php echo "<a href='reject_confirm.php?key=$key' class='btn btn-danger' style='margin-right: 7vw;'><i class='bi bi-exclamation-triangle' aria-hidden='true'></i>Reject Application</a>";?>
                                    <button class='btn btn-primary' type='submit' name='approve' onclick='checkApproval()'><i class='bi bi-send' aria-hidden='true'></i> Submit Form</button>
                                </div>
                            </form>
                        </div>
                    </div>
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

        function licenseCheck(){
            let leseni = document.getElementById("leseni").value;
            let size = leseni.length;
            let file = document.getElementById("leseni");
            let ukubwa = Math.round(file.files[0].size/1024/1024);

            let ext = "";
            let ext2 = "";

            for(let i=size-1; i>=0; i--){
                if(leseni[i] === "."){
                    break;
                }
                else{
                    ext += leseni[i];
                }
            }

            let size2 = ext.length;

            for(let j=size2-1; j>=0; j--){
                ext2 += ext[j];
            }

            if(ext2 === "pdf"){
                if(ukubwa<=10){
                    document.getElementById("licensealert").style.display = "none";
                    return true;
                }
                else{
                    document.getElementById("licensealert").style.display = "block";
                    document.getElementById("licensealert").innerHTML = "Your file size should be less than 10MB!";
                    return false;
                }
            }
            else{
                document.getElementById("licensealert").style.display = "block";
                document.getElementById("licensealert").innerHTML = "Invalid file format! Only pdf files are allowed!";
                return false;
            }
        }

        function resumeCheck(){
            let cv = document.getElementById("cv").value;
            let size = cv.length;
            let file = document.getElementById("cv");
            let ukubwa = Math.round(file.files[0].size/1024/1024);

            let ext = "";
            let ext2 = "";

            for(let i=size-1; i>=0; i--){
                if(cv[i] === "."){
                    break;
                }
                else{
                    ext += cv[i];
                }
            }

            let size2 = ext.length;

            for(let j=size2-1; j>=0; j--){
                ext2 += ext[j];
            }

            if(ext2 === "pdf"){
                if(ukubwa<=10){
                    document.getElementById("resumealert").style.display = "none";
                    return true;
                }
                else{
                    document.getElementById("resumealert").style.display = "block";
                    document.getElementById("resumealert").innerHTML = "Your file size should be less than 10MB!";
                    return false;
                }
            }
            else{
                document.getElementById("resumealert").style.display = "block";
                document.getElementById("resumealert").innerHTML = "Invalid file format! Only pdf files are allowed!";
                return false;
            }
        }

        function checkAge(){
            let birthdate = document.getElementById("birth").value;

            let date = new Date();

            let year = date.getFullYear();

            let birthyear = "";

            for(let i=0; i<4; i++){
                birthyear+=birthdate[i];
            }

            birthyear = parseInt(birthyear);

            age = year-birthyear;

            if(age<18){
                document.getElementById("birthalert").style.display = "block";
                document.getElementById("birthalert").innerHTML = "Invalid Birth Date!";
                return false;
            }
            else{
                document.getElementById("birthalert").style.display = "none";
                return true;
            }
        }

        function checkApproval(){
            if(!checkAge()){
                event.preventDefault();
                alert("Your employee should at least be 18 years of age!");
            }

            if(!licenseCheck()){
                event.preventDefault();
                alert("Invalid License File!");
            }

            if(!resumeCheck()){
                event.preventDefault();
                alert("Invalid Resume File!")
            }
        }
        
    </script>
</body>
</html>
