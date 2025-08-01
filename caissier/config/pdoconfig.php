<?php
    $DB_host = "localhost";
    $DB_user = "root";
    $DB_pass = "";
    $DB_name = "point_of_sale_inventory_db";
    try
    {
        $DB_con = new PDO("mysql:host={$DB_host};dbname={$DB_name}",$DB_user,$DB_pass);
        $DB_con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $DB_con->exec("SET NAMES utf8");
    }
    catch(PDOException $e)
    {
        die("Erreur de connexion à la base de données : " . $e->getMessage());
    }
?>