<?php
// evaluate.php
require 'db.php';

// Security Check
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }

$formId = $_GET['id'] ?? 0; // Optional: If you use specific form IDs
$msg = '';

// Fetch active subjects for the dropdown
$subjects = $pdo->query("SELECT s.subject_id, s.subject_name, i.name as instructor_name 
                         FROM subjects s 
                         JOIN instructors i ON s.instructor_id = i.instructor_id")->fetchAll();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];
    $isManual = isset($_POST['is_manual']); // Check if "Manual Entry" box was ticked

    // SENTIMENT ANALYSIS
    $sentimentScore = analyzeSentimentBasic($comment); 

    try {
        $sql = "INSERT INTO responses (form_id, user_id, subject_id, manual_subject, manual_instructor, rating, comment, sentiment_score) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);

        if ($isManual) {
            // Case 1: Student typed manual names
            $manSub = trim($_POST['manual_subject_text']);
            $manInst = trim($_POST['manual_instructor_text']);
            // form_id, user_id, subject_id (NULL), manSub, manInst, rating, comment, score
            $stmt->execute([1, $_SESSION['user_id'], null, $manSub, $manInst, $rating, $comment, $sentimentScore]);
        } else {
            // Case 2: Student selected from dropdown
            $subId = $_POST['subject_id'];
            // form_id, user_id, subject_id, manSub (NULL), manInst (NULL), rating, comment, score
            $stmt->execute([1, $_SESSION['user_id'], $subId, null, null, $rating, $comment, $sentimentScore]);
        }

        $msg = '<div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-3 mb-4">Feedback submitted successfully!</div>';
    } catch (Exception $e) {
        $msg = '<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-3 mb-4">Error: '.$e->getMessage().'</div>';
    }
}

pageHeader("Student Evaluation");
?>

<nav class="bg-blue-600 p-4 text-white shadow-md mb-6">
    <div class="container mx-auto flex justify-between items-center">
        <h1 class="font-bold text-xl">Student Evaluation Portal</h1>
        <a href="logout.php" class="bg-white text-blue-600 px-4 py-1 rounded font-bold hover:bg-gray-100 transition text-sm">
            Logout
        </a>
    </div>
</nav>

<div class="container mx-auto p-4 max-w-lg">
    <?php echo $msg; ?>
    
    <div class="bg-white p-6 rounded shadow-md">
        <h2 class="text-xl font-bold mb-4 text-gray-800">Submit Feedback</h2>
        
        <form method="POST">
            
            <div class="mb-4 bg-gray-50 p-4 rounded border">
                <label class="block font-bold mb-2 text-gray-700">Subject & Instructor</label>
                
                <div id="dropdown-group">
                    <select name="subject_id" class="w-full border p-2 rounded mb-2 focus:ring-2 focus:ring-blue-500">
                        <?php foreach($subjects as $s): ?>
                            <option value="<?php echo $s['subject_id']; ?>">
                                <?php echo htmlspecialchars($s['subject_name'] . " - " . $s['instructor_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div id="manual-group" class="hidden space-y-3">
                    <input type="text" name="manual_subject_text" placeholder="Type Subject Name (e.g. Art Appreciation)" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-500">
                    <input type="text" name="manual_instructor_text" placeholder="Type Instructor Name (e.g. Mr. Guest Lecturer)" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="mt-2 flex items-center">
                    <input type="checkbox" id="manual-toggle" name="is_manual" class="w-4 h-4 text-blue-600 rounded">
                    <label for="manual-toggle" class="ml-2 text-sm text-gray-600 cursor-pointer">
                        Not in the list? (Check to type manually)
                    </label>
                </div>
            </div>

            <div class="mb-4">
                <label class="block font-bold mb-2 text-gray-700">Rating</label>
                <select name="rating" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-500">
                    <option value="5">5 - Excellent</option>
                    <option value="4">4 - Very Good</option>
                    <option value="3">3 - Good / Average</option>
                    <option value="2">2 - Fair / Poor</option>
                    <option value="1">1 - Terrible</option>
                </select>
            </div>

            <div class="mb-6">
                <label class="block font-bold mb-2 text-gray-700">Comments / Feedback</label>
                <textarea name="comment" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-500" rows="4" placeholder="What did you like or dislike?"></textarea>
            </div>

            <button type="submit" class="bg-blue-600 text-white font-bold px-4 py-3 rounded w-full hover:bg-blue-700 transition">
                Submit Evaluation
            </button>
        </form>
    </div>
</div>

<script>
    const checkbox = document.getElementById('manual-toggle');
    const dropdownGroup = document.getElementById('dropdown-group');
    const manualGroup = document.getElementById('manual-group');

    checkbox.addEventListener('change', function() {
        if (this.checked) {
            dropdownGroup.classList.add('hidden');
            manualGroup.classList.remove('hidden');
        } else {
            dropdownGroup.classList.remove('hidden');
            manualGroup.classList.add('hidden');
        }
    });
</script>
</body>
</html>