<?php
// create_evaluation.php
require 'db.php';

// Security: Only Admins can create evaluations
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') { 
    header("Location: index.php"); 
    exit(); 
}

$msg = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $desc = $_POST['description'];

    if($title) {
        try {
            // According to your scope: "The system will not handle open-ended survey design"
            // So we only create the "Event" (Form). The questions (Rating + Comment) are fixed in the code.
            $stmt = $pdo->prepare("INSERT INTO evaluation_forms (title, description) VALUES (?, ?)");
            $stmt->execute([$title, $desc]);
            
            $msg = '<div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
                        <p class="font-bold">Success!</p>
                        <p>Evaluation Period created. Students can now access it.</p>
                        <a href="admin_dashboard.php" class="underline mt-2 inline-block">Return to Dashboard</a>
                    </div>';
        } catch (Exception $e) {
            $msg = '<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4">Error: '.$e->getMessage().'</div>';
        }
    }
}

pageHeader("Create Evaluation Period");
?>

<nav class="bg-gray-800 p-4 text-white shadow-md">
    <div class="container mx-auto">
        <a href="admin_dashboard.php" class="hover:text-gray-300 font-semibold">&larr; Back to Dashboard</a>
    </div>
</nav>

<div class="container mx-auto mt-8 p-4 max-w-lg">
    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="bg-blue-600 p-4">
            <h2 class="text-xl font-bold text-white">Open New Evaluation Period</h2>
            <p class="text-blue-100 text-sm">Create a new form for students to access (e.g., 'Midterm 2025').</p>
        </div>
        
        <div class="p-6">
            <?php echo $msg; ?>
            
            <form method="POST">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Evaluation Title</label>
                    <input type="text" name="title" required 
                           class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-blue-500" 
                           placeholder="e.g., 1st Semester Final Evaluation">
                </div>
                
                <div class="mb-6">
                     <label class="block text-gray-700 text-sm font-bold mb-2">Description / Instructions</label>
                    <textarea name="description" rows="3"
                              class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-blue-500" 
                              placeholder="Please rate your instructors honestly..."></textarea>
                </div>
                
                <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition duration-200" type="submit">
                    Publish Evaluation
                </button>
            </form>
        </div>
    </div>
</div>
</body>
</html>