<?php
    $connetiontoserver = mysqli_connect("localhost", "root", "", "auto_db");

    if($connetiontoserver){ 
        echo "Connection created!";
    } else{
        echo "Connection failed!";
    };