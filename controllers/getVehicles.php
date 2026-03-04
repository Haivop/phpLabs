<?php require_once("../Connections/AutoServiceDB.php");

    $SELECT_QUERY = "SELECT v.id as id, o.id as owner_id, lastname, name_, mark, license_plate, year_, color, condition_, address_ 
        FROM vehicles v
        JOIN owners o ON v.owner_id = o.id";

    $query = mysqli_query($connetiontoserver, $SELECT_QUERY);
    $vehicles = mysqli_fetch_all($query, MYSQLI_ASSOC);

