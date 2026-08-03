**list_المشاركين.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المشاركين</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .emerald-600 {
            color: #008E77;
        }
        .teal-500 {
            color: #0097A7;
        }
    </style>
</head>
<body class="bg-gray-100">
    <header class="bg-white shadow-md p-4">
        <nav class="flex justify-between items-center">
            <a href="index.php" class="text-emerald-600 font-bold">الصفحة الرئيسية</a>
            <div class="flex items-center">
                <img src="avatar.jpg" alt="avatar" class="w-8 h-8 rounded-full">
                <span class="ml-2 text-gray-600"><?= $_SESSION['username']; ?></span>
                <button class="ml-2 bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل الخروج</button>
            </div>
        </nav>
    </header>
    <main class="container mx-auto p-4">
        <h1 class="text-emerald-600 font-bold mb-4">المشاركين</h1>
        <div class="flex justify-between items-center mb-4">
            <button class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_المشاركين.php'">إضافة جديد</button>
            <input type="search" id="search" class="w-full p-2 pl-10 text-gray-600 focus:outline-none focus:ring focus:border-blue-500" placeholder="بحث...">
        </div>
        <table class="w-full border-collapse border border-gray-400">
            <thead>
                <tr>
                    <th class="border border-gray-400 p-2">الاسم</th>
                    <th class="border border-gray-400 p-2">الجوال</th>
                    <th class="border border-gray-400 p-2">الإجراءات</th>
                </tr>
            </thead>
            <tbody id="records">
                <!-- Records will be loaded here -->
            </tbody>
        </table>
    </main>
    <script>
        const searchInput = document.getElementById('search');
        const recordsTable = document.getElementById('records');

        searchInput.addEventListener('input', async () => {
            const searchQuery = searchInput.value.trim();
            const response = await fetch(`../backend/المشاركين.php?search=${searchQuery}`);
            const data = await response.json();
            recordsTable.innerHTML = '';
            data.forEach(record => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td class="border border-gray-400 p-2">${record.اسم}</td>
                    <td class="border border-gray-400 p-2">${record.جوال}</td>
                    <td class="border border-gray-400 p-2">
                        <a href="edit_المشاركين.php?id=${record.id}" class="text-teal-500 hover:text-teal-700">تعديل</a>
                        <button class="ml-2 bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteRecord(${record.id})">حذف</button>
                    </td>
                `;
                recordsTable.appendChild(row);
            });
        });

        async function deleteRecord(id) {
            if (confirm('هل تريد حذف هذا السجل؟')) {
                const response = await fetch(`../backend/المشاركين.php?id=${id}`, { method: 'DELETE' });
                if (response.ok) {
                    location.reload();
                } else {
                    alert('حدث خطأ أثناء الحذف');
                }
            }
        }

        async function loadRecords() {
            const response = await fetch('../backend/المشاركين.php');
            const data = await response.json();
            recordsTable.innerHTML = '';
            data.forEach(record => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td class="border border-gray-400 p-2">${record.اسم}</td>
                    <td class="border border-gray-400 p-2">${record.جوال}</td>
                    <td class="border border-gray-400 p-2">
                        <a href="edit_المشاركين.php?id=${record.id}" class="text-teal-500 hover:text-teal-700">تعديل</a>
                        <button class="ml-2 bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteRecord(${record.id})">حذف</button>
                    </td>
                `;
                recordsTable.appendChild(row);
            });
        }

        loadRecords();
    </script>
</body>
</html>

**backend/المشاركين.php**

<?php
// Database connection
$conn = mysqli_connect('localhost', 'username', 'password', 'database');

// Search query
$searchQuery = $_GET['search'] ?? '';

// SQL query
$query = "SELECT * FROM المشاركين";
if ($searchQuery) {
    $query .= " WHERE اسم LIKE '%$searchQuery%' OR جوال LIKE '%$searchQuery%'";
}

// Execute query
$result = mysqli_query($conn, $query);

// Fetch data
$data = array();
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

// JSON encode data
header('Content-Type: application/json');
echo json_encode($data);

// Close connection
mysqli_close($conn);
?>

// Delete record
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "DELETE FROM المشاركين WHERE id = '$id'";
    mysqli_query($conn, $query);
    echo 'Record deleted successfully';
    exit;
}