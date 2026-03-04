<?php require_once("../Connections/AutoServiceDB.php");

    $SELECT_QUERY = "SELECT v.id as id, o.id as owner_id, lastname, name_, mark, license_plate, year_, color, condition_, address_ 
        FROM vehicles v
        JOIN owners o ON v.owner_id = o.id";

    if(isset($_GET['orderby'])){
        switch($_GET['orderby']){
            case 'year': 
                $SELECT_QUERY .= "
                ORDER BY year_";
                break;
            case 'condition':
                $SELECT_QUERY .= "
                ORDER BY condition_";
                break;
            default:
                break;
        }
        
        if(!isset($_GET['order'])) $_GET['order'] = null;
        
        switch($_GET['order']){
            case 'ASC': 
                $SELECT_QUERY .= " ASC";
                break;
            case 'DESC':
                $SELECT_QUERY .= " DESC";
                break;
            default:
                if($_GET['orderby'] !== null) $SELECT_QUERY .= " ASC";
                break;
        }
    }

    $query = mysqli_query($conn, $SELECT_QUERY);
    $vehicles = mysqli_fetch_all($query, MYSQLI_ASSOC);

