<?php

    require_once "Connect.php";

    ini_set('display_errors', 1);
    ini_set('display_start_up_errors', 1);
    error_reporting(E_ALL);

    class Admin extends Connect{
        private string $userkey;

        public function __construct(string $userkey){
            $this->userkey = $userkey;
        }

        public function approveEmployee(){
            $key = $this->userkey;
            $db = parent::link_db();
            $department = $_POST['department'];

            $msg = "none";

            if(!isset($department)){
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

            $licensefile = $_FILES['license']['tmp_name'];
            $licensename = "license_".$key.".pdf"; 
            $license = "../media/documents/license/".$licensename;
            $license2 = "media/documents/license/".$licensename;
            $resumefile = $_FILES['resume']['tmp_name'];
            $resumename = "resume_".$key.".pdf";
            $resume = "../media/documents/resume/".$resumename;
            $resume2 = "media/documents/resume/".$resumename;

            $success1 = move_uploaded_file($licensefile, $license);
            $success2 = move_uploaded_file($resumefile, $resume);
            
            if($success1 && $success2){
                $query = "INSERT INTO medical_officers(admin_key, department, birthdate, license, resume, status) VALUES('$key', '$department', '$birthdate', '$license2', '$resume2', '$status')";
                $result = mysqli_query($db, $query);

                if($result){
                    $query2 = "UPDATE admin SET status = 'Approved' WHERE admin_key = '$key'";
                    $result2 = mysqli_query($db, $query2);
                    
                    if($result2){
                        $msg = "success";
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
    }