<?php
// Start session
session_start();

// Session validation
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
include '../backend/db.php';

// Module slug
$mod_slug = 'لاعبون';

// Page title
$page_title = 'Create ' . $mod_slug;

// Include header
include 'header.php';
?>

<!-- Content -->
<div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-24">
    <h1 class="text-3xl text-emerald-600"><?= $page_title ?></h1>
    <form id="create-form">
        <div class="mt-4">
            <label for="name" class="block text-sm text-gray-600">Name</label>
            <input type="text" id="name" name="name" class="block w-full p-2 pl-10 text-sm text-gray-700 border border-gray-200 rounded-md focus:outline-none focus:ring-emerald-600 focus:border-emerald-600" required>
        </div>
        <div class="mt-4">
            <label for="position" class="block text-sm text-gray-600">Position</label>
            <input type="text" id="position" name="position" class="block w-full p-2 pl-10 text-sm text-gray-700 border border-gray-200 rounded-md focus:outline-none focus:ring-emerald-600 focus:border-emerald-600" required>
        </div>
        <div class="mt-4">
            <label for="team" class="block text-sm text-gray-600">Team</label>
            <input type="text" id="team" name="team" class="block w-full p-2 pl-10 text-sm text-gray-700 border border-gray-200 rounded-md focus:outline-none focus:ring-emerald-600 focus:border-emerald-600" required>
        </div>
        <div class="mt-4">
            <label for="number" class="block text-sm text-gray-600">Number</label>
            <input type="number" id="number" name="number" class="block w-full p-2 pl-10 text-sm text-gray-700 border border-gray-200 rounded-md focus:outline-none focus:ring-emerald-600 focus:border-emerald-600" required>
        </div>
        <button type="submit" class="mt-4 py-2 px-4 bg-emerald-600 text-white rounded-md hover:bg-teal-500">Create</button>
    </form>
</div>

<!-- Include footer -->
<?php include 'footer.php'; ?>

<!-- AJAX JavaScript -->
<script>
    $(document).ready(function() {
        $('#create-form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: '../backend/<?= $mod_slug ?>.php',
                data: $(this).serialize(),
                success: function() {
                    window.location.href = 'list_<?= $mod_slug ?>.php';
                }
            });
        });
    });
</script>