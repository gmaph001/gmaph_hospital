<?php
    session_start();
    ini_set('display_errors', 1);
    ini_set('display_start_up_errors', 1);
    error_reporting(E_ALL);

    require_once "classes/Patient.php";
    require_once "check2.php";
    require_once "timer.php";

    $patient = new Patient();
    $key = $_GET['key'];

    if(isset($_POST['add_test'])){
      $svc = $_GET['svc'];
      $msg = $patient->addTest($key);

      if($msg === "success"){
        header("location: view_results.php?key=$key");
      }
      else{
        $message = $msg;
      }
    }