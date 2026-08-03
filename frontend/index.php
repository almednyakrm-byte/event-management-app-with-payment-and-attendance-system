<?php
session_start();

// Check if user is authenticated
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
    <title>تطبيق إدارة أحداث مع نظام دفع وتسجيل الحضور</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="flex justify-between items-center p-4 bg-emerald-600 text-white">
        <h1 class="text-3xl font-bold">تطبيق إدارة أحداث مع نظام دفع وتسجيل الحضور</h1>
        <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل الخروج</button>
    </div>
    <div class="flex justify-center items-center p-4">
        <div class="glassmorphism-card w-1/2 p-4">
            <h2 class="text-2xl font-bold">مرحباً بكم</h2>
            <p>إدارة أحداثك مع نظام دفع وتسجيل الحضور</p>
        </div>
    </div>
    <div class="flex justify-center items-center p-4">
        <div class="glassmorphism-card w-1/2 p-4">
            <h2 class="text-2xl font-bold">إحصائيات</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold">عدد الأحداث</h3>
                    <p id="events-count"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold">عدد المشاركين</h3>
                    <p id="participants-count"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold">عدد الدفعات</h3>
                    <p id="payments-count"></p>
                </div>
            </div>
        </div>
    </div>
    <div class="flex justify-center items-center p-4">
        <div class="glassmorphism-card w-1/2 p-4">
            <h2 class="text-2xl font-bold">روابط سريعة</h2>
            <ul class="list-none p-0 m-0">
                <li class="py-2">
                    <a href="events.php" class="text-lg font-bold hover:text-emerald-600">أحداث</a>
                </li>
                <li class="py-2">
                    <a href="participants.php" class="text-lg font-bold hover:text-emerald-600">المشاركين</a>
                </li>
                <li class="py-2">
                    <a href="payments.php" class="text-lg font-bold hover:text-emerald-600">الدفعات</a>
                </li>
            </ul>
        </div>
    </div>

    <script>
        // Fetch stats dynamically via Javascript API calls from the backend files
        fetch('api/stats.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('events-count').textContent = data.events_count;
                document.getElementById('participants-count').textContent = data.participants_count;
                document.getElementById('payments-count').textContent = data.payments_count;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


Note: This code assumes that you have a PHP file named `api/stats.php` that returns a JSON response with the stats data. You'll need to create this file and implement the API call to fetch the stats data.

Also, this code uses the `fetch` API to make a GET request to the `api/stats.php` file. If you're using an older browser that doesn't support the `fetch` API, you may need to use a library like Axios or jQuery to make the request.

Make sure to replace the `api/stats.php` file with your actual API endpoint that returns the stats data.