<?php
// admin_dashboard.php
require 'db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') { header("Location: index.php"); exit(); }

// Updated Statistics Queries based on new Data Dictionary
$totalInstructors = $pdo->query("SELECT COUNT(*) FROM instructors")->fetchColumn();
$totalSubjects = $pdo->query("SELECT COUNT(*) FROM subjects")->fetchColumn();
$totalResponses = $pdo->query("SELECT COUNT(*) FROM responses")->fetchColumn();

// Fetch recent Evaluations
$recentForms = $pdo->query("SELECT * FROM evaluation_forms ORDER BY created_date DESC LIMIT 5")->fetchAll();

pageHeader("Admin Dashboard");
?>
<nav class="bg-gray-800 p-4 text-white shadow-md">
    <div class="container mx-auto flex justify-between items-center">
        <h1 class="font-bold text-xl">Academic Evaluation System</h1>
        <div>
            <span class="mr-4">Welcome, <?php echo $_SESSION['role']; ?></span>
            <a href="logout.php" class="bg-red-600 px-3 py-1 rounded text-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mx-auto mt-8 p-4">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-blue-100 p-6 rounded-lg border-l-4 border-blue-500">
            <h3 class="text-blue-800 font-bold">Instructors</h3>
            <p class="text-3xl font-bold"><?php echo $totalInstructors; ?></p>
        </div>
        <div class="bg-green-100 p-6 rounded-lg border-l-4 border-green-500">
            <h3 class="text-green-800 font-bold">Active Subjects</h3>
            <p class="text-3xl font-bold"><?php echo $totalSubjects; ?></p>
        </div>
        <div class="bg-purple-100 p-6 rounded-lg border-l-4 border-purple-500">
            <h3 class="text-purple-800 font-bold">Student Responses</h3>
            <p class="text-3xl font-bold"><?php echo $totalResponses; ?></p>
        </div>
    </div>

    <div class="mb-8 flex space-x-4">
        <a href="create_evaluation.php" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 shadow">
            + Create New Evaluation
        </a>
        
        <a href="manage_instructors.php" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700 shadow">
            Manage Instructors
        </a>
    </div>

    <div class="bg-white rounded shadow">
        <div class="px-6 py-4 border-b"><h3 class="font-bold">Recent Evaluation Forms</h3></div>
        <ul>
            <?php foreach($recentForms as $f): ?>
            <li class="border-b px-6 py-4 flex justify-between">
                <span><?php echo htmlspecialchars($f['title']); ?></span>
                <a href="analytics.php?form_id=<?php echo $f['form_id']; ?>" class="text-blue-600 underline">View Report</a>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>
</body></html>