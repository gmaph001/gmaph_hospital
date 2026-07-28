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
        $input = $_POST['input'];

        $bill_id = [];
        $name = [];
        $service = [];
        $amount = [];
        $bill_date = [];
        $bill_time = [];
        $status = [];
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

        $query0 = "SELECT * FROM patients WHERE patient_ID LIKE '{$input}%' OR firstname LIKE '{$input}%' OR secondname LIKE '{$input}%' OR lastname LIKE '{$input}%'";
        $result0 = mysqli_query($db, $query0);

        if(mysqli_num_rows($result0)>0){
            for($i=0; $i<mysqli_num_rows($result0); $i++){
                $row = mysqli_fetch_array($result0);

                $key2 = $row['patient_key'];
            }
        }

        $query2 = "SELECT * FROM billing WHERE patient_key = '$key2'";
        $result2 = mysqli_query($db, $query2);

        if(mysqli_num_rows($result2)>0){
            for($i=0; $i<mysqli_num_rows($result2); $i++){
                $row = mysqli_fetch_array($result2);

                $bill_id[$size] = $row['bill_ID'];
                $patient_key = $row['patient_key'];

                $query3 = "SELECT * FROM patients WHERE patient_key = '$patient_key'";
                $result3 = mysqli_query($db, $query3);

                if($result3){
                    for($j=0; $j<mysqli_num_rows($result3); $j++){
                        $row2 = mysqli_fetch_array($result3);

                        if($patient_key === $row2['patient_key']){
                            $name[$size] = $row2['firstname']." ".$row2['secondname']." ".$row2['lastname'];
                        }
                    }
                }

                $service[$size] = $row['service'];
                $amount[$size] = $row['amount'];
                $bill_status[$size] = $row['bill_status'];
                $bill_date[$size] = $row['bill_date'];
                $bill_time[$size] = $row['bill_time'];
                $key[$size] = $row['bill_key'];
                $size++;
            }
        }

    ?>
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col">BILL ID</th>
                                        <th scope="col">FULL NAME</th>
                                        <th scope="col">SERVICE</th>
                                        <th scope="col">AMOUNT (TZS)</th>
                                        <th scope="col">DATE</th>
                                        <th scope="col">TIME</th>
                                        <th scope="col">STATUS</th>
                                        <th scope="col" class='text-center'>ACTION</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php
                                        if($size>0){
                                            for($i=$size-1; $i>=0; $i--){
                                                echo 
                                                    "
                                                        <tr>
                                                            <td>$bill_id[$i]</td>
                                                            <td>$name[$i]</td>
                                                            <td>$service[$i]</td>
                                                            <td>$amount[$i]</td>
                                                            <td>$bill_date[$i]</td>
                                                            <td>$bill_time[$i]</td>
                                                    ";
                                                if($bill_status[$i] === "paid"){
                                                    echo
                                                        "
                                                            <td><span class='badge text-bg-success'>Paid</span></td>
                                                            <td class='text-center'>Paid</td>
                                                        </tr>
                                                        ";
                                                }
                                                else{
                                                    echo 
                                                        "
                                                                <td><span class='badge text-bg-warning'>$bill_status[$i]</span></td>
                                                                <td class='text-center'><a class='btn btn-light btn-sm' href='fulfill_bill.php?key=$key[$i]'>Pay</a></td>
                                                            </tr>
                                                        ";
                                                }
                                            }
                                        }
                                        else{
                                            echo 
                                                "
                                                    <tr>
                                                        <td style='text-align:center;' colspan='13'>No Commands Issued yet</td>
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