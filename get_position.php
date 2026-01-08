<?php
    require 'db_connect.php';
    $department_id =$_GET['department_id'] ?? 0;

    $stmt = $conn->prepare("SELECT position_id,position FROM position WHERE department_id = ?");
    $stmt ->bind_param("i", $department_id);
    $stmt -> execute();

    $result = $stmt->get_result();
    $position = [];

    while($row = $result->fetch_assoc()){
        $position[] = $row;
    }

    echo json_encode($position);

?>