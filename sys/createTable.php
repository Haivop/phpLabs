<?php require_once("Connections/AutoServiceDB.php");

    $TABLE_CREATION_QUERY = "CREATE TABLE Vehicles (
        id INT NOT NULL AUTO_INCREMENT, 
        PRIMARY KEY (id),
        owner_id INT NOT NULL,
        name_ VARCHAR (20), 
        mark VARCHAR (25), 
        license_plate VARCHAR (30), 
        year_ VARCHAR(4),
        color VARCHAR(20),
        condition_ VARCHAR(30),
        address_ VARCHAR(70)
    )"; 

    try {
        $table_creation = mysqli_query($connetiontoserver, $TABLE_CREATION_QUERY);
    } catch (\Throwable $th) {
        echo "\n Error creating table! \n";
        $table_creation = null;
    };

    if($table_creation){
        echo "Table created!";
    } else{
        echo "Table creation failed!";
    };