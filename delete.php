<?php
    include("conn.php");
    if(isset($_GET['id'])){
    
    $id = $_GET['id'];

    $delete = "DELETE from info where id = $id ";
    $final = mysqli_query($conn,$delete);
    
    header("Location:show.php");
    exit();
    
    }
?>