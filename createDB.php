<?php
    $connetiontoserver = mysqli_connect("localhost", "root", ""); 

    if($connetiontoserver){ 
        echo "Connection established \n"; 
    } else{ 
        echo "Connection not established \n"; 
    };

    $dbname = "auto_db";
    $querry = "CREATE DATABASE $dbname"; 

    try {
        $db_creation = mysqli_query($connetiontoserver, $querry); 
    } catch (\Throwable $th) {
        $db_creation = null;
    }

    if($db_creation){ 
        echo "DataBase created! \n"; 
    } else{ 
        echo "DataBase creation failed \n"; 
    }