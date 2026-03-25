<?php

    function conexion(){

    $host = "host=dpg-d71v6rtm5p6s73a2e670-a.oregon-postgres.render.com";
    $port = "port=5432";
    $dbname = "dbname=test_a5j0";
    $user = "user=test_a5j0_user";
    $password = "password=HiBcepXsghfW1Du5UoJXI1DQeAQDybGt";

    $db = pg_connect("$host $port $dbname $user $password");

    return $db;
}
?>