<?php
// add_instructor.php
require 'db.php';

// Security: Only Admins can access this page
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') { 
    header("Location: index.php"); 
    exit(); 
}

$msg = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $department = trim($_POST['department']);

    if (!empty($name) && !empty($department)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO instructors (name, department) VALUES (?, ?)");
            $stmt->execute([$name, $department]);
            
            $msg = '<div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4">
                        <p class="font-bold">Success!</p>
                        <p>Instructor added successfully.</p>
                    </div>';
        } catch (Exception $e) {
            $msg = '<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4">Error: '.$e->getMessage().'</div>';
        }
    } else {
        $msg = '<div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-4">Please fill in all fields.</div>';
    }
}

pageHeader("Add New Instructor");
?>

<nav class="bg-gray-800 p-4 text-white shadow-md">
    <div class="container mx-auto">
        <a href="admin_dashboard.php" class="hover:text-gray-300 font-semibold">&larr; Back to Dashboard</a>
    </div>
</nav>

<div class="container mx-auto mt-8 p-4 max-w-lg">
    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="bg-purple-600 p-4">
            <h2 class="text-xl font-bold text-white">Register New Instructor</h2>
            <p class="text-purple-200 text-sm">Add faculty members to the system.</p>
        </div>
        
        <div class="p-6">
            <?php echo $msg; ?>
            
            <form method="POST">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Instructor Name</label>
                    <input type="text" name="name" required 
                           class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-purple-500" 
                           placeholder="e.g., Dr. Jose Rizal">
                </div>
                
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Department</label>
                    <input type="text" name="department" required 
                           class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-purple-500" 
                           placeholder="e.g., Computer Science">
                </div>
                
                <button class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition duration-200" type="submit">
                    Add Instructor
                </button>
            </form>
        </div>
    </div>
    
    <div class="mt-8 bg-white shadow rounded p-4">
        <h3 class="font-bold text-gray-700 mb-2">Recently Added</h3>
        <ul class="divide-y">
            <?php 
            $recent = $pdo->query("SELECT * FROM instructors ORDER BY instructor_id DESC LIMIT 5")->fetchAll();
            foreach($recent as $r): ?>
                <li class="py-2 flex justify-between">
                    <span><?php echo htmlspecialchars($r['name']); ?></span>
                    <span class="text-sm text-gray-500"><?php echo htmlspecialchars($r['department']); ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>
</body>
</html>