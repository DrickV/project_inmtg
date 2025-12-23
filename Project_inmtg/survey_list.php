<?php
// survey_list.php
require 'db.php';
// Get all surveys
$surveys = $pdo->query("SELECT * FROM surveys ORDER BY created_at DESC")->fetchAll();
pageHeader("Available Surveys");
?>
<div class="container mx-auto p-6 max-w-2xl">
    <div class="flex justify-between items-center mb-6">
     <h1 class="text-3xl font-bold text-gray-800">Available Evaluations</h1>
     <a href="index.php" class="text-blue-600 underline text-sm">Admin Login</a>
    </div>

    <?php if (count($surveys) > 0): ?>
        <div class="space-y-4">
        <?php foreach ($surveys as $survey): ?>
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition flex justify-between items-center">
                <div>
                    <h2 class="text-xl font-bold text-gray-800"><?php echo htmlspecialchars($survey['title']); ?></h2>
                    <p class="text-gray-600 text-sm"><?php echo htmlspecialchars($survey['description']); ?></p>
                </div>
                <a href="take_survey.php?id=<?php echo $survey['id']; ?>" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 font-bold text-sm">
                    Take Survey
                </a>
            </div>
        <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="bg-yellow-100 p-4 rounded text-yellow-800 text-center">
            No surveys have been created yet. Please log in as admin to create one.
        </div>
    <?php endif; ?>
</div>
</body>
</html>