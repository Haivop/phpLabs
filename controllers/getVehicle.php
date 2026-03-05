<?php require_once("./Connections/AutoServiceDB.php");
    
    $SELECT_QUERY = "SELECT v.id as id, lastname, name_, mark, license_plate, year_, color, condition_, address_ 
        FROM vehicles v
        JOIN owners o ON v.owner_id = o.id
        WHERE v.id = ?";

    $stmt = $conn->prepare($SELECT_QUERY);

    $stmt->bind_param(
        "i",
        $_GET['vehicle'],
    );

    $stmt->execute();

    $stmt->bind_result(
        $id,
        $lastname,
        $name,
        $mark,
        $license_plate,
        $year,
        $color,
        $condition,
        $address
    );

    $stmt->fetch();

    $stmt->close();
    $conn->close();
    