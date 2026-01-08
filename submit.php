<?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $fname = $_POST["first_name"];
        echo "Hello" . htmlspecialchars($fname);
    }

?>