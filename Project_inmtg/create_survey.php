<?php
// create_survey.php
require 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }

$msg = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $desc = $_POST['description'];

    if($title) {
        try {
            $pdo->beginTransaction();
            // 1. Create Survey Parent
            $stmt = $pdo->prepare("INSERT INTO surveys (title, description) VALUES (?, ?)");
            $stmt->execute([$title, $desc]);
            $surveyId = $pdo->lastInsertId();

            // 2. Insert Fixed Questions (Simulating survey creation for prototype)
            $qSql = "INSERT INTO questions (survey_id, question_text, question_type) VALUES (?, ?, ?)";
            $qStmt = $pdo->prepare($qSql);
            
            $qStmt->execute([$surveyId, 'How would you rate your overall experience? (1-5)', 'rating']);
            // These text questions will be targets for sentiment analysis
            $qStmt->execute([$surveyId, 'What did you like best? (Text)', 'text']);
            $qStmt->execute([$surveyId, 'What could be improved? (Text)', 'text']);

            $pdo->commit();
            $msg = '<p class="bg-green-100 text-green-700 p-3 rounded mb-4">Survey Created Successfully!</p>';
        } catch (Exception $e) {
            $pdo->rollBack();
            $msg = '<p class="bg-red-100 text-red-700 p-3 rounded mb-4">Error: '.$e->getMessage().'</p>';
        }
    }
}

pageHeader("Create New Survey");
?>
<nav class="bg-gray-800 p-4 text-white">
    <div class="container mx-auto">
        <a href="admin_dashboard.php" class="underline">&larr; Back to Dashboard</a>
    </div>
</nav>
<div class="container mx-auto mt-8 p-4 max-w-lg">
    <div class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Create Standard Evaluation Survey</h2>
        <?php echo $msg; ?>
        <p class="mb-4 text-sm text-gray-600 bg-yellow-50 p-2 rounded border-l-4 border-yellow-400">
            Note: For this prototype, clicking create will generate a survey with 3 predefined questions (1 Rating, 2 Text fields for sentiment analysis).
        </p>
        <form method="POST">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Survey Title</label>
                <input type="text" name="title" required class="shadow border rounded w-full py-2 px-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="e.g., Q3 Performance Review">
            </div>
            <div class="mb-6">
                 <label class="block text-gray-700 text-sm font-bold mb-2">Description</label>
                <textarea name="description" class="shadow border rounded w-full py-2 px-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Optional details..."></textarea>
            </div>
            <button class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline w-full transition" type="submit">
                Create Survey
            </button>
        </form>
    </div>
</div>
</body>
</html>