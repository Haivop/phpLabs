<?php
    $connetiontoserver = mysqli_connect("localhost", "root", "", "auto_db");

    if($connetiontoserver){ 
        echo "<script>console.log('Connection created!')</script>";
    } else{
        echo "<script>console.log('Connection failed!')</script>";
    };