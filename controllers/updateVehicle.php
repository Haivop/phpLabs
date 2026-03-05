<?php require_once("./Connections/AutoServiceDB.php");

    if($_SERVER['REQUEST_METHOD'] === 'POST'){ 

        $owner = htmlentities($_POST['lastname']);
        $owner_id = mysqli_fetch_row(mysqli_query($conn, "SELECT id FROM Owners WHERE lastname='$owner'"));
        $owner_id = $owner_id[0];

        $UPDATE_QUERY = "UPDATE Vehicles 
            SET owner_id = ?, 
                name_ = ?, 
                mark = ?, 
                license_plate = ?, 
                year_ = ?, 
                color = ?, 
                condition_ = ?, 
                address_ = ?
            WHERE id = ?";

        $stmt = $conn->prepare($UPDATE_QUERY);

        $stmt->bind_param(
            "isssssssi",
            $owner_id,
            $_POST['name_'],
            $_POST['mark'],
            $_POST['license_plate'],
            $_POST['year_'],
            $_POST['color'],
            $_POST['condition_'],
            $_POST['address_'],
            $_GET['id'],
        );

        $stmt->execute();

        if($stmt->result_metadata()){
            echo "<script>console.log('Record updated successfully')<script>";
        } else {
            echo "<script>console.log('Error: " . $POST_QUERY . "<br>" . mysqli_error($conn) . "')<script>";
        }

        $stmt->close();
        $conn->close();

        header("Location: ../vehicles.php");
    }   