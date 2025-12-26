<?php
// index.php
require 'db.php';

if (isset($_SESSION['user_id'])) { header("Location: admin_dashboard.php"); exit(); }

$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. UPDATED: Get 'email' from the form instead of 'username'
    $email = $_POST['email'];
    $password = $_POST['password'];

    // 2. UPDATED: SQL query now checks the 'email' column
    // The Data Dictionary specifies 'email' is the unique identifier, not 'username'
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND password = ?");
    $stmt->execute([$email, $password]);
    $user = $stmt->fetch();

    if ($user) {
        $_SESSION['user_id'] = $user['user_id']; // Updated to match 'user_id' column
        $_SESSION['role'] = $user['role'];
        
        // Redirect based on role (optional enhancement)
        if ($user['role'] === 'admin') {
            header("Location: admin_dashboard.php");
        } else {
            header("Location: evaluate.php"); // Students go directly to evaluation
        }
        exit();
    } else {
        $error = "Invalid credentials. (Try admin@school.edu / password123)";
    }
}

pageHeader("System Login");
?>
<div class="min-h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-lg shadow-xl max-w-sm w-full">
        <h2 class="text-2xl font-bold mb-6 text-center text-gray-800">Feedback System Login</h2>
        <?php if($error): ?>
            <p class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm"><?php echo $error; ?></p>
        <?php endif; ?>
        <form method="POST">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Email Address</label>
                <input type="email" name="email" required class="shadow border rounded w-full py-2 px-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="admin@school.edu">
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                <input type="password" name="password" required class="shadow border rounded w-full py-2 px-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <button class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded w-full transition duration-200" type="submit">
                Sign In
            </button>
        </form>
        <div class="mt-6 text-center">
            <p class="text-sm text-gray-600">No Account yet?</p>
            <a href="register.php" class="text-blue-500 font-bold hover:underline">Create an Account</a>
        </div>
        <footer class="mt-8 text-center text-gray-500 text-xs">
            <p>Developed by: D. Mark Xedrick, C. Angelie May, D. Niel Benedic, S. Charles Justin</p>
        </footer>
    </div>
</div>
</body>
</html>