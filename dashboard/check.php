<?php
    require_once "classes/User.php";

    $user = new User();

    $verify = $user->check_session();

    if(!$verify){
        header("location: ../login.html");
    }