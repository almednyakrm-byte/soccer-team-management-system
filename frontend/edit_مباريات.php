<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: list_مباريات.php');
    exit;
}

$id = $_GET['id'];

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل مباراة</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="max-w-md mx-auto mt-10 p-4 bg-white rounded-lg shadow-md">
        <h2 class="text-2xl font-bold text-emerald-600 mb-4">تعديل مباراة</h2>
        <form id="edit-mbaryat-form">
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700">اسم المباراة</label>
                <input type="text" id="name" name="name" class="block w-full p-2 pl-10 text-sm text-gray-700 border border-gray-200 rounded-lg focus:outline-none focus:ring-emerald-600 focus:border-emerald-600">
            </div>
            <div class="mb-4">
                <label for="date" class="block text-sm font-medium text-gray-700">تاريخ المباراة</label>
                <input type="date" id="date" name="date" class="block w-full p-2 pl-10 text-sm text-gray-700 border border-gray-200 rounded-lg focus:outline-none focus:ring-emerald-600 focus:border-emerald-600">
            </div>
            <div class="mb-4">
                <label for="time" class="block text-sm font-medium text-gray-700">وقت المباراة</label>
                <input type="time" id="time" name="time" class="block w-full p-2 pl-10 text-sm text-gray-700 border border-gray-200 rounded-lg focus:outline-none focus:ring-emerald-600 focus:border-emerald-600">
            </div>
            <div class="mb-4">
                <label for="team1" class="block text-sm font-medium text-gray-700">فريق 1</label>
                <input type="text" id="team1" name="team1" class="block w-full p-2 pl-10 text-sm text-gray-700 border border-gray-200 rounded-lg focus:outline-none focus:ring-emerald-600 focus:border-emerald-600">
            </div>
            <div class="mb-4">
                <label for="team2" class="block text-sm font-medium text-gray-700">فريق 2</label>
                <input type="text" id="team2" name="team2" class="block w-full p-2 pl-10 text-sm text-gray-700 border border-gray-200 rounded-lg focus:outline-none focus:ring-emerald-600 focus:border-emerald-600">
            </div>
            <button type="submit" class="w-full p-2 text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg focus:outline-none focus:ring-emerald-600 focus:border-emerald-600">تعديل</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $.ajax({
                type: 'GET',
                url: '../backend/مباريات.php?id=<?php echo $id; ?>',
                dataType: 'json',
                success: function(data) {
                    $('#name').val(data.name);
                    $('#date').val(data.date);
                    $('#time').val(data.time);
                    $('#team1').val(data.team1);
                    $('#team2').val(data.team2);
                }
            });

            $('#edit-mbaryat-form').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/مباريات.php',
                    data: formData,
                    success: function(data) {
                        window.location.href = 'list_مباريات.php';
                    }
                });
            });
        });
    </script>
</body>
</html>