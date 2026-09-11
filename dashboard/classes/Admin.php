<?php

    require_once "Connect.php";
    require_once "User.php";

    ini_set('display_errors', 1);
    ini_set('display_start_up_errors', 1);
    error_reporting(E_ALL);

    class Admin extends Connect{
        private string $userkey;

        public function __construct(string $userkey){
            $this->userkey = $userkey;
        }

        public function createDept(){
            $db = parent::link_db();
            $key = $this->userkey;
            $msg = "none";

            $name = mysqli_real_escape_string($db, $_POST['name']);
            $title = mysqli_real_escape_string($db, $_POST['title']);

            $exist = false;

            $query0 = "SELECT * FROM departments";
            $result0 = mysqli_query($db, $query0);

            if(mysqli_num_rows($result0)>0){
                for($i=0; $i<mysqli_num_rows($result0); $i++){
                    $row = mysqli_fetch_array($result0);

                    if(strtoupper($name) === strtoupper($row['dept_name'])){
                        $msg = "Department already exists!";
                        $exist = true;
                        break;
                    }
                }
            }

            if(!$exist){
                $key2 = rand(100000000, 999999999);

                $query0 = "SELECT * FROM departments";
                $result0 = mysqli_query($db, $query0);

                if(mysqli_num_rows($result0)>0){
                    for($i=0; $i<mysqli_num_rows($result0); $i++){
                        $row = mysqli_fetch_array($result0);

                        if($key2 === $row['dept_key']){
                            $key2 = rand(100000000, 999999999);
                        }
                    }
                }

                $date = $_POST['date'];
                $time = $_POST['time'];

                $query = "INSERT INTO departments(dept_title, dept_name, date_created, time_created, dept_key) VALUES(?,?,?,?,?)";
                $stmt = $db->prepare($query);
                $stmt->bind_param("sssss", $title, $name, $date, $time, $key2);
                $result = $stmt->execute();

                if($result){
                    $msg = "success";
                }
                else{
                    $msg = "Failed to create department!";
                }
            }

            return $msg;
        }

        public function approveEmployee(){
            $key = $this->userkey;
            $db = parent::link_db();
            
            $msg = "none";
            
            $department = $_POST['name'];

            if(!isset($_POST['name'])){
                $query0 = "SELECT * FROM admin WHERE admin_key = '$key'";
                $result0 = mysqli_query($db, $query0);

                if($result0){
                    for($i=0; $i<mysqli_num_rows($result0); $i++){
                        $row = mysqli_fetch_array($result0);

                        if($row['admin_key'] == $key){
                            $department = $row['role'];
                        }
                    }
                }
            }
            
            
            $birthdate = $_POST['birthdate'];
            $status = $_POST['status'];
            $date = $_POST['date'];
            $time = $_POST['time'];

            $exist = false;
            $members = 0;

            $licensefile = $_FILES['license']['tmp_name'];
            $licensename = "license_".$key.".pdf"; 
            $license = "../media/documents/license/".$licensename;
            $license2 = "media/documents/license/".$licensename;
            $resumefile = $_FILES['resume']['tmp_name'];
            $resumename = "resume_".$key.".pdf";
            $resume = "../media/documents/resume/".$resumename;
            $resume2 = "media/documents/resume/".$resumename;

            $query00 = "SELECT * FROM departments WHERE dept_name = '$department'";
            $result00 = mysqli_query($db, $query00);

            if($result00){
                for($i=0; $i<mysqli_num_rows($result00); $i++){
                    $row = mysqli_fetch_array($result00);

                    if($row['dept_head'] != NULL){
                        $exist = true;
                    }
                }
            }

            if($status === "HOD" && $exist){
                $status = "Normal";
            }

            $success1 = move_uploaded_file($licensefile, $license);
            $success2 = move_uploaded_file($resumefile, $resume);
            
            if($success1 && $success2){
                $query = "INSERT INTO medical_officers(admin_key, department, birthdate, license, resume, status) VALUES(?,?,?,?,?,?)";
                $stmt = $db->prepare($query);
                $stmt->bind_param("ssssss", $key, $department, $birthdate, $license2, $resume2, $status);
                $result = $stmt->execute();

                if($result){
                    $query2 = "UPDATE admin SET status = 'Approved', date_joined = '$date', time_joined = '$time' WHERE admin_key = '$key'";
                    $result2 = mysqli_query($db, $query2);
                    
                    if($result2){
                        $query3 = "SELECT * FROM departments WHERE dept_name = '$department'";
                        $result3 = mysqli_query($db, $query3);

                        if(mysqli_num_rows($result3)>0){
                            for($i=0; $i<mysqli_num_rows($result3); $i++){
                                $row = mysqli_fetch_array($result3);

                                if($row['dept_members'] != NULL){
                                    $members = intval($row['dept_members']);
                                }
                            }
                        }

                        $members += 1;

                        $query4 = "UPDATE departments SET dept_members = '$members' WHERE dept_name = '$department'";
                        $result4 = mysqli_query($db, $query4);

                        if($result4){
                            if($status === "HOD"){
                                $query5 = "UPDATE departments SET dept_head = '$key' WHERE dept_name = '$department'";
                                $result5 = mysqli_query($db, $query5);

                                if($result5){
                                    $msg = "success";
                                }
                                else{
                                    $msg = "Failed to add Head of Department to the department!";
                                }
                            }
                            else{
                                $msg = "success";
                            }
                        }
                        else{
                            $msg = "Failed to add member to the department!";
                        }
                    }
                    else{
                        $msg = "Failed to update Employee's status!";
                    }
                }
                else{
                    $msg = "Failed to Approve the Employee with key: $key";
                }
            }
            else{
                $msg = "Failed to upload files!";
            }

            return $msg;
        }

        public function deleteUser(string $key){
            $db = parent::link_db();
            $msg = "none";
            $userkey = $this->userkey;
            $permitted = false;

            $query = "SELECT * FROM admin";
            $result = mysqli_query($db, $query);

            if(mysqli_num_rows($result)>0){
                for($i=0; $i<mysqli_num_rows($result); $i++){
                    $row = mysqli_fetch_array($result);

                    if($userkey === $row['admin_key']){
                        if($row['role'] === "Director"){
                            $permitted = true;
                            break;
                        }
                    }
                }
            }

            if($permitted){
                $query2 = "DELETE FROM admin WHERE admin_key = '$key'";
                $result2 = mysqli_query($db, $query2);

                if($result2){
                    $msg = "success";
                }
                else{
                    $msg = "Failed to reject the user!";
                }
            }
            else{
                $msg = "You have no permission to reject application!";
            }

            return $msg;
        }

        public function createSvc(){
            $db = parent::link_db();
            $key = $this->userkey;
            $msg = "none";

            $name = mysqli_real_escape_string($db, $_POST['name']);
            $price = mysqli_real_escape_string($db, $_POST['price']);

            $price = intval($price);
            $exist = false;

            if($price>=0){
                $svc_key = rand(100000000, 999999999);

                $query0 = "SELECT * FROM services";
                $result0 = mysqli_query($db, $query0);

                if(mysqli_num_rows($result0)>0){
                    for($i=0; $i<mysqli_num_rows($result0); $i++){
                        $row = mysqli_fetch_array($result0);

                        if($name === $row['service_name'] && $key === $row['dept_key']){
                            $exist = true;
                            break;
                        }
                    }
                }

                if(!$exist){
                    $query = "INSERT INTO services(service_name, dept_key, service_price, service_key) VALUES(?,?,?,?)";
                    $stmt = $db->prepare($query);
                    $stmt->bind_param("ssss", $name, $key, $price, $svc_key);
                    $result = $stmt->execute();

                    if($result){
                        $msg = "success";
                    }
                    else{
                        $msg = "Failed to add Service!";
                    }
                }
                else{
                    $msg = "Service for this department already exists!";
                }
            }
            else{
                $msg = "The Price of any service must be greater than TZS. 0!";
            }

            return $msg;
        }

        public function updateSvc(){
            $db = parent::link_db();
            $key = $this->userkey;
            $msg = "none";

            $name = mysqli_real_escape_string($db, $_POST['name']);
            $price = intval(mysqli_real_escape_string($db, $_POST['price']));

            if($price>=0){
                $query = "UPDATE services SET service_name = '$name', service_price = '$price' WHERE service_key = $key";
                $result = mysqli_query($db, $query);

                if($result){
                    $msg = "success";
                }
                else{
                    $msg = "Failed to update service details!";
                }
            }
            else{
                $msg = "The price of any service must be equal or greater than TZS. 0!";
            }

            return $msg;
        }

        public function view_results(){
            $db = parent::link_db();
            $msg = "none";
            $patient_key = $this->userkey;

            $admin_key = $_SESSION['userkey'];
            $password = $_POST['password'];
            $date = $_POST['date'];
            $time = $_POST['time'];

            $query = "SELECT * FROM admin WHERE admin_key = '$admin_key'";
            $result = mysqli_query($db, $query);

            if($result){
                for($i=0; $i<mysqli_num_rows($result); $i++){
                    $row = mysqli_fetch_array($result);
                    $username = $row['username'];
                }
            }

            $user = new User();
            $login_msg = $user->login($username, $password);

            if($login_msg === "success"){
                $token = $_SESSION['ses_token'];
                $query2 = "INSERT INTO results_viewers(patient_key, admin_key, view_token, view_date, view_time) VALUES(?,?,?,?,?)";
                $stmt = $db->prepare($query2);
                $stmt->bind_param("sssss", $patient_key, $admin_key, $token, $date, $time);
                $result2 = $stmt->execute();

                if($result2){
                    $msg = "success";
                }
                else{
                    $msg = "Failed to add viewer!";
                }
            }
            else{
                $msg = $login_msg;
            }

            return $msg;
        }
    }