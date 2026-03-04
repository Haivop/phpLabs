<?php require_once("Connections/AutoServiceDB.php");

    $query = "GRANT ALL PRIVILEGES ON *.* TO 'admin'@'localhost' IDENTIFIED BY 'admin' WITH GRANT OPTION";

    try {
        $user_creation = mysqli_query($connetiontoserver, $query); 
    } catch (\Throwable $th) {
        $user_creation = null;
    }

    if($user_creation){ 
        echo "User created! \n"; 
    } else{ 
        echo "User creation failed \n"; 
    }