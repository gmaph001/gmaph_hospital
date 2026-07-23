<?php

    require_once "classes/Connect.php";

    class Link extends Connect{
        public function connect(){
            $db = parent::link_db();
            return $db;
        }
    }