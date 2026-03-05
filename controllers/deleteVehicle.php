<?php require_once("./Connections/AutoServiceDB.php");
    
    $DELETE_QUERY = "DELETE FROM Vehicles WHERE id = ?";
    $stmt = $conn->prepare($DELETE_QUERY);

    $stmt->bind_param(
        "i",
        $_POST['id']
    );

    $stmt->execute();

    if($stmt->affected_rows > 0){
        echo "<script>console.log('Record deleted successfully')<script>";
    } else {
        echo "<script>console.log('No record found or delete failed')<script>";
    }

    $stmt->close();
    $conn->close();

    header("Location: ../vehicles.php");


    