<?php
// It's crucial to secure your admin page.
// This is a basic placeholder for a login system.
session_start();
// if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
//     header("Location: login.php"); // Redirect to a login page
//     exit;
// }

// Include database configuration
include '../config/db.php';

// Fetch all messages from the database, ordering by the newest first
$sql = "SELECT id, name, email, phone, message, created_at FROM contacts ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Contact Messages</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Custom scrollbar for better aesthetics */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        ::-webkit-scrollbar-thumb {
            background: #FF671F;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #e65c19;
        }
    </style>
</head>
<body class="bg-gray-100 font-sans">

    <header class="bg-[#FF671F] text-white shadow-md">
        <div class="container mx-auto px-6 py-4">
            <h1 class="text-2xl font-bold">Admin Dashboard</h1>
            <p class="text-sm">Contact Form Submissions</p>
        </div>
    </header>

    <main class="container mx-auto p-6">
        <div class="bg-white rounded-xl shadow-2xl overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-2xl font-bold text-gray-800">Received Messages</h2>
            </div>
            
            <div class="overflow-x-auto">
                <?php if (mysqli_num_rows($result) > 0): ?>
                <table class="w-full text-left">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="py-3 px-6 text-xs font-semibold uppercase text-gray-600">ID</th>
                            <th class="py-3 px-6 text-xs font-semibold uppercase text-gray-600">Received At</th>
                            <th class="py-3 px-6 text-xs font-semibold uppercase text-gray-600">Name</th>
                            <th class="py-3 px-6 text-xs font-semibold uppercase text-gray-600">Contact Info</th>
                            <th class="py-3 px-6 text-xs font-semibold uppercase text-gray-600">Message</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr class="hover:bg-gray-50 transition-colors duration-200">
                            <td class="py-4 px-6 text-sm font-medium text-gray-500"><?php echo htmlspecialchars($row['id']); ?></td>
                            <td class="py-4 px-6 text-sm text-gray-700 whitespace-nowrap">
                                <?php echo date('d M Y, h:i A', strtotime($row['created_at'])); ?>
                            </td>
                            <td class="py-4 px-6 text-sm font-semibold text-gray-900"><?php echo htmlspecialchars($row['name']); ?></td>
                            <td class="py-4 px-6 text-sm text-gray-700">
                                <div class="font-medium"><?php echo htmlspecialchars($row['email']); ?></div>
                                <div class="text-xs text-gray-500 mt-1"><?php echo htmlspecialchars($row['phone']); ?></div>
                            </td>
                            <td class="py-4 px-6 text-sm text-gray-600 max-w-md">
                                <p class="whitespace-normal"><?php echo nl2br(htmlspecialchars($row['message'])); ?></p>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <div class="p-12 text-center">
                    <h3 class="text-xl font-medium text-gray-700">No messages found.</h3>
                    <p class="text-gray-500 mt-2">The contact submission table is currently empty.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

</body>
</html>
<?php
// Close the database connection
mysqli_close($conn);
?>