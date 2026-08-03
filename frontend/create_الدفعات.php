**create_الدفعات.php**

<?php
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

require_once '../config/db.php';

$mod_slug = 'الدفعات';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $amount = $_POST['amount'];

    $sql = "INSERT INTO $mod_slug (name, description, amount) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('sss', $name, $description, $amount);
    $stmt->execute();

    if ($stmt->affected_rows === 1) {
        header('Location: list_'.$mod_slug.'.php');
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة دفعة جديدة</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .bg-emerald-600 {
            background-color: #0d9488;
        }
        .text-teal-500 {
            color: #009688;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold text-gray-900 mb-4">إضافة دفعة جديدة</h1>
        <form id="create-form" class="bg-emerald-600 p-4 rounded-md shadow-md">
            <div class="grid grid-cols-1 gap-4">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">اسم الدفعة</label>
                    <input type="text" id="name" name="name" class="block w-full px-4 py-2 text-sm text-gray-700 border border-gray-300 rounded-md" required>
                </div>
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700">وصف الدفعة</label>
                    <textarea id="description" name="description" class="block w-full px-4 py-2 text-sm text-gray-700 border border-gray-300 rounded-md" required></textarea>
                </div>
                <div>
                    <label for="amount" class="block text-sm font-medium text-gray-700">مبلغ الدفعة</label>
                    <input type="number" id="amount" name="amount" class="block w-full px-4 py-2 text-sm text-gray-700 border border-gray-300 rounded-md" required>
                </div>
            </div>
            <button type="submit" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded-md">حفظ</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#create-form').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'POST',
                    url: '../backend/الدفعات.php',
                    data: formData,
                    success: function(response) {
                        if (response === 'success') {
                            window.location.href = 'list_'.$mod_slug+'.php';
                        } else {
                            alert('Error: ' + response);
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>

**Note:** Make sure to replace `../backend/الدفعات.php` with the actual URL of your backend script that handles the form submission. Also, ensure that the `list_الدفعات.php` file exists and is accessible.