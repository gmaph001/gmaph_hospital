<?php

    require_once "Connect.php";

    ini_set('display_errors', 1);
    ini_set('display_start_up_errors', 1);
    error_reporting(E_ALL);

    class User extends Connect{
        
        public function login(string $username, string $password){
            $db = parent::link_db();
            $username = mysqli_real_escape_string($db, $username);
            $password = mysqli_real_escape_string($db, $password);

            $stmt = $db->prepare("SELECT * FROM admin WHERE username = ? OR email = ?");
            $stmt->bind_param('ss', $username, $username);
            $stmt->execute();

            $result = $stmt->get_result();

            $check = false;
            $msg = "none";

            if(mysqli_num_rows($result)>0){
                for($i=0; $i<mysqli_num_rows($result); $i++){
                    $row = mysqli_fetch_array($result);

                    if($username === $row['username'] || $username === $row['email']){
                        $hashed = $row['password'];
                        $userkey = $row['admin_key'];

                        $check_pass = password_verify($password, $hashed);

                        if($check_pass){
                            if(isset($_SESSION['userkey'])){
                                session_unset();
                                session_destroy();
                                session_abort();

                            }

                            session_start();
                            session_regenerate_id(true);
                            session_set_cookie_params(0);

                            $_SESSION['userkey'] = $userkey;
                            $_SESSION['user_ID'] = $_SERVER['HTTP_USER_AGENT'];
                            $token = bin2hex(random_bytes(32));
                            $_SESSION['ses_token'] = $token;

                            $query2 = "UPDATE admin SET admin_token = '$token' WHERE admin_key = '$userkey'";
                            $result2 = mysqli_query($db, $query2);

                            if($result2){
                                $check = true;
                            }
                            else{
                                $msg = "Failed to update token!";
                            }
                        }
                    }
                }
            }
            
            if($check){
                $msg = "success";
            }
            else{
                $msg = "Incorrect Username/Password!";
            }

            return $msg;

        }

        public function register(string $username, string $email, string $password){
            $db = parent::link_db();
            $firstname = mysqli_real_escape_string($db, $_POST['firstname']);
            $secondname = mysqli_real_escape_string($db, $_POST['secondname']);
            $lastname = mysqli_real_escape_string($db, $_POST['lastname']);
            $username = mysqli_real_escape_string($db, $username);
            $email = mysqli_real_escape_string($db, $email);
            $password = mysqli_real_escape_string($db, $password);
            $password = password_hash($password, PASSWORD_DEFAULT);
            $photo = "media/images/prof_pics/login.png";
            $role = $_POST['role'];
            $phone = $_POST['phone'];
            $status = "Approved";
            $date = $_POST['date'];
            $time = $_POST['time'];
            $check = False;
            $msg = "none";

            if($role === "Director"){
                $query0 = "SELECT * FROM admin";
                $result0 = mysqli_query($db, $query0);

                if(mysqli_num_rows($result0)>0){
                    for($i=0; $i<mysqli_num_rows($result0); $i++){
                        $row = mysqli_fetch_array($result0);

                        if($row['role'] === "Director"){
                            $msg = "Sorry! You cannot have the role of Director!";
                            $check = True;
                            break;
                        }
                    }
                }
                else{
                    $status = "Approved";
                }
            }
            else{
                $status = "Waiting Director Approval";
            }

            $duplicate = False;
            
            if(!$check){
                $key = rand(100000000, 999999999);
                $token = bin2hex(random_bytes(32));

                $query1 = "SELECT * FROM admin";
                $result1 = mysqli_query($db, $query1);

                if(mysqli_num_rows($result1)>0){
                    for($i=0; $i<mysqli_num_rows($result1); $i++){
                        $row = mysqli_fetch_array($result1);

                        if($row['admin_key'] === $key){
                            $key = rand(100000000, 999999999);
                        }
        
                        if($row['email'] === $email){
                            $msg = "Sorry! This email is already used by another user, please use another email!";
                            $duplicate = True;
                            break;
                        }

                        if($row['username'] === $username){
                            $msg = "Sorry! This username is already used by another user, please use another username!";
                            $duplicate = True;
                            break;
                        }
                    }
                }

                if(!$duplicate){
                    $query = "INSERT INTO admin(username, firstname, secondname, lastname, email, phone, password, photo, role, status, date_joined, time_joined, admin_key, admin_token) VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

                    $stmt = $db->prepare($query);
                    $stmt->bind_param("ssssssssssssss", $username, $firstname, $secondname, $lastname, $email, $phone, $password, $photo, $role, $status, $date, $time, $key, $token);
                    $result = $stmt->execute();

                    if($result){
                        session_start();
                        session_regenerate_id();

                        $_SESSION['user_ID'] = $_SERVER['HTTP_USER_AGENT'];
                        $_SESSION['userkey'] = $key;
                        $_SESSION['ses_token'] = $token;

                        $msg = "success";
                    }
                    else{
                        $msg = "Failed to register User!";
                    }
                }
            }

            return $msg;

        }

        public function update_profile(){
            $db = parent::link_db();
            $msg = "none";

            $userkey = $_SESSION['userkey'];

            $firstname = $_POST['firstname'];
            $secondname = $_POST['secondname'];
            $lastname = $_POST['lastname'];
            $phone = $_POST['phone'];

            $photofile = $_FILES['photo']['tmp_name'];
            $photoname = $_FILES['photo']['name'];
            if($photoname != NULL){
                $photo = "../media/images/prof_pics/".$photoname;
                $photo2 = "media/images/prof_pics/".$photoname;

                $success = move_uploaded_file($photofile, $photo);

                if($success){
                    $query = "UPDATE admin SET firstname = '$firstname', secondname = '$secondname', lastname = '$lastname', phone = '$phone', photo = '$photo2' WHERE admin_key = '$userkey'";
                    $result = mysqli_query($db, $query);

                    if($result){
                        $msg = "success";
                    }
                    else{
                        $msg = "Failed to update user!";
                    }
                }
                else{
                    $msg = "Failed to upload profile photo!";
                }
            }
            else{
                $photo2 = "media/images/prof_pics/login.png";

                $query = "UPDATE admin SET firstname = '$firstname', secondname = '$secondname', lastname = '$lastname', phone = '$phone', photo = '$photo2' WHERE admin_key = '$userkey'";
                $result = mysqli_query($db, $query);

                if($result){
                    $msg = "success";
                }
                else{
                    $msg = "Failed to update user!";
                }

            }
            

            return $msg;
        }

        public function update_password(){
            $db = parent::link_db();
            $msg = "none";

            $userkey = $_SESSION['userkey'];

            $old = $_POST['oldpassword'];
            $new = $_POST['password'];

            $query = "SELECT * FROM admin WHERE admin_key = '$userkey'";
            $result = mysqli_query($db, $query);

            if($result){
                for($i=0; $i<mysqli_num_rows($result); $i++){
                    $row = mysqli_fetch_array($result);

                    $hashed = $row['password'];
                }
            }

            $check = password_verify($old, $hashed);

            if($check){
                $password = password_hash($new, PASSWORD_DEFAULT);

                $query2 = "UPDATE admin SET password = '$password' WHERE admin_key = '$userkey'";
                $result2 = mysqli_query($db, $query2);

                if($result2){
                    $msg = "success";
                }
                else{
                    $msg = "Failed to update password!";
                }
            }
            else{
                $msg = "Incorrect Old Password";
            }

            return $msg;
        }

        public function check_session(){

            $db = parent::link_db();
            $check = false;
            
            if(isset($_SESSION['user_ID']) && isset($_SESSION['userkey']) && isset($_SESSION['ses_token'])){
                $userkey = $_SESSION['userkey'];
                $token = $_SESSION['ses_token'];

                $query = "SELECT * FROM admin";
                $result = mysqli_query($db, $query);

                for($i=0; $i<mysqli_num_rows($result); $i++){
                    $row = mysqli_fetch_array($result);

                    if($userkey == $row['admin_key'] && $token == $row['admin_token']){
                        $check = true;
                        break;
                    }
                }
                
            }

            return $check;
        }

        public function verify_session(int $patient_key){
            $db = parent::link_db();
            $check = false;

            if(isset($_SESSION['user_ID']) && isset($_SESSION['userkey']) && isset($_SESSION['ses_token'])){
                $userkey = $_SESSION['userkey'];
                $token = $_SESSION['ses_token'];

                $query = "SELECT * FROM results_viewers WHERE view_token = '$token'";
                $result = mysqli_query($db, $query);

                $exist = false;

                if($result){
                    for($i=0; $i<mysqli_num_rows($result); $i++){
                        $row = mysqli_fetch_array($result);

                        if($patient_key == $row['patient_key'] && $token == $row['view_token']){
                            $key = $row['admin_key'];
                            $exist = true;
                            break;
                        }
                    }
                }

                if($exist){
                    $query2 = "SELECT * FROM admin WHERE admin_key = '$key'";
                    $result2 = mysqli_query($db, $query2);

                    if($result2){
                        for($i=0; $i<mysqli_num_rows($result2); $i++){
                            $row = mysqli_fetch_array($result2);

                            if($key == $userkey){
                                $check = true;
                            }
                        }
                    }
                }
            }

            return $check;
        }

        public function logout(){
            $db = parent::link_db();
            $msg = "none";
            
            if(isset($_POST['userkey'])){
                $userkey = $_POST['userkey'];

                session_destroy();
                session_unset();
                session_abort();

                $_SESSION['userkey'] = "none";
                $_SESSION['user_ID'] = "unset";
                $_SESSION['ses_token'] = "destroy";

                if($_SESSION['userkey'] === "none" && $_SESSION['user_ID'] === "unset" && $_SESSION['ses_token'] === "destroy"){
                    $token = "none";

                    $query = "UPDATE admin SET admin_token = 'none' WHERE admin_key = '$userkey'";
                    $result = mysqli_query($db, $query);

                    if($result){
                        $msg = "success";
                    }
                    else{
                        $msg = "Failed to destroy token!";
                    }
                }
                else{
                    $msg = "Failed to logout successfully!";
                }
            }
            else{
                session_destroy();
                session_unset();
                session_abort();
                
                $msg = "success";
            }
            return $msg;
        }

        public function logout_result_viewer(int $key){
            $db = parent::link_db();
            $msg = "none";

            $userkey = $_SESSION['userkey'];

            $token = bin2hex(random_bytes(32));

            $query = "SELECT * FROM results_viewers WHERE admin_key = '$userkey' AND patient_key = '$key'";
            $result = mysqli_query($db, $query);

            if($result){
                for($i=0; $i<mysqli_num_rows($result); $i++){
                    $row = mysqli_fetch_array($result);

                    if($row['view_token'] === $token){
                        $token = bin2hex(random_bytes(32));
                    }
                }
            }

            $query2 = "UPDATE admin SET admin_token = '$token' WHERE admin_key = '$userkey'";
            $result2 = mysqli_query($db, $query2);

            if($result2){
                $_SESSION['ses_token'] = $token;
                $msg = "success";
            }
            else{
                $msg = "Failed to terminate viewing session!";
            }

            return $msg;
        }

    }