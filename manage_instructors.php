<?php
// manage_instructors.php
require 'db.php';

// Security: Only Admins
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') { header("Location: index.php"); exit(); }

$msg = '';

// 1. HANDLE ADDING NEW INSTRUCTOR (Manual Form at top)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_instructor'])) {
    $name = trim($_POST['name']);
    $department = trim($_POST['department']);
    
    if($name && $department) {
        $stmt = $pdo->prepare("INSERT INTO instructors (name, department) VALUES (?, ?)");
        $stmt->execute([$name, $department]);
        $msg = '<div class="bg-green-100 text-green-700 p-3 rounded mb-4">New instructor added successfully!</div>';
    }
}

// 2. HANDLE APPROVING A MANUAL ENTRY (From the bottom table)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['approve_manual'])) {
    $manName = $_POST['man_name'];
    $manSub = $_POST['man_subject'];

    try {
        $pdo->beginTransaction();
        
        // A. Create Instructor (Default Dept: 'General')
        $stmtI = $pdo->prepare("INSERT INTO instructors (name, department) VALUES (?, 'General')");
        $stmtI->execute([$manName]);
        $newId = $pdo->lastInsertId();

        // B. Create Subject
        if (!empty($manSub)) {
            $stmtS = $pdo->prepare("INSERT INTO subjects (subject_name, instructor_id) VALUES (?, ?)");
            $stmtS->execute([$manSub, $newId]);
        }
        
        $pdo->commit();
        $msg = '<div class="bg-blue-100 text-blue-700 p-3 rounded mb-4">Approved <b>'.htmlspecialchars($manName).'</b>! They are now in the official list.</div>';
    } catch (Exception $e) {
        $pdo->rollBack();
        $msg = '<div class="bg-red-100 text-red-700 p-3 rounded mb-4">Error: '.$e->getMessage().'</div>';
    }
}

// FETCH OFFICIAL INSTRUCTORS
$sql = "SELECT i.*, COUNT(s.subject_id) as subject_count 
        FROM instructors i 
        LEFT JOIN subjects s ON i.instructor_id = s.instructor_id 
        GROUP BY i.instructor_id 
        ORDER BY i.name ASC";
$instructors = $pdo->query($sql)->fetchAll();

// FETCH PENDING MANUAL ENTRIES (Distinct names typed by students)
// We look for responses where 'manual_instructor' is NOT NULL
$manualSql = "SELECT DISTINCT manual_instructor, manual_subject 
              FROM responses 
              WHERE manual_instructor IS NOT NULL AND manual_instructor != ''";
$manualEntries = $pdo->query($manualSql)->fetchAll();

pageHeader("Manage Instructors");
?>
<nav class="bg-gray-800 p-4 text-white shadow-md">
    <div class="container mx-auto"><a href="admin_dashboard.php" class="hover:text-gray-300 font-semibold">&larr; Back to Dashboard</a></div>
</nav>

<div class="container mx-auto mt-8 p-4">
    <?php echo $msg; ?>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        
        <div class="md:col-span-1">
            <div class="bg-white shadow-lg rounded-lg overflow-hidden sticky top-4">
                <div class="bg-purple-600 p-4"><h2 class="text-xl font-bold text-white">Add New Instructor</h2></div>
                <div class="p-6">
                    <form method="POST">
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Full Name</label>
                            <input type="text" name="name" required class="border rounded w-full py-2 px-3" placeholder="e.g. Dr. Jose Rizal">
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Department</label>
                            <input type="text" name="department" required class="border rounded w-full py-2 px-3" placeholder="e.g. History">
                        </div>
                        <button type="submit" name="add_instructor" class="w-full bg-purple-600 text-white font-bold py-2 rounded hover:bg-purple-700">Add Instructor</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="md:col-span-2 space-y-8">
            
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="bg-gray-100 p-4 border-b"><h2 class="text-xl font-bold text-gray-800">Official Instructor List</h2></div>
                <div class="overflow-x-auto max-h-96 overflow-y-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-200 text-gray-700 sticky top-0">
                            <tr>
                                <th class="p-4 border-b">Name</th>
                                <th class="p-4 border-b">Department</th>
                                <th class="p-4 border-b">Subjects</th>
                                <th class="p-4 border-b">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($instructors as $inst): ?>
                            <tr class="hover:bg-gray-50 border-b">
                                <td class="p-4 font-bold"><?php echo htmlspecialchars($inst['name']); ?></td>
                                <td class="p-4 text-gray-600"><?php echo htmlspecialchars($inst['department']); ?></td>
                                <td class="p-4"><span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full"><?php echo $inst['subject_count']; ?></span></td>
                                <td class="p-4">
                                    <a href="edit_instructor.php?id=<?php echo $inst['instructor_id']; ?>" class="text-sm bg-gray-600 hover:bg-gray-800 text-white py-1 px-3 rounded transition">Edit</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <?php if(count($manualEntries) > 0): ?>
            <div class="bg-white shadow-lg rounded-lg overflow-hidden border-2 border-orange-200">
                <div class="bg-orange-100 p-4 border-b flex justify-between items-center">
                    <h2 class="text-xl font-bold text-orange-800">⚠️ Pending Manual Entries</h2>
                    <span class="text-xs text-orange-600 font-semibold uppercase tracking-wider">Submitted by Students</span>
                </div>
                <div class="p-4 bg-orange-50 text-sm text-gray-600">
                    <p>These instructors were typed manually by students. Click "Approve" to add them to the official list above.</p>
                </div>
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-orange-200 text-orange-900">
                            <th class="p-4">Manual Name</th>
                            <th class="p-4">Manual Subject</th>
                            <th class="p-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($manualEntries as $m): ?>
                        <tr class="bg-white border-b hover:bg-orange-50">
                            <td class="p-4 font-bold text-gray-800"><?php echo htmlspecialchars($m['manual_instructor']); ?></td>
                            <td class="p-4 text-gray-600"><?php echo htmlspecialchars($m['manual_subject']); ?></td>
                            <td class="p-4">
                                <form method="POST">
                                    <input type="hidden" name="man_name" value="<?php echo htmlspecialchars($m['manual_instructor']); ?>">
                                    <input type="hidden" name="man_subject" value="<?php echo htmlspecialchars($m['manual_subject']); ?>">
                                    <button type="submit" name="approve_manual" class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm font-bold shadow">
                                        + Approve & Add
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>

        </div>
    </div>
</div>
</body>
</html>