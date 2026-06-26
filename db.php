<?php

class Database{
    public function connect() {
        return new mysqli("localhost","root","121123","employee_db");
    }
}

?>