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
                $firstname = $row['firstname'];
                $secondname = $row['secondname'];
                $lastname = $row['lastname'];
                $username = $row['username'];
                $email = $row['email'];
                $phone = $row['phone'];
                $photo = $row['photo'];
                $role = $row['role'];
                $status = $row['status'];
            }
        }
    }

    if($role === "Doctor"){
        $query2 = "SELECT * FROM medical_officers WHERE admin_key = '$userkey'";
        $result2 = mysqli_query($db, $query2);

        if(mysqli_num_rows($result2)>0){
            for($i=0; $i<mysqli_num_rows($result2); $i++){
                $row = mysqli_fetch_array($result2);

                $department = $row['department'];
            }
        }
    }
    else{
        $department = $role;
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
  <title>GMH | Profile</title>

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
                <a class="nav-link" href="bridge.php" aria-current="page">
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
                else if($role === "Director"){
                    echo 
                        "
                            <a class='nav-link' href='department.php' aria-current='page'>
                                <span class='nav-icon'><i class='bi bi-house' aria-hidden='true'></i></span>
                                <span class='nav-text'>Departments</span>
                            </a>
                            <a class='nav-link' href='users.php'>
                                <span class='nav-icon'><i class='bi bi-people' aria-hidden='true'></i></span>
                                <span class='nav-text'>Users</span>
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
                <a class="nav-link active" href="profile.php">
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
                        <span class="page-icon"><i class="bi bi-person-badge" aria-hidden="true"></i></span>
                        <div>
                            <p class="eyebrow mb-1">Account</p>
                            <h1 class="h3 mb-1">Profile</h1>
                            <p class="text-muted mb-0">Manage your personal details, security details, and contact preferences.</p>
                        </div>
                    </div>   
                </div>

                <section class="row g-3">
                    <div class="col-12 col-xl-4">
                        <div class="panel h-100 text-center profile-card">
                            <div class="profile-cover">
                                <img src="assets/images/png/dasher-ui-bootstrap-5.jpg" alt="adminHMD dashboard preview">
                            </div>
                            <?php
                                echo 
                                    "
                                        <img class='avatar-img avatar-xl profile-photo' src='../$photo' alt='$username'>
                                        <h2 class='h5 mt-3 mb-1'>$firstname $secondname $lastname</h2>
                                        <p class='text-muted mb-3'>$username</p>
                                        <div class='d-flex justify-content-center gap-2'>
                                            <span class='badge text-bg-primary'>$role</span>
                                            <span class='badge text-bg-success'>$status</span>
                                        </div>
                                        <div class='info-list mt-4 text-start'>
                                            <div><span>Email</span><strong>$email</strong></div>
                                            <div><span>Phone</span><strong>$phone</strong></div>
                                            <div><span>Department</span><strong>$department</strong></div>
                                        </div>
                                    ";
                            ?>
                            
                        </div>
                    </div>
                    <div class="col-12 col-xl-8">
                        <form action="update_profile.php" method="POST" enctype="multipart/form-data" class="panel needs-validation">
                            <div class="panel-header">
                                <h2 class="h5 mb-1 section-title">
                                    <i class="bi bi-person-gear" aria-hidden="true"></i><span>Profile Settings</span>
                                </h2>
                                <p class="text-muted mb-0">Update your account profile and contact details.</p>
                            </div>
                            <div class="row g-3">
                                <?php
                                    echo 
                                        "
                                            <div class='col-md-6'>
                                                <label class='form-label' for='profileName'>First Name</label>
                                                <input class='form-control' name='firstname' value='$firstname' type='text' required>
                                            </div>

                                            <div class='col-md-6'>
                                                <label class='form-label' for='profileName'>Second Name</label>
                                                <input class='form-control' name='secondname' value='$secondname' type='text' required>
                                            </div>

                                            <div class='col-md-6'>
                                                <label class='form-label' for='profileName'>Last Name</label>
                                                <input class='form-control' name='lastname' value='$lastname' type='text' required>
                                            </div>

                                            <div class='col-md-6'>
                                                <label class='form-label' for='formName'>Phone Number</label>
                                                <input type='text' name='phone' class='form-control' id='regPhone' value='$phone' required onkeyup='checkPhoneNumber()'>
                                                <div class='invalid-feedback' id='phoneAlert'></div>
                                            </div>

                                            <div class='col-md-6'>
                                                <label class='form-label' for='formName'>Profile Photo Upload</label>
                                                <input type='file' name='photo' value='$photo' class='form-control' id='cv' accept='.png,.jpeg,.jpg' onchange='resumeCheck()'>
                                                <div class='invalid-feedback' id='resumealert'>Photo is required.</div>
                                            </div>
                                        ";
                                ?>
                            </div>
                            <div class="d-flex justify-content-end mt-4">
                                <button class='btn btn-primary' type='submit' name='profile' onclick='checkApproval()'>
                                    <i class='bi bi-send' aria-hidden='true'></i> Update Profile
                                </button>
                            </div>
                        </form>
                    </div>
                </section><br>
                <section class="row g-3">
                    
                    <div class="col-12 col-xl-9">
                        <form action="update_profile.php" method="POST" enctype="multipart/form-data" class="panel needs-validation" id="registerForm">
                            <div class="panel-header">
                                <h2 class="h5 mb-1 section-title">
                                    <i class="bi bi-person-gear" aria-hidden="true"></i><span>Security Settings</span>
                                </h2>
                                <p class="text-muted mb-0">Review and Update Security details.</p>
                            </div>
                            
                            <div class="row g-3">
                                <div class="row g-2 mb-3">
                                    <div class="col-md-6">
                                        <label for="oldPassword" class="form-label">Old Password</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                            <input type="password" name="oldpassword" class="form-control" id="oldPassword" placeholder="••••••••" required>
                                            <button type="button" class="input-group-text password-toggle-btn" data-target="oldPassword">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="regPassword" class="form-label">New Password</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                            <input type="password" name="password" class="form-control" id="regPassword" placeholder="••••••••" required>
                                            <button type="button" class="input-group-text password-toggle-btn" data-target="regPassword">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="regConfirmPassword" class="form-label">Confirm New Password</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                            <input type="password" class="form-control" id="regConfirmPassword" placeholder="••••••••" required>
                                            <button type="button" class="input-group-text password-toggle-btn" data-target="regConfirmPassword">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div id="passwordError" class="alert alert-danger py-2 small d-none" role="alert">
                                    <i class="bi bi-exclamation-circle me-1"></i> Passwords do not match. Please try again.
                                </div>
                            </div>

                            <div class="d-flex justify-content-end mt-4">
                                <button class="btn btn-primary" type="submit" name="security">
                                    <i class="bi bi-send" aria-hidden="true"></i> Update Profile
                                </button>
                            </div>
                        </form>
                    </div>
                </section>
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
    </div>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script>

        document.addEventListener("DOMContentLoaded", function () {
            // 1. Toggle Password Visibility
            const toggleButtons = document.querySelectorAll(".password-toggle-btn");

            toggleButtons.forEach(button => {
                button.addEventListener("click", function () {
                    const targetId = this.getAttribute("data-target");
                    const targetInput = document.getElementById(targetId);
                    const icon = this.querySelector("i");

                    if (targetInput) {
                        if (targetInput.type === "password") {
                            targetInput.type = "text";
                            icon.classList.remove("bi-eye");
                            icon.classList.add("bi-eye-slash");
                        } else {
                            targetInput.type = "password";
                            icon.classList.remove("bi-eye-slash");
                            icon.classList.add("bi-eye");
                        }
                    }
                });
            });

            // 2. Password Matching Validation
            const registerForm = document.getElementById("registerForm");
            const passwordInput = document.getElementById("regPassword");
            const confirmPasswordInput = document.getElementById("regConfirmPassword");
            const passwordError = document.getElementById("passwordError");

            function checkPasswordMatch() {
                if (!passwordError || !passwordInput || !confirmPasswordInput) return false;

                if (confirmPasswordInput.value.length > 0 && passwordInput.value !== confirmPasswordInput.value) {
                    passwordError.classList.remove("d-none");
                    confirmPasswordInput.classList.add("is-invalid");
                    confirmPasswordInput.classList.remove("is-valid");
                    return false;
                } else if (confirmPasswordInput.value.length > 0) {
                    passwordError.classList.add("d-none");
                    confirmPasswordInput.classList.remove("is-invalid");
                    confirmPasswordInput.classList.add("is-valid");
                    return true;
                }
                return false;
            }

            if (passwordInput && confirmPasswordInput) {
                passwordInput.addEventListener("input", checkPasswordMatch);
                confirmPasswordInput.addEventListener("input", checkPasswordMatch);
            }

            if (registerForm) {
                registerForm.addEventListener("submit", function (event) {
                    if (passwordInput.value !== confirmPasswordInput.value) {
                        event.preventDefault();
                        event.stopPropagation();
                        if (passwordError) passwordError.classList.remove("d-none");
                        confirmPasswordInput.classList.add("is-invalid");
                        confirmPasswordInput.focus();
                    }
                });
            }
        });

        function checkPhoneNumber(){
            let numbfield = document.getElementById("regPhone");
            let numb = document.getElementById("regPhone").value;
            let phonealert = document.getElementById("phoneAlert");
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

            if(ext2 === "png" || ext2 === "jpg" || ext2 === "jpeg"){
                if(ukubwa<=2){
                    document.getElementById("resumealert").style.display = "none";
                    return true;
                }
                else{
                    document.getElementById("resumealert").style.display = "block";
                    document.getElementById("resumealert").innerHTML = "Your file size should be less than 2MB!";
                    return false;
                }
            }
            else{
                document.getElementById("resumealert").style.display = "block";
                document.getElementById("resumealert").innerHTML = "Invalid file format! Only png/jpeg/jpg file formats are allowed!";
                return false;
            }
        }

        function checkApproval(){
            if(!checkPhoneNumber()){
                event.preventDefault();
                alert("Invalid Phone Number!");
            }

            if(!resumeCheck()){
                event.preventDefault();
                alert("Invalid Photo File!")
            }
        }
    </script>
</body>
</html>
