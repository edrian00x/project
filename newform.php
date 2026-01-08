<?php
$host = "localhost";
$username = "root";
$password = "8223cc68";
$dbname = "phpproject";
$conn = new mysqli($host,$username, $password, $dbname);

require_once 'queries.php';

// Handle POST before any output to implement Post/Redirect/Get and avoid
// duplicate inserts on browser refresh.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fname = $_POST["first_name"] ?? '';
    $lname = $_POST["last_name"] ?? '';
    $email = $_POST["email"] ?? '';
    $dept = intval($_POST["department"] ?? 0);
    $position = $_POST["position"] ?? '';
    $status = $_POST["employmentStatus"] ?? '';

    $insertId = insertEmployee($conn, $fname, $lname, $position, $status, $dept);
    if ($insertId !== false) {
        header('Location: ' . $_SERVER['PHP_SELF'] . '?tab=tab2');
        exit;
    } else {
        $insertError = 'Failed to insert employee';
    }
}

?>
<!DOCTYPE html>
<html lang="en">
    <head>
            <meta charset="UTF-8">
            <script src="https://cdn.tailwindcss.com"></script>
            <script src="dropdown.js"></script>
    </head>
    <body class="bg-gray-100 p-10">
        <div class="max-w-3xl mx-auto bg-white shadow rounded">

        <div class="flex border -b">
            <button 
                type="button"
                data-tab="tab1"
                onclick="openTab('tab1', this)"
                class="tab-btn px-4 py-2 border-b-2 border-blue-500 text-blue-500">
                Add Employee
            </button>
            <button 
                type="button"
                data-tab="tab2"
                onclick="openTab('tab2', this)"
                class="tab-btn px-4 py-2 border-b-2">
                Employee Manager
            </button>
            <button 
                type="button"
                data-tab="tab3"
                onclick="openTab('tab3', this)"
                class="tab-btn px-4 py-2 border-b-2">
                Placeholder
            </button>
        </div> 
        <div class="p-6">
            <div id="tab1" class="tab-content">
                <form method="post" name="testForm" class="space-y-4 " id="employeeForm">
                    <label class="block text-sm font-medium mb-1">First Name:</label> 
                    <input type="text" name="first_name" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-200" required><br>
                    <label class="block text-sm font-medium mb-1">Last Name:</label> 
                    <input type="text" name="last_name" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-200" required><br>
                    <label class="block text-sm font-medium mb-1">E-mail:</label>
                    <input type="text" name="email" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-200" required><br>
                    <label class="block text-sm font-medium mb-1">Department:</label>
                    <!-- <input list="dpt" name="department" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-200"><br> -->
                    <select name="department" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-200" onchange="loadPositions(this.value)" required>
                        <option value="" disabled selected>Select Department</option>
                        <?php
                            $sql1 = "SELECT department_id, department FROM department";
                            $result1 = $conn->query($sql1);
                            if ($result1) {
                                while ($row = $result1->fetch_assoc()):
                        ?>
                            <option value="<?= htmlspecialchars($row['department_id']) ?>" <?= (isset($dept) && $dept == $row['department_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($row['department']) ?>
                            </option>
                        <?php
                            endwhile;
                        }
                        ?>
                    </select>
                    <label class="block text-sm font-medium mb-1">Position:</label>
                    <select name="position" id="position" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-200" onchange="console.log(this.value)" disabled required>
                        <option> Select Position</option>

                    </select>
                    <!-- <input type="text" name="position" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-200" required><br> -->
                    <label class="block text-sm font-medium mb-1">Employment Status:</label><br>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="employmentStatus" value="Full-Time" class="text-blue-600 focus:ring-blue-500" required><br>
                        <span>Full-Time</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="employmentStatus" value="Part-time" class="text-blue-600 focus:ring-blue-500"><br>
                        <span>Part-time</span>
                    </label>
                    <input type="submit" name="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700"><br>

                <?php if (!empty($insertError)) echo '<div class="text-red-600">' . htmlspecialchars($insertError) . '</div>'; ?>
            </div>
            <div id="tab2" class="tab-content hidden">
                <h2 class="text-xl font-semibold mb-2">Employee List</h2>
                    <div class="overflow-x-auto">
                        <table class="min-w-full border border-gray-300 text-sm">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="border px-3 py-2 text-left">Employee ID</th>
                                    <th class="border px-3 py-2 text-left">Full Name</th>
                                    <th class="border px-3 py-2 text-left">Position</th>
                                    <th class="border px-3 py-2 text-left">Department</th>
                                    <th class="border px-3 py-2 text-left">Employment Status</th>
                                </tr>
                            </thead>
                            <tbody id="employeeTable">
                                <?php
                                $sql = "SELECT e.employee_id, e.first_name, e.last_name, e.department_id, d.department,e.position, e.employment_status FROM phpproject.employee e LEFT JOIN phpproject.department d ON e.department_id = d.department_id";
                                $result = $conn->query($sql);
                                if ($result && $result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        echo '<tr class="hover:bg-gray-50">';
                                        echo '<td class="border px-3 py-2">' . htmlspecialchars($row['employee_id']) . '</td>';
                                        echo '<td class="border px-3 py-2">' . htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) . '</td>';
                                        echo '<td class="border px-3 py-2">' . htmlspecialchars($row['position'] ?? '') . '</td>';
                                        echo '<td class="border px-3 py-2">' . htmlspecialchars($row['department'] ?? '') . '</td>';
                                        echo '<td class="border px-3 py-2">' . htmlspecialchars($row['employment_status'] ?? '') . '</td>';
                                        echo '</tr>';
                                    }
                                } else {
                                    echo '<tr><td class="border px-3 py-2" colspan="5">No employees found</td></tr>';
                                }
                                ?>
                            </tbody>
                        </table>

                    </div>
            </div>

        </div>
        </div>
        <script>
            // Tab Switching Function
            function openTab(tabId, btn){
                document.querySelectorAll('.tab-content').forEach(tab =>{
                    tab.classList.add('hidden');
                });

                document.querySelectorAll('.tab-btn').forEach(b =>{
                    b.classList.remove('border-b-2', 'border-blue-500','text-blue-500');
                    b.classList.add('text-gray-600');
                });

                const target = document.getElementById(tabId);
                if (target) target.classList.remove('hidden');

                if (btn) {
                    btn.classList.add('border-b-2', 'border-blue-500', 'text-blue-500');
                    btn.classList.remove('text-gray-600');
                }
            }   

            // Open tab from URL param if present (e.g., after redirect)
            document.addEventListener('DOMContentLoaded', function(){
                const params = new URLSearchParams(window.location.search);
                const tab = params.get('tab');
                if (tab) {
                    const btn = document.querySelector('.tab-btn[data-tab="' + tab + '"]');
                    if (btn) openTab(tab, btn);
                }
            });
            

        </script>
    </body>
</html>