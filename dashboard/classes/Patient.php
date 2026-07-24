<?php

    require_once "Connect.php";

    ini_set('display_errors', 1);
    ini_set('display_start_up_errors', 1);
    error_reporting(E_ALL);

    class Patient extends Connect{
        public function addPatient(){
            $msg = "none";
            
            $db = parent::link_db();

            $firstname = $_POST['firstname'];
            $secondname = $_POST['secondname'];
            $lastname = $_POST['lastname'];
            $phone = $_POST['phone'];
            $address = $_POST['address'];
            $status = "Admitted";
            $date_attended = $_POST['date_attended'];
            $time_attended = $_POST['time_attended'];
            $key = rand(100000000, 999999999);
            $admin_key = $_SESSION['userkey'];
            $department = $_POST['department'];

            $doctors = [];
            $commands = [];
            $size = 0;

            $query0 = "SELECT * FROM patients WHERE patient_key = '$key'";
            $result0 = mysqli_query($db, $query0);

            if(mysqli_num_rows($result0)>0){
                for($i=0; $i<mysqli_num_rows($result0); $i++){
                    $row = mysqli_fetch_array($result0);

                    if($key == $row['patient_key']){
                        $key = rand(100000000, 999999999);
                    }
                }
            }

            $query = "INSERT INTO patients(firstname, secondname, lastname, phone, address, patient_status, date_attended, time_attended, patient_key, admin_key) VALUES('$firstname', '$secondname', '$lastname', '$phone', '$address', '$status', '$date_attended', '$time_attended', '$key', '$admin_key')";
            $result = mysqli_query($db, $query);

            if($result){
                $query2 = "SELECT * FROM medical_officers";
                $result2 = mysqli_query($db, $query2);

                if(mysqli_num_rows($result2)>0){
                    for($i=0; $i<mysqli_num_rows($result2); $i++){
                        $row = mysqli_fetch_array($result2);
                        
                        if($row['department'] == $department){
                            echo "$department <br>";
                            $doctors[$size] = $row['admin_key'];
                            $size++;
                        }
                    }
                }

                for($j=0; $j<$size; $j++){
                    $query3 = "SELECT * FROM patient_history";
                    $result3 = mysqli_query($db, $query3);

                    $no_commands = 0;

                    if(mysqli_num_rows($result3)>0){
                        for($i=0; $i<mysqli_num_rows($result3); $i++){
                            $row = mysqli_fetch_array($result3);

                            if($row['issued_to'] === $doctors[$j]){
                                if($date_attended === $row['command_date']){
                                    $no_commands += 1;
                                }
                            }
                        }
                    }
                    
                    $commands[$j] = $no_commands;
                }

                for($i=0; $i<$size; $i++){
                    echo "$doctors[$i] : $commands[$i]<br>";
                }

                for($i=0; $i<$size-1; $i++){
                    for($j=$i+1; $j<$size; $j++){
                        if($commands[$i]>$commands[$j]){
                            $temp = $commands[$i];
                            $temp2 = $doctors[$i];
                            $commands[$i] = $commands[$j];
                            $doctors[$i] = $doctors[$j];
                            $commands[$j] = $temp;
                            $doctors[$j] = $temp2;
                        }
                    }
                }

                $key2 = rand(100000000, 999999999);

                $issued_to = $doctors[0];
                $amount = 5000;

                $query4 = "INSERT INTO patient_history(patient_key, command, issued_by, issued_to, amount, command_date, command_time, status, bill_key) VALUES('$key', 'Admission', '$admin_key', '$issued_to', '$amount', '$date_attended', '$time_attended', 'not fulfilled', '$key2')";

                $result4 = mysqli_query($db, $query4);

                if($result4){
                    $msg = "success";
                }
                else{
                    $msg = "Failed to issue command!";
                }
            }
            else{
                $msg = "Failed to register patient!";
            }

            return $msg;
        }

        public function exec_Command(string $key){
            $msg = "none";
            $db = parent::link_db();

            $fulfill_date = $_POST['fulfill_date'];
            $fulfill_time = $_POST['fulfill_time'];

            $query = "UPDATE patient_history SET fulfill_date = '$fulfill_date', fulfill_time = '$fulfill_time', status = 'fulfilled' WHERE bill_key = '$key'";
            $result = mysqli_query($db, $query);

            if($result){
                $query2 = "SELECT * FROM patient_history";
                $result2 = mysqli_query($db, $query2);

                if($result2){
                    for($i=0; $i<mysqli_num_rows($result2); $i++){
                        $row = mysqli_fetcH_array($result2);

                        if($row['bill_key'] === $key){
                            $command = $row['command'];
                            $patient_key = $row['patient_key'];
                            $amount = $row['amount'];
                        }
                    }
                }

                $query3 = "INSERT INTO billing(patient_key, service, amount, bill_status, bill_date, bill_time, bill_key) VALUES('$patient_key', '$command', '$amount', 'pending', '$fulfill_date', '$fulfill_time', '$key')";
                $result3 = mysqli_query($db, $query3);

                if($result3){
                    $msg = "success";
                }
                else{
                    $msg = "Failed to establish bill!";
                }
            }
            else{
                $msg = "Failed to fulfill Command!";
            }

            return $msg;
        }
    }