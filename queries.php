<?php
function getAllEmployees($conn){
    $sql = "SELECT * FROM employee";
    return $conn->query($sql);
}

function insertEmployee($conn, $first_name, $last_name, $position, $employment_status, $department_id){
    $stmt = $conn->prepare("INSERT INTO employee (first_name, last_name, position, employment_status, department_id) VALUES (?, ?, ?, ?, ?)");
    if (!$stmt) return false;

    $stmt->bind_param("ssssi", $first_name, $last_name, $position, $employment_status, $department_id);
    $ok = $stmt->execute();
    if ($ok) {
        $insertId = $conn->insert_id;
        $stmt->close();
        return $insertId;
    }

    $stmt->close();
    return false;
}
?>