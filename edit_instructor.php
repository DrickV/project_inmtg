<?php
// edit_instructor.php
require 'db.php';

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') { header("Location: index.php"); exit(); }

$id = $_GET['id'] ?? 0;
if(!$id) { header("Location: manage_instructors.php"); exit(); }

$msg = '';

// 1. HANDLE UPDATING DETAILS (TYPOS)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_details'])) {
    $name = trim($_POST['name']);
    $dept = trim($_POST['department']);
    $stmt = $pdo->prepare("UPDATE instructors SET name = ?, department = ? WHERE instructor_id = ?");
    $stmt->execute([$name, $dept, $id]);
    $msg = '<div class="bg-green-100 text-green-700 p-3 rounded mb-4">Details updated successfully.</div>';
}

// 2. HANDLE ADDING A SUBJECT
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_subject'])) {
    $subName = trim($_POST['subject_name']);
    if($subName) {
        $stmt = $pdo->prepare("INSERT INTO subjects (subject_name, instructor_id) VALUES (?, ?)");
        $stmt->execute([$subName, $id]);
        $msg = '<div class="bg-blue-100 text-blue-700 p-3 rounded mb-4">Subject added!</div>';
    }
}

// 3. HANDLE DELETING A SUBJECT
if (isset($_GET['delete_subject'])) {
    $subId = $_GET['delete_subject'];
    $stmt = $pdo->prepare("DELETE FROM subjects WHERE subject_id = ? AND instructor_id = ?");
    $stmt->execute([$subId, $id]);
    header("Location: edit_instructor.php?id=$id"); // Refresh to clear URL parameters
    exit();
}

// FETCH DATA
$stmt = $pdo->prepare("SELECT * FROM instructors WHERE instructor_id = ?");
$stmt->execute([$id]);
$instructor = $stmt->fetch();

if (!$instructor) die("Instructor not found.");

$subStmt = $pdo->prepare("SELECT * FROM subjects WHERE instructor_id = ?");
$subStmt->execute([$id]);
$subjects = $subStmt->fetchAll();

pageHeader("Edit Instructor: " . $instructor['name']);
?>

<nav class="bg-gray-800 p-4 text-white shadow-md">
    <div class="container mx-auto"><a href="manage_instructors.php" class="hover:text-gray-300 font-semibold">&larr; Back to List</a></div>
</nav>

<div class="container mx-auto mt-8 p-4 max-w-4xl">
    <?php echo $msg; ?>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        
        <div class="bg-white shadow rounded-lg p-6 h-fit">
            <h3 class="text-xl font-bold mb-4 text-gray-800 border-b pb-2">Edit Details</h3>
            <form method="POST">
                <div class="mb-4">
                    <label class="block text-gray-600 text-sm font-bold mb-2">Name</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($instructor['name']); ?>" class="border rounded w-full py-2 px-3 text-gray-700">
                </div>
                <div class="mb-6">
                    <label class="block text-gray-600 text-sm font-bold mb-2">Department</label>
                    <input type="text" name="department" value="<?php echo htmlspecialchars($instructor['department']); ?>" class="border rounded w-full py-2 px-3 text-gray-700">
                </div>
                <button type="submit" name="update_details" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 w-full">Save Changes</button>
            </form>
        </div>

        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-xl font-bold mb-4 text-gray-800 border-b pb-2">Assigned Subjects</h3>
            
            <ul class="mb-6 space-y-2">
                <?php foreach($subjects as $s): ?>
                <li class="flex justify-between items-center bg-gray-50 p-3 rounded border">
                    <span class="font-medium text-gray-700"><?php echo htmlspecialchars($s['subject_name']); ?></span>
                    <a href="edit_instructor.php?id=<?php echo $id; ?>&delete_subject=<?php echo $s['subject_id']; ?>" 
                       class="text-red-500 hover:text-red-700 text-sm font-bold"
                       onclick="return confirm('Remove this subject?');">
                        &times; Remove
                    </a>
                </li>
                <?php endforeach; ?>
                <?php if(count($subjects) == 0) echo "<li class='text-gray-400 italic'>No subjects assigned yet.</li>"; ?>
            </ul>

            <form method="POST" class="mt-4 pt-4 border-t">
                <label class="block text-gray-600 text-sm font-bold mb-2">Assign New Subject</label>
                <div class="flex gap-2">
                    <input type="text" name="subject_name" required class="border rounded w-full py-2 px-3 text-gray-700" placeholder="e.g. Calculus 1">
                    <button type="submit" name="add_subject" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 whitespace-nowrap">
                        + Add
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>
</body>
</html>