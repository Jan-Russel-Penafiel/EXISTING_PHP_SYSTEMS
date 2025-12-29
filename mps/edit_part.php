<?php
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$error = '';
$success = '';
$part = null;

// Fetch part details if ID is provided
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare('SELECT * FROM motor_parts WHERE id = ?');
    $stmt->execute([$_GET['id']]);
    $part = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$part) {
        header('Location: index.php');
        exit;
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $pdo->prepare('
            UPDATE motor_parts 
            SET part_name = ?, 
                part_number = ?, 
                price = ?,
                stock = ?
            WHERE id = ?
        ');
        
        $result = $stmt->execute([
            $_POST['part_name'],
            $_POST['part_number'],
            $_POST['price'],
            $_POST['stock'],
            $_GET['id']
        ]);
        
        if ($result) {
            $success = 'Part updated successfully';
            // Refresh part data
            $stmt = $pdo->prepare('SELECT * FROM motor_parts WHERE id = ?');
            $stmt->execute([$_GET['id']]);
            $part = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $error = 'Failed to update part';
        }
    } catch (PDOException $e) {
        $error = 'Database error occurred';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Part</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Roboto Mono', monospace;
            background-image: 
                linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)),
                url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cpath d="M30 0L30 60" stroke="%23333" stroke-width="2"/%3E%3Cpath d="M0 30L60 30" stroke="%23333" stroke-width="2"/%3E%3C/svg%3E');
        }
        .form-input { 
            transition: all 0.2s ease-in-out; 
        }
        .form-input:focus { 
            box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.4); 
        }
        .mechanical-border {
            border: 2px solid #374151;
            position: relative;
        }
        .mechanical-border::before {
            content: '';
            position: absolute;
            top: -8px;
            left: -8px;
            right: -8px;
            bottom: -8px;
            border: 2px solid #4B5563;
            z-index: -1;
        }
        .bolt-corner::before {
            content: '⚫';
            position: absolute;
            color: #6B7280;
        }
        .bolt-corner.top-left::before { top: -10px; left: -10px; }
        .bolt-corner.top-right::before { top: -10px; right: -10px; }
        .bolt-corner.bottom-left::before { bottom: -10px; left: -10px; }
        .bolt-corner.bottom-right::before { bottom: -10px; right: -10px; }
    </style>
</head>
<body class="bg-zinc-900 min-h-screen text-gray-200">
    <div class="container mx-auto px-4 py-12">
        <div class="max-w-2xl mx-auto bg-zinc-800 rounded-lg shadow-2xl p-10 mechanical-border relative">
            <div class="bolt-corner top-left"></div>
            <div class="bolt-corner top-right"></div>
            <div class="bolt-corner bottom-left"></div>
            <div class="bolt-corner bottom-right"></div>
            
            <h1 class="text-4xl font-bold text-orange-500 mb-10 text-center tracking-wider">
                &lt; EDIT PART DETAILS /&gt;
            </h1>
            
            <?php if ($error): ?>
                <div class="bg-red-900/50 border-2 border-red-700 p-4 mb-6 rounded">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-6 w-6 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-red-300"><?= htmlspecialchars($error) ?></p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="bg-green-900/50 border-2 border-green-700 p-4 mb-6 rounded">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-6 w-6 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-green-300"><?= htmlspecialchars($success) ?></p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-sm font-medium text-orange-400 mb-2">&gt; Part Name:</label>
                        <input type="text" name="part_name" value="<?= htmlspecialchars($part['part_name']) ?>" 
                               class="form-input w-full px-4 py-3 rounded border-2 border-zinc-600 bg-zinc-700 text-orange-100 focus:border-orange-500 focus:ring-orange-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-orange-400 mb-2">&gt; Part Number:</label>
                        <input type="text" name="part_number" value="<?= htmlspecialchars($part['part_number']) ?>"
                               class="form-input w-full px-4 py-3 rounded border-2 border-zinc-600 bg-zinc-700 text-orange-100 focus:border-orange-500 focus:ring-orange-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-orange-400 mb-2">&gt; Price:</label>
                        <div class="relative">
                            <span class="absolute left-3 top-3 text-orange-300">$</span>
                            <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($part['price']) ?>"
                                   class="form-input w-full pl-8 pr-4 py-3 rounded border-2 border-zinc-600 bg-zinc-700 text-orange-100 focus:border-orange-500 focus:ring-orange-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-orange-400 mb-2">&gt; Stock:</label>
                        <input type="number" name="stock" value="<?= htmlspecialchars($part['stock']) ?>"
                               class="form-input w-full px-4 py-3 rounded border-2 border-zinc-600 bg-zinc-700 text-orange-100 focus:border-orange-500 focus:ring-orange-500">
                    </div>
                </div>

                <div class="flex justify-end space-x-4 pt-8 border-t-2 border-zinc-600">
                    <a href="index.php" 
                       class="px-6 py-3 rounded bg-zinc-700 text-orange-400 hover:bg-zinc-600 border-2 border-zinc-600 hover:border-orange-500 transition duration-150">
                        [CANCEL]
                    </a>
                    <button type="submit" 
                            class="px-6 py-3 rounded bg-orange-600 text-zinc-900 hover:bg-orange-500 border-2 border-orange-500 hover:border-orange-400 transition duration-150">
                        [SAVE_CHANGES]
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
