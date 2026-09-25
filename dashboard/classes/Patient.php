<?php

    require_once "Connect.php";
    require_once "Crypto.php";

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
            $emergency = $_POST['emergency'];
            $gender = $_POST['gender'];
            $birthdate = $_POST['birthdate'];
            $address = mysqli_real_escape_string($db, $_POST['address']);
            $status = "Admitted";
            $date_attended = $_POST['date_attended'];
            $time_attended = $_POST['time_attended'];
            $key = rand(100000000, 999999999);
            $admin_key = $_SESSION['userkey'];
            $department = $_POST['department'];

            $exist = false;

            $query01 = "SELECT * FROM patients WHERE firstname = '$firstname' AND secondname = '$secondname' AND lastname = '$lastname'";
            $result01 = mysqli_query($db, $query01);

            if(mysqli_num_rows($result01)>0){
                for($i=0; $i<mysqli_num_rows($result01); $i++){
                    $row = mysqli_fetch_array($result01);

                    $exist = true;
                    break;
                }
            }

            if(!$exist){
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

                $query = "INSERT INTO patients(firstname, secondname, lastname, gender, phone, emergency_contact, birthdate, address, patient_status, date_attended, time_attended, patient_key, admin_key) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?)";
                $stmt = $db->prepare($query);
                $stmt->bind_param("sssssssssssss", $firstname, $secondname, $lastname, $gender, $phone, $emergency, $birthdate, $address, $status, $date_attended, $time_attended, $key, $admin_key);
                $result = $stmt->execute();

                if($result){
                    $result_key = rand(100000000, 999999999);

                    $query00 = "INSERT INTO medical_results(patient_key, result_key) VALUES('$key','$result_key')";
                    $result00 = mysqli_query($db, $query00);

                    if($result00){
                        $doctors = [];
                        $commands = [];
                        $size = 0;

                        $no_commands = 0;

                        $query2 = "SELECT * FROM medical_officers";
                        $result2 = mysqli_query($db, $query2);

                        if(mysqli_num_rows($result2)>0){
                            for($i=0; $i<mysqli_num_rows($result2); $i++){
                                $row = mysqli_fetch_array($result2);
                                    
                                if($row['department'] == $department){
                                    $no_commands = intval($row['no_commands']);
                                    $commands[$size] = $row['no_commands'];
                                    $doctors[$size] = $row['admin_key'];
                                    $size++;
                                }
                            }
                        }
                        $no_commands += 1;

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
                        $command = "Admission";

                        $query000 = "SELECT * FROM departments WHERE dept_name = '$department'";
                        $result000 = mysqli_query($db, $query000);

                        if($result000){
                            for($i=0; $i<mysqli_num_rows($result000); $i++){
                                $row = mysqli_fetch_array($result000);

                                $dept_key = $row['dept_key'];
                            }
                        }

                        $query00 = "SELECT * FROM services";
                        $result00 = mysqli_query($db, $query00);

                        if(mysqli_num_rows($result00)>0){
                            for($i=0; $i<mysqli_num_rows($result00); $i++){
                                $row = mysqli_fetch_array($result00);

                                if($row['service_name'] === $command && $dept_key === $row['dept_key']){
                                    $amount = $row['service_price'];
                                }
                            }
                        }

                        $query4 = "INSERT INTO patient_history(patient_key, command, issued_by, issued_to, amount, command_date, command_time, status, bill_key, result_key) VALUES('$key', '$command', '$admin_key', '$issued_to', '$amount', '$date_attended', '$time_attended', 'not fulfilled', '$key2', '$result_key')";

                        $result4 = mysqli_query($db, $query4);

                        if($result4){
                            $query3 = "INSERT INTO billing(patient_key, service, amount, bill_status, bill_date, bill_time, bill_key) VALUES('$key', 'Admission', '$amount', 'pending', '$date_attended', '$time_attended', '$key2')";
                            $result3 = mysqli_query($db, $query3);

                            if($result3){
                                $query5 = "UPDATE medical_officers SET no_commands = '$no_commands' WHERE admin_key = '$issued_to'";
                                $result5 = mysqli_query($db, $query5);

                                if($result5){
                                    $msg = "success";
                                }
                                else{
                                    $msg = "Failed to add command to the medical officer!";
                                }
                            }
                            else{
                                $msg = "Failed to establish bill!";
                            }
                        }
                        else{
                            $msg = "Failed to issue command!";
                        }
                    }
                    else{
                        $msg = "Failed to open Patient's File!";
                    }
                }
                else{
                    $msg = "Failed to register patient!";
                }
            }
            else{
                $msg = "Patient already exists! Please search for him or her to admit him/her again!";
            }

            return $msg;
        }

        public function new_appointment(int $key){
            $db = parent::link_db();
            $msg = "none";

            $firstname = $_POST['firstname'];
            $secondname = $_POST['secondname'];
            $lastname = $_POST['lastname'];
            $email = $_POST['email'];
            $phone = $_POST['phone'];
            $address = mysqli_real_escape_string($db, $_POST['address']);
            $department = $_POST['department'];
            $appoint_date = $_POST['date'];
            $status = "not Admitted";
            
            $doctors = [];
            $commands = [];
            $size = 0;

            $query2 = "SELECT * FROM medical_officers";
            $result2 = mysqli_query($db, $query2);

            if(mysqli_num_rows($result2)>0){
                for($i=0; $i<mysqli_num_rows($result2); $i++){
                    $row = mysqli_fetch_array($result2);
                    
                    if($row['department'] === $department){
                        $doctors[$size] = $row['admin_key'];
                        $size++;
                    }
                }
            }

            for($j=0; $j<$size; $j++){
                $query3 = "SELECT * FROM appointments";
                $result3 = mysqli_query($db, $query3);

                $no_commands = 0;

                if(mysqli_num_rows($result3)>0){
                    for($i=0; $i<mysqli_num_rows($result3); $i++){
                        $row = mysqli_fetch_array($result3);

                        if($row['doctor'] === $doctors[$j]){
                            if($appoint_date === $row['appoint_date']){
                                $no_commands += 1;
                            }
                        }
                    }
                }
                    
                $commands[$j] = $no_commands;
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

            $doctor = $doctors[0];

            $query = "INSERT INTO appointments(firstname, secondname, lastname, email, phone, address, doctor, department, appoint_date, status, appoint_key) VALUES (?,?,?,?,?,?,?,?,?,?,?)";
            $stmt = $db->prepare($query);
            $stmt->bind_param("sssssssssss", $firstname, $secondname, $lastname, $email, $phone, $address, $doctor, $department, $appoint_date, $status, $key);
            $result = $stmt->execute();

            if($result){
                $msg = "success";
            }
            else{
                $msg = "Failed to create Appointment";
            }

            return $msg;
        }

        public function admitPatient(int $key){
            $db = parent::link_db();
            $msg = "none";

            $userkey = $_SESSION['userkey'];

            $firstname = "";
            $secondname = "";
            $lastname = "";
            $phone = "";
            $address = "";
            $department = "";
            $doctor = "";
            $date = $_POST['date_attended'];
            $time = $_POST['time_attended'];
            $gender = $_POST['gender'];
            $birthdate = $_POST['birthdate'];
            $emergency = $_POST['emergency'];

            $query = "SELECT * FROM appointments WHERE appoint_key = '$key'";
            $result = mysqli_query($db, $query);

            if(mysqli_num_rows($result)>0){
                for($i=0; $i<mysqli_num_rows($result); $i++){
                    $row = mysqli_fetch_array($result);

                    $firstname = strtoupper($row['firstname']);
                    $secondname = strtoupper($row['secondname']);
                    $lastname = strtoupper($row['lastname']);
                    $phone = $row['phone'];
                    $address = $row['address'];
                    $department = $row['department'];
                    $doctor = $row['doctor'];
                    
                }
            }

            $exists = false;
            $exists2 = false;

            $query2 = "SELECT * FROM patients";
            $result2 = mysqli_query($db, $query2);

            if(mysqli_num_rows($result2)>0){
                for($i=0; $i<mysqli_num_rows($result2); $i++){
                    $row = mysqli_fetch_array($result2);

                    if($firstname === strtoupper($row['firstname']) && $secondname === strtoupper($row['secondname']) && $lastname === strtoupper($row['lastname'])){
                        $exists = true;
                        $newkey = $row['patient_key'];
                        break;
                    }
                }
            }

            if($exists){
                $command = "Re-Admission";

                $query00 = "SELECT * FROM services";
                $result00 = mysqli_query($db, $query00);

                if(mysqli_num_rows($result00)>0){
                    for($i=0; $i<mysqli_num_rows($result00); $i++){
                        $row = mysqli_fetch_array($result00);

                        if($row['service_name'] === $command){
                            $amount = $row['service_price'];
                        }
                    }
                }

                $status = "not fulfilled";
                $key2 = rand(100000000, 999999999);

                $query00 = "SELECT * FROM medical_results WHERE patient_key = '$newkey'";
                $result00 = mysqli_query($db, $query00);

                if(mysqli_num_rows($result00)>0){
                    for($i=0; $i<mysqli_num_rows($result00); $i++){
                        $row = mysqli_fetch_array($result00);

                        if($row['file_status'] === "open"){
                            $result_key = $row['result_key'];
                            $exists2 = true;
                            break;
                        }
                    }
                }

                if(!$exists2){
                    $result_key = rand(100000000, 999999999);

                    $query000 = "INSERT INTO medical_results(patient_key, result_key) VALUES('$newkey', '$result_key')";
                    $result000 = mysqli_query($db, $query000);

                    if(!$result000){
                        $msg = "Failed to open new Patient's File!";
                        return $msg;
                    }
                }

                $query = "INSERT INTO patient_history(patient_key, command, issued_by, issued_to, amount, command_date, command_time, status, bill_key, result_key) VALUES('$newkey', '$command', '$userkey', '$doctor', '$amount', '$date', '$time', '$status', '$key2', '$result_key')";

                $result = mysqli_query($db, $query);

                if($result){

                    $query3 = "INSERT INTO billing(patient_key, service, amount, bill_status, bill_date, bill_time, bill_key) VALUES('$newkey', '$command', '$amount', 'paid', '$date', '$time', '$key2')";
                    $result3 = mysqli_query($db, $query3);

                    if($result3){
                        $query4 = "UPDATE appointments SET status = 'Admitted', appoint_key = '$newkey' WHERE appoint_key = '$key'";
                        $result4 = mysqli_query($db, $query4);

                        if($result4){
                            $msg = "success";
                        }
                        else{
                            $msg = "Failed to change Appointment Status!";
                        }
                    }
                    else{
                        $msg = "Failed to establish bill!";
                    }
                }
                else{
                    $msg = "Failed to establish command!";
                }
            }
            else{
                $status = "Admitted";

                $result_key = rand(100000000, 999999999);

                $query000 = "INSERT INTO medical_results(patient_key, result_key) VALUES('$key', '$result_key')";
                $result000 = mysqli_query($db, $query000);

                if($result000){
                    $query = "INSERT INTO patients(firstname, secondname, lastname, gender, phone, emergency_contact, birthdate, address, patient_status, date_attended, time_attended, patient_key, admin_key) VALUES('$firstname', '$secondname', '$lastname', '$gender', '$phone', '$emergency', '$birthdate', '$address', '$status', '$date', '$time', '$key', '$userkey')";
                    $result = mysqli_query($db, $query);

                    if($result){
                        $key2 = rand(100000000, 999999999);
                        $command = "Admission";

                        $query00 = "SELECT * FROM services";
                        $result00 = mysqli_query($db, $query00);

                        if(mysqli_num_rows($result00)>0){
                            for($i=0; $i<mysqli_num_rows($result00); $i++){
                                $row = mysqli_fetch_array($result00);

                                if($row['service_name'] === $command){
                                    $amount = $row['service_price'];
                                }
                            }
                        }

                        $query4 = "INSERT INTO patient_history(patient_key, command, issued_by, issued_to, amount, command_date, command_time, status, bill_key, result_key) VALUES('$key', '$command', '$userkey', '$doctor', '$amount', '$date', '$time', 'not fulfilled', '$key2', '$result_key')";

                        $result4 = mysqli_query($db, $query4);

                        if($result4){
                            $query3 = "INSERT INTO billing(patient_key, service, amount, bill_status, bill_date, bill_time, bill_key) VALUES('$key', '$command', '$amount', 'pending', '$date', '$time', '$key2')";
                            $result3 = mysqli_query($db, $query3);

                            if($result3){
                                $query4 = "UPDATE appointments SET status = 'Admitted' WHERE appoint_key = '$key'";
                                $result4 = mysqli_query($db, $query4);

                                if($result4){
                                    $msg = "success";
                                }
                                else{
                                    $msg = "Failed to change Appointment Status!";
                                }
                            }
                            else{
                                $msg = "Failed to establish bill!";
                            }
                        }
                        else{
                            $msg = "Failed to issue command!";
                        }
                    }
                    else{
                        $msg = "Failed to register patient!";
                    }
                }
                else{
                    $msg = "Failed to open new Patient's File!";
                }
            }

            return $msg;
        }

        public function readdPatient(string $key){
            $db = parent::link_db();
            $msg = "none";

            $command = "Re-Admission";
            $issued_by = $_SESSION['userkey'];
            $command_date = $_POST['cmd_date'];
            $command_time = $_POST['cmd_time'];
            $status = "not fulfilled";
            $amount = 0;
            $department = $_POST['department'];

            $doctors = [];
            $commands = [];
            $size = 0;

            $no_commands = 0;

            $query2 = "SELECT * FROM medical_officers";
            $result2 = mysqli_query($db, $query2);

            if(mysqli_num_rows($result2)>0){
                for($i=0; $i<mysqli_num_rows($result2); $i++){
                    $row = mysqli_fetch_array($result2);
                        
                    if($row['department'] == $department){
                        $no_commands = intval($row['no_commands']);
                        $commands[$size] = $row['no_commands'];
                        $doctors[$size] = $row['admin_key'];
                        $size++;
                    }
                }
            }
            $no_commands += 1;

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

            $exists2 = false;

            $query00 = "SELECT * FROM medical_results WHERE patient_key = '$key'";
            $result00 = mysqli_query($db, $query00);

            if(mysqli_num_rows($result00)>0){
                for($i=0; $i<mysqli_num_rows($result00); $i++){
                    $row = mysqli_fetch_array($result00);

                    if($row['file_status'] === "open"){
                        $result_key = $row['result_key'];
                        $exists2 = true;
                        break;
                    }
                }
            }

            if(!$exists2){
                $result_key = rand(100000000, 999999999);

                $query000 = "INSERT INTO medical_results(patient_key, result_key) VALUES('$key', '$result_key')";
                $result000 = mysqli_query($db, $query000);

                if(!$result000){
                    $msg = "Failed to open new Patient's File!";
                    return $msg;
                }
            }

            $query = "INSERT INTO patient_history(patient_key, command, issued_by, issued_to, amount, command_date, command_time, status, bill_key, result_key) VALUES('$key', '$command', '$issued_by', '$issued_to', '$amount', '$command_date', '$command_time', '$status', '$key2', '$result_key')";

            $result = mysqli_query($db, $query);

            if($result){

                $query3 = "INSERT INTO billing(patient_key, service, amount, bill_status, bill_date, bill_time, bill_key) VALUES('$key', '$command', '$amount', 'paid', '$command_date', '$command_time', '$key2')";
                $result3 = mysqli_query($db, $query3);

                if($result3){
                    $query4 = "UPDATE medical_officers SET no_commands = '$no_commands' WHERE admin_key = '$issued_to'";
                    $result4 = mysqli_query($db, $query4);

                    if($result4){
                        $msg = "success";
                    }
                    else{
                        $msg = "Failed to add command to the medical officer!";
                    }
                }
                else{
                    $msg = "Failed to establish bill!";
                }
            }
            else{
                $msg = "Failed to establish command!";
            }

            return $msg;
        }

        public function updatePatient(string $key){
            $db = parent::link_db();
            $msg = "none";

            $weight = $_POST['weight'];
            $height = $_POST['height'];
            $pressure = $_POST['pressure'];

            $query = "UPDATE patients SET weight = '$weight', height = '$height', blood_pressure = '$pressure' WHERE patient_key = '$key'";
            $result = mysqli_query($db, $query);

            if($result){
                $msg = "success";
            }
            else{
                $msg = "Failed to update Patient's details!";
            }

            return $msg;
        }

        public function create_command(string $key){
            $msg = "none";
            $db = parent::link_db();

            $command = mysqli_real_escape_string($db, $_POST['command']);
            $notes = mysqli_real_escape_string($db, $_POST['notes']);
            
            if($notes == NULL){
                $notes = "No notes posted!";
            }
            $issued_by = $_SESSION['userkey'];
            $command_date = $_POST['cmd_date'];
            $command_time = $_POST['cmd_time'];
            $status = "not fulfilled";

            $query = "SELECT * FROM services";
            $result = mysqli_query($db, $query);

            if($result){
                for($i=0; $i<mysqli_num_rows($result); $i++){
                    $row = mysqli_fetch_array($result);

                    if($command === $row['service_name']){
                        $dept_key = $row['dept_key'];
                        $amount = $row['service_price'];
                    }
                }
            }

            $query1 = "SELECT * FROM departments WHERE dept_key = '$dept_key'";
            $result1 = mysqli_query($db, $query1);

            if($result1){
                for($i=0; $i<mysqli_num_rows($result1); $i++){
                    $row = mysqli_fetch_array($result1);

                    $department = $row['dept_name'];
                }
            }

            $query0 = "SELECT * FROM medical_officers WHERE department = '$department'";
            $result0 = mysqli_query($db, $query0);

            $exist = false;
            $exist2 = false;

            if(mysqli_num_rows($result0)>0){
                $exist = true;
            }

            if($exist){
                $doctors = [];
                $commands = [];
                $size = 0;

                $no_commands = 0;

                $query2 = "SELECT * FROM medical_officers";
                $result2 = mysqli_query($db, $query2);

                if(mysqli_num_rows($result2)>0){
                    for($i=0; $i<mysqli_num_rows($result2); $i++){
                        $row = mysqli_fetch_array($result2);
                        
                        if($row['department'] == $department){
                            $no_commands = intval($row['no_commands']);
                            $commands[$size] = $row['no_commands'];
                            $doctors[$size] = $row['admin_key'];
                            $size++;
                        }
                    }
                }
                $no_commands += 1;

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

                $query00 = "SELECT * FROM medical_results WHERE patient_key = '$key'";
                $result00 = mysqli_query($db, $query00);

                if(mysqli_num_rows($result00)>0){
                    for($i=0; $i<mysqli_num_rows($result00); $i++){
                        $row = mysqli_fetch_array($result00);

                        if($row['file_status'] === "open"){
                            $result_key = $row['result_key'];
                            $exist2 = true;
                            break;
                        }
                    }
                }

                if($exist2){
                    $query = "INSERT INTO patient_history(patient_key, command, notes, issued_by, issued_to, amount, command_date, command_time, status, bill_key, result_key) VALUES(?,?,?,?,?,?,?,?,?,?,?)";
                    $stmt = $db->prepare($query);
                    $stmt->bind_param("sssssssssss", $key, $command, $notes, $issued_by, $issued_to, $amount, $command_date, $command_time, $status, $key2, $result_key);
                    $result = $stmt->execute();

                    if($result){
                        $bill_status = "pending";
                        $query3 = "INSERT INTO billing(patient_key, service, amount, bill_status, bill_date, bill_time, bill_key) VALUES(?,?,?,?,?,?,?)";
                        $stmt = $db->prepare($query3);
                        $stmt->bind_param("sssssss", $key, $command, $amount, $bill_status, $command_date, $command_time, $key2);
                        $result3 = $stmt->execute();

                        if($result3){
                            $query4 = "UPDATE medical_officers SET no_commands = '$no_commands' WHERE admin_key = '$issued_to'";
                            $result4 = mysqli_query($db, $query4);

                            if($result4){
                                $msg = "success";
                            }
                            else{
                                $msg = "Failed to add command to the medical officer!";
                            }
                        }
                        else{
                            $msg = "Failed to establish bill!";
                        }
                    }
                    else{
                        $msg = "Failed to establish command!";
                    }
                }
                else{
                    $msg = "Failed to establish command due to absence of open Patient's file!";
                }
            }
            else{
                $msg = "This service has no medical officer yet!";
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
                $msg = "success";
            }
            else{
                $msg = "Failed to fulfill Command!";
            }

            return $msg;
        }

        public function exec_Bill(string $key){
            $db = parent::link_db();
            $msg = "none";

            $query = "UPDATE billing SET bill_status = 'paid' WHERE bill_key = '$key'";
            $result = mysqli_query($db, $query);

            if($result){
                $msg = "success";
            }
            else{
                $msg = "Failed to update bill!";
            }

            return $msg;
        }

        public function addTest(int $key){
            $db = parent::link_db();
            $msg = "none";

            $crypto = new Crypto();

            $svc_key = $_GET['svc'];
            $billkey = $_GET['cmd'];
            $patient_key = $key;
            $userkey = $_SESSION['userkey'];

            $test = mysqli_real_escape_string($db,$_POST['test']);
            $results = mysqli_real_escape_string($db, $_POST['results']);
            $units = mysqli_real_escape_string($db, $_POST['units']);
            $status = $_POST['status'];
            $date = $_POST['date'];
            $time = $_POST['time'];

            $test = $crypto->encrypt($test);
            $results = $crypto->encrypt($results);
            
            if($units == NULL){
                $units = "NILL";
            }
            else{
                $units = $crypto->encrypt($units);
            }

            if(!$test || !$results || !$units){
                $msg = "Failed to encrypt data!";
                return $msg;
            }

            $test_key = rand(100000000, 999999999);

            $query0 = "SELECT * FROM medical_tests WHERE test_key = '$test_key'";
            $result0 = mysqli_query($db, $query0);

            if(mysqli_num_rows($result0)>0){
                for($i=0; $i<mysqli_num_rows($result0); $i++){
                    $row = mysqli_fetch_array($result0);

                    $test_key = rand(100000000, 999999999);
                }
            }

            $query = "INSERT INTO medical_tests(patient_key, admin_key, bill_key, service_key, test, result, unit, test_status, test_date, test_time, test_key) VALUES(?,?,?,?,?,?,?,?,?,?,?)";
            $stmt = $db->prepare($query);
            $stmt->bind_param("sssssssssss", $patient_key, $userkey, $billkey, $svc_key, $test, $results, $units, $status, $date, $time, $test_key);
            $result = $stmt->execute();

            if($result){
                $msg = "success";
            }
            else{
                $msg = "Failed to add test!";
            }

            return $msg;
        }

        public function updateTest(int $key){
            $db = parent::link_db();
            $msg = "none";

            $crypto = new Crypto();

            $test = $_GET['test'];
            $test_details = $crypto->encrypt(mysqli_real_escape_string($db, $_POST['test']));
            $test_status = $_POST['status'];
            $test_results = $crypto->encrypt(mysqli_real_escape_string($db, $_POST['results']));
            $units = mysqli_real_escape_string($db, $_POST['units']);
            $userkey = $_SESSION['userkey'];
            $date = $_POST['date'];
            $time = $_POST['time'];

            if($units == NULL){
                $units = "NILL";
            }
            else{
                $units = $crypto->encrypt($units);
            }

            $query = "UPDATE medical_tests SET admin_key = ?, test = ?, result = ?, unit = ?, test_status = ?, test_date = ?, test_time = ? WHERE patient_key = '$key' AND test_key = '$test'";
            $stmt = $db->prepare($query);
            $stmt->bind_param("sssssss", $userkey, $test_details, $test_results, $units, $test_status, $date, $time);
            $result = $stmt->execute();

            if($result){
                $msg = "success";
            }
            else{
                $msg = "Failed to update Test!";
            }

            return $msg;
        }

        public function addDiagnosis(int $key){
            $db = parent::link_db();
            $msg = "none";

            $encrypt = new Crypto();
            $userkey = $_SESSION['userkey'];

            $result_key = $_GET['res'];
            $symptoms = $encrypt->encrypt(mysqli_real_escape_string($db, $_POST['symptoms']));
            $diagnosis = $encrypt->encrypt(mysqli_real_escape_string($db, $_POST['diagnosis']));

            $query = "UPDATE medical_results SET opened_by = ?, symptoms = ?, diagnosis = ? WHERE patient_key = '$key' AND result_key = '$result_key'";
            $stmt = $db->prepare($query);
            $stmt->bind_param("sss", $userkey, $symptoms, $diagnosis);
            $result = $stmt->execute();

            if($result){
                $msg = "success";
            }
            else{
                $msg = "Failed to add diagnosis and symptoms!";
            }

            return $msg;
        }

        public function closeFile(int $key){
            $db = parent::link_db();
            $msg = "none";

            $encrypt = new Crypto();
            $userkey = $_SESSION['userkey'];

            $result_key = $_GET['res'];
            $notes = $encrypt->encrypt(mysqli_real_escape_string($db, $_POST['notes']));
            $date = $_POST['date'];
            $time = $_POST['time'];
            $status = "closed";

            $query = "UPDATE medical_results SET closed_by = ?, file_status = ?, notes = ?, result_date = ?, result_time = ? WHERE patient_key = '$key' AND result_key = '$result_key'";
            $stmt = $db->prepare($query);
            $stmt->bind_param("sssss", $userkey, $status, $notes, $date, $time);
            $result = $stmt->execute();

            if($result){
                $msg = "success";
            }
            else{
                $msg = "Failed to close Patient's File!";
            }

            return $msg;
        }
    }