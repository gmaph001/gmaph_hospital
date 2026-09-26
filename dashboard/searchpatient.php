<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="adminHMD professional admin dashboard template">
  <title>Tables | adminHMD</title>

  <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="../assets/vendors/bootstrap-icons/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
  
    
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
        $input = $_POST['input']."%";

        $patient_ID = [];
        $firstname = [];
        $secondname = [];
        $lastname = [];
        $gender = [];
        $emergency = [];
        $phone = [];
        $birthdate = [];
        $address = [];
        $height = [];
        $weight = [];
        $blood_pressure = [];
        $patient_status = [];
        $date_attended = [];
        $time_attended = [];
        $patient_key = [];
        $bill_status = [];
        $size = 0;

        $query = "SELECT * FROM admin";
        $result = mysqli_query($db, $query);

        if(mysqli_num_rows($result)>0){
            for($i=0; $i<mysqli_num_rows($result); $i++){
                $row = mysqli_fetch_array($result);

                if($row['admin_key'] == $userkey && $row['admin_token'] === $token){
                    $role = $row['role'];
                    $status = $row['status'];
                }
            }
        }

        $query2 = "SELECT * FROM patients WHERE patient_ID LIKE ? OR firstname LIKE ? OR secondname LIKE ? OR lastname LIKE ?";
        $stmt = $db->prepare($query2);
        $stmt->bind_param('ssss', $input, $input, $input, $input);
        $stmt->execute();
        $result2 = $stmt->get_result();

        if(mysqli_num_rows($result2)>0){
            for($i=0; $i<mysqli_num_rows($result2); $i++){
                $row = mysqli_fetch_array($result2);

                $patient_ID[$size] = $row['patient_ID'];
                $firstname[$size] = $row['firstname'];
                $secondname[$size] = $row['secondname'];
                $lastname[$size] = $row['lastname'];
                $gender[$size] = $row['gender'];
                $phone[$size] = $row['phone'];
                $emergency[$size] = $row['emergency_contact'];
                $birthdate[$size] = $row['birthdate'];
                $address[$size] = $row['address'];
                $weight[$size] = $row['weight'];
                $height[$size] = $row['height'];
                $blood_pressure[$size] = $row['blood_pressure'];
                $date_attended[$size] = $row['date_attended'];
                $time_attended[$size] = $row['time_attended'];
                $patient_key[$size] = $row['patient_key'];
                $bill_key = 0;

                $query3 = "SELECT * FROM patient_history WHERE patient_key = '$patient_key[$size]'";
                $result3 = mysqli_query($db, $query3);

                if($result3){
                    for($j=0; $j<mysqli_num_rows($result3); $j++){
                        $row2 = mysqli_fetch_array($result3);

                        if($row2['command'] === "Admission" || $row2['command'] === "Re-Admission"){
                            $patient_status[$size] = $row2['status'];
                            $bill_key = $row2['bill_key'];
                        }
                        
                    }
                }

                $query4 = "SELECT * FROM billing WHERE bill_key = '$bill_key'";
                $result4 = mysqli_query($db, $query4);

                if($result4){
                    for($j=0; $j<mysqli_num_rows($result4); $j++){
                        $row3 = mysqli_fetch_array($result4);

                        if($bill_key === $row3['bill_key']){
                            $bill_status[$size] = $row3['bill_status'];
                        }
                    }
                }

                $size++;
            }
        }

        if($role === "Receptionist" || $role === "Cashier"){
    ?>
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">PATIENT'S ID</th>
                        <th scope="col">FIRST NAME</th>
                        <th scope="col">SECOND NAME</th>
                        <th scope="col">LAST NAME</th>
                        <th scope="col">GENDER</th>
                        <th scope="col">PHONE</th>
                        <th scope="col">EMERGENCY</th>
                        <th scope="col">BIRTH DATE</th>
                        <th scope="col">ADDRESS</th>
                        <th scope="col">DATE ADMITTED</th>
                        <th scope="col">TIME ADMITTED</th>
                        <th scope="col">PATIENT STATUS</th>
                        <th scope="col">BILL STATUS</th>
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
                                            <td>$patient_ID[$i]</td>
                                            <td>$firstname[$i]</td>
                                            <td>$secondname[$i]</td>
                                            <td>$lastname[$i]</td>
                                            <td>$gender[$i]</td>
                                            <td>$phone[$i]</td>
                                            <td>$emergency[$i]</td>
                                            <td>$birthdate[$i]</td>
                                            <td>$address[$i]</td>
                                            <td>$date_attended[$i]</td>
                                            <td>$time_attended[$i]</td>
                                    ";
                                if($patient_status[$i] === "fulfilled"){
                                    echo 
                                        "
                                                <td><span class='badge text-bg-success'>Attended</span></td>
                                        ";
                                }
                                else{
                                    echo 
                                        "
                                            <td><span class='badge text-bg-warning'>Not Attended</span></td>
                                        ";
                                }
                                if($bill_status[$i] === "paid"){
                                    echo 
                                        "
                                            <td><span class='badge text-bg-success'>$bill_status[$i]</span></td>
                                        ";
                                    if($role === "Nurse" || $role === "Doctor"){
                                        echo 
                                            "
                                                <td class='text-center'><a class='btn btn-light btn-sm' href='patient-details.php?key=$patient_key[$i]'>view</a></td>
                                            </tr>
                                            ";
                                    }
                                    else{
                                        if($role === "Receptionist" && $patient_status[$i] === "fulfilled"){
                                            echo 
                                                "
                                                    <td class='text-center'><a class='btn btn-light btn-sm' href='readd_patient.php?key=$patient_key[$i]'>Re-Admit</a></td>
                                                </tr>
                                                ";
                                        }
                                        else{
                                            echo 
                                            "
                                                <td class='text-center'>None</td>
                                            </tr>
                                            ";
                                        }
                                    }
                                }
                                else{
                                    echo 
                                        "
                                            <td><span class='badge text-bg-warning'>$bill_status[$i]</span></td>
                                            <td class='text-center'>None</td>
                                        </tr>
                                        ";
                                }
                                
                            }
                        }
                        else{
                            echo 
                                "
                                    <tr>
                                        <td style='text-align:center;' colspan='13'>There is no such patient yet.</td>
                                    </tr>
                                ";
                        }
                    ?>
                
                </tbody>
            </table>
            <?php
                }
                else{
            ?>
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">PATIENT'S ID</th>
                        <th scope="col">FIRST NAME</th>
                        <th scope="col">SECOND NAME</th>
                        <th scope="col">LAST NAME</th>
                        <th scope="col">GENDER</th>
                        <th scope="col">PHONE</th>
                        <th scope="col">EMERGENCY</th>
                        <th scope="col">BIRTH DATE</th>
                        <th scope="col">ADDRESS</th>
                        <th scope="col">WEIGHT</th>
                        <th scope="col">HEIGHT</th>
                        <th scope="col">BLOOD PRESSURE (mmHg)</th>
                        <th scope="col">DATE ADMITTED</th>
                        <th scope="col">TIME ADMITTED</th>
                        <th scope="col">PATIENT STATUS</th>
                        <th scope="col">BILL STATUS</th>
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
                                            <td>$patient_ID[$i]</td>
                                            <td>$firstname[$i]</td>
                                            <td>$secondname[$i]</td>
                                            <td>$lastname[$i]</td>
                                            <td>$gender[$i]</td>
                                            <td>$phone[$i]</td>
                                            <td>$emergency[$i]</td>
                                            <td>$birthdate[$i]</td>
                                            <td>$address[$i]</td>
                                            <td>$weight[$i]</td>
                                            <td>$height[$i]</td>
                                            <td>$blood_pressure[$i]</td>
                                            <td>$date_attended[$i]</td>
                                            <td>$time_attended[$i]</td>
                                    ";
                                if($patient_status[$i] === "fulfilled"){
                                    echo 
                                        "
                                                <td><span class='badge text-bg-success'>Attended</span></td>
                                        ";
                                }
                                else{
                                    echo 
                                        "
                                            <td><span class='badge text-bg-warning'>Not Attended</span></td>
                                        ";
                                }
                                if($bill_status[$i] === "paid"){
                                    echo 
                                        "
                                            <td><span class='badge text-bg-success'>$bill_status[$i]</span></td>
                                        ";
                                    if($role === "Nurse" || $role === "Doctor"){
                                        echo 
                                            "
                                                <td class='text-center'><a class='btn btn-light btn-sm' href='patient-details.php?key=$patient_key[$i]'>view</a></td>
                                            </tr>
                                            ";
                                    }
                                    else{
                                        echo 
                                            "
                                                <td class='text-center'>None</td>
                                            </tr>
                                            ";
                                    }
                                }
                                else{
                                    echo 
                                        "
                                            <td><span class='badge text-bg-warning'>$bill_status[$i]</span></td>
                                            <td class='text-center'>None</td>
                                        </tr>
                                        ";
                                }
                                
                            }
                        }
                        else{
                            echo 
                                "
                                    <tr>
                                        <td style='text-align:center;' colspan='13'>There is no such patient yet.</td>
                                    </tr>
                                ";
                        }
                    ?>
                
                </tbody>
            </table>
            <?php
                }
            ?>
    
          

<script src="../assets/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/main.js"></script>
</body>
</html>
