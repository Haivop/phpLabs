<?php require_once("../Connections/AutoServiceDB.php");

    $owner_id = isset($_GET['owner']) ? (int)$_GET['owner'] : 0;

    $SELECT_QUERY_OWNERS = "SELECT id, lastname, phone, email FROM Owners";
    if ($owner_id) {
        $SELECT_QUERY_OWNERS .= " WHERE id = $owner_id";
        $SELECT_QUERY_VEHICLES = "SELECT id, name_, mark, license_plate, year_, color, condition_, address_ 
            FROM vehicles v
            WHERE owner_id = $owner_id";
        $query = mysqli_query($connetiontoserver, $SELECT_QUERY_VEHICLES);
        $vehicles = mysqli_fetch_all($query, MYSQLI_ASSOC);
    }

    $query = mysqli_query($connetiontoserver, $SELECT_QUERY_OWNERS);
    $owners = mysqli_fetch_all($query, MYSQLI_ASSOC);
