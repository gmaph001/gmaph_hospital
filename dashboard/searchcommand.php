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
        $input = "%".$_POST['input']."%";

        $patient_key = [];
        $name = [];
        $command = [];
        $notes = [];
        $admin1 = [];
        $admin2 = [];
        $issued_by = [];
        $issued_to = [];
        $amount = [];
        $command_date = [];
        $command_time = [];
        $status = [];
        $patient_status = [];
        $bill_status = [];
        $key = [];
        $size = 0;
        $key2 = 0;

        $query = "SELECT * FROM admin";
        $result = mysqli_query($db, $query);

        if(mysqli_num_rows($result)>0){
            for($i=0; $i<mysqli_num_rows($result); $i++){
                $row = mysqli_fetch_array($result);

                if($row['admin_key'] == $userkey && $row['admin_token'] === $token){
                    $role = $row['role'];
                    $status2 = $row['status'];
                }
            }
        }

        $stmt = $db->prepare("SELECT * FROM patients WHERE firstname LIKE ? OR secondname LIKE ? OR lastname LIKE ?");
        $stmt->bind_param('sss', $input, $input, $input);
        $stmt->execute();
        $result0 = $stmt->get_result();

        if(mysqli_num_rows($result0)>0){
            for($i=0; $i<mysqli_num_rows($result0); $i++){
                $row = mysqli_fetch_array($result0);

                $key2 = $row['patient_key'];
            }
        }

        $query2 = "SELECT * FROM patient_history WHERE patient_key = '$key2'";
        $result2 = mysqli_query($db, $query2);

        if(mysqli_num_rows($result2)>0){
            for($i=0; $i<mysqli_num_rows($result2); $i++){
                $row = mysqli_fetch_array($result2);

                if($row['issued_by'] === $userkey || $row['issued_to'] === $userkey){
                    $patient_key[$size] = $row['patient_key'];

                    $query3 = "SELECT * FROM patients";
                    $result3 = mysqli_query($db, $query3);

                    if(mysqli_num_rows($result3)>0){
                        for($j=0; $j<mysqli_num_rows($result3); $j++){
                            $row2 = mysqli_fetch_array($result3);

                            if($patient_key[$size] === $row2['patient_key']){
                                $name[$size] = $row2['firstname']." ".$row2['secondname']." ".$row2['lastname'];
                                $patient_status[$size] = $row2['patient_status'];
                            }
                        }
                    }

                    $bill_key = $row['bill_key'];
                    $command[$size] = $row['command'];
                    $notes[$size] = $row['notes'];
                    $admin1[$size] = $row['issued_by'];
                    $admin2[$size] = $row['issued_to'];

                    $query4 = "SELECT * FROM admin";
                    $result4 = mysqli_query($db, $query4);

                    if($result4){
                        for($j=0; $j<mysqli_num_rows($result4); $j++){
                            $row3 = mysqli_fetch_array($result4);

                            if($admin1[$size] === $row3['admin_key']){
                                $issued_by[$size] = $row3['firstname']." ".$row3['secondname']." ".$row3['lastname'];
                            }
                            if($admin2[$size] === $row3['admin_key']){
                                $issued_to[$size] = $row3['firstname']." ".$row3['secondname']." ".$row3['lastname'];
                            }
                        }
                    }

                    $query5 = "SELECT * FROM billing WHERE bill_key = '$bill_key'";
                    $result5 = mysqli_query($db, $query5);

                    if($result5){
                        for($j=0; $j<mysqli_num_rows($result5); $j++){
                            $row4 = mysqli_fetch_array($result5);

                            if($bill_key === $row4['bill_key']){
                                $bill_status[$size] = $row4['bill_status'];
                            }
                        }
                    }

                    $amount[$size] = $row['amount'];
                    $command_date[$size] = $row['command_date'];
                    $command_time[$size] = $row['command_time'];
                    $status[$size] = $row['status'];
                    $key[$size] = $row['bill_key'];
                    $size++;
                }
            }
        }

    ?>
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col">FULL NAME</th>
                                        <th scope="col">COMMAND</th>
                                        <th scope="col">NOTES</th>
                                        <th scope="col">ISSUED BY</th>
                                        <th scope="col">ISSUED TO</th>
                                        <th scope="col">AMOUNT (TZS)</th>
                                        <th scope="col">DATE</th>
                                        <th scope="col">TIME</th>
                                        <th scope="col">STATUS</th>
                                        <th scope="col" class="text-end">ACTION</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php
                                        if($size>0){
                                            for($i=$size-1; $i>=0; $i--){
                                                if($bill_status[$i] === "paid"){
                                                    echo 
                                                        "
                                                            <tr>
                                                                <td>$name[$i]</td>
                                                                <td>$command[$i]</td>
                                                                <td>$notes[$i]</td>
                                                                <td>$issued_by[$i]</td>
                                                                <td>$issued_to[$i]</td>
                                                                <td>$amount[$i]</td>
                                                                <td>$command_date[$i]</td>
                                                                <td>$command_time[$i]</td>
                                                        ";
                                                    if($role !== "Receptionist"){
                                                        if($status[$i] === "not fulfilled"){
                                                            if($admin2[$i] === $userkey){
                                                                echo 
                                                                    "
                                                                            <td><span class='badge text-bg-warning'>$status[$i]</span></td>
                                                                            <td class='text-end'><a class='btn btn-light btn-sm' href='fulfill_command.php?key=$key[$i]'>Fulfill</a></td>
                                                                        </tr>
                                                                    ";
                                                            }
                                                            else{
                                                                echo 
                                                                    "
                                                                            <td><span class='badge text-bg-warning'>$status[$i]</span></td>
                                                                            <td>Waiting...</td>
                                                                        </tr>
                                                                    ";
                                                            }
                                                        }
                                                        else{
                                                            echo 
                                                                "
                                                                        <td><span class='badge text-bg-success'>$status[$i]</span></td>
                                                                        <td class='text-end'><a class='btn btn-light btn-sm' href='patient-details.php?key=$patient_key[$i]'>view</a></td>
                                                                    </tr>
                                                                ";
                                                        }
                                                    }
                                                    else{
                                                        if($status[$i] === "not fulfilled"){
                                                            echo 
                                                                "
                                                                        <td><span class='badge text-bg-warning'>$status[$i]</span></td>
                                                                        <td>Not Attended</td>
                                                                    </tr>
                                                                ";
                                                        }
                                                        else{
                                                            echo 
                                                                "
                                                                        <td><span class='badge text-bg-success'>$status[$i]</span></td>
                                                                        <td>Attended</td>
                                                                    </tr>
                                                                ";
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                        else{
                                            echo 
                                                "
                                                    <tr>
                                                        <td style='text-align:center;' colspan='13'>No Commands for such patient is issued yet</td>
                                                    </tr>
                                                ";
                                        }
                                    ?>
                                
                                </tbody>
                            </table>
    
          

<script src="../assets/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/main.js"></script>
</body>
</html>
