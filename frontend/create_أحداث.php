**create_أحداث.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../config/database.php';

// Check if form has been submitted
if (isset($_POST['submit'])) {
    // Validate form data
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $date = trim($_POST['date']);
    $time = trim($_POST['time']);
    $location = trim($_POST['location']);

    if (!empty($title) && !empty($description) && !empty($date) && !empty($time) && !empty($location)) {
        // Insert data into database
        $sql = "INSERT INTO `أحداث` (`title`, `description`, `date`, `time`, `location`) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $title, $description, $date, $time, $location);
        $stmt->execute();

        // Redirect back to list page
        header('Location: list_أحداث.php');
        exit;
    } else {
        $error = 'Please fill in all fields.';
    }
}

// Include header
require_once '../includes/header.php';

?>

<!-- Create Event Form -->
<div class="max-w-md mx-auto p-8 bg-white rounded-lg shadow-md">
    <h2 class="text-lg font-bold text-emerald-600 mb-4">Create Event</h2>
    <form id="create-event-form" method="post">
        <div class="mb-4">
            <label for="title" class="block text-sm font-bold text-gray-700">Title</label>
            <input type="text" id="title" name="title" class="w-full p-2 border border-gray-300 rounded-lg" required>
        </div>
        <div class="mb-4">
            <label for="description" class="block text-sm font-bold text-gray-700">Description</label>
            <textarea id="description" name="description" class="w-full p-2 border border-gray-300 rounded-lg" required></textarea>
        </div>
        <div class="mb-4">
            <label for="date" class="block text-sm font-bold text-gray-700">Date</label>
            <input type="date" id="date" name="date" class="w-full p-2 border border-gray-300 rounded-lg" required>
        </div>
        <div class="mb-4">
            <label for="time" class="block text-sm font-bold text-gray-700">Time</label>
            <input type="time" id="time" name="time" class="w-full p-2 border border-gray-300 rounded-lg" required>
        </div>
        <div class="mb-4">
            <label for="location" class="block text-sm font-bold text-gray-700">Location</label>
            <input type="text" id="location" name="location" class="w-full p-2 border border-gray-300 rounded-lg" required>
        </div>
        <button type="submit" name="submit" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">Create Event</button>
        <?php if (isset($error)) : ?>
            <p class="text-red-500 mt-2"><?= $error ?></p>
        <?php endif; ?>
    </form>
</div>

<!-- Include footer -->
<?php require_once '../includes/footer.php'; ?>

<script>
    $(document).ready(function() {
        $('#create-event-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/أحداث.php',
                data: formData,
                success: function(response) {
                    if (response === 'success') {
                        window.location.href = 'list_أحداث.php';
                    } else {
                        alert('Error creating event.');
                    }
                },
                error: function(xhr, status, error) {
                    alert('Error creating event.');
                }
            });
        });
    });
</script>

Note: This code assumes you have jQuery and a database connection set up. You'll need to modify the database connection and AJAX URL to match your specific setup. Additionally, this code uses a simple validation check to ensure all fields are filled in before submitting the form. You may want to add more robust validation depending on your specific requirements.