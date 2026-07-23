<?php

    class Connect{
        private string $dbhost = "localhost";
        private string $dbname = "gmaph_hospital";
        private string $dbuser = "root";
        private string $dbpass = "";

        protected function link_db(){
            $connect = mysqli_connect($this->dbhost, $this->dbuser, $this->dbpass, $this->dbname);

            return $connect;
        }

    }