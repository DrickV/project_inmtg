<?php
// evaluate.php
require 'db.php';
// Ensure only students can access
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }

$formId = $_GET['id'] ?? 0;

// Fetch active subjects to evaluate
$subjects = $pdo->query("SELECT s.subject_id, s.subject_name, i.name as instructor_name 
                         FROM subjects s 
                         JOIN instructors i ON s.instructor_id = i.instructor_id")->fetchAll();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $subjectId = $_POST['subject_id'];
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];
    
    // --- SENTIMENT ANALYSIS MODULE (Objective 1.a.iv) ---
    // Using the function from db.php, but saving to the new 'responses' table structure
    $sentimentScore = analyzeSentimentBasic($comment); 

    $stmt = $pdo->prepare("INSERT INTO responses (form_id, user_id, subject_id, rating, comment, sentiment_score) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$formId, $_SESSION['user_id'], $subjectId, $rating, $comment, $sentimentScore]);
    
    $msg = "Evaluation submitted successfully.";
}

pageHeader("Student Evaluation");
?>
<div class="container mx-auto p-6 max-w-lg">
    <h1 class="text-2xl font-bold mb-6">Submit Evaluation</h1>
    <?php if(isset($msg)) echo "<p class='bg-green-100 p-3 mb-4'>$msg</p>"; ?>
    
    <form method="POST" class="bg-white p-6 rounded shadow-md">
        <div class="mb-4">
            <label class="block font-bold mb-2">Select Subject/Instructor</label>
            <select name="subject_id" class="w-full border p-2 rounded">
                <?php foreach($subjects as $s): ?>
                    <option value="<?php echo $s['subject_id']; ?>">
                        <?php echo htmlspecialchars($s['subject_name'] . " - " . $s['instructor_name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-4">
            <label class="block font-bold mb-2">Rating (1-5)</label>
            <select name="rating" class="w-full border p-2 rounded">
                <option value="5">5 - Excellent</option>
                <option value="3">3 - Average</option>
                <option value="1">1 - Poor</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="block font-bold mb-2">Comments (Analyzed for Sentiment)</label>
            <textarea name="comment" class="w-full border p-2 rounded" rows="4"></textarea>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded w-full">Submit Evaluation</button>
    </form>
</div>