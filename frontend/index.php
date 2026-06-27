<?php
session_start();
if (!isset($_SESSION['authenticated'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة فرق كرة قدم</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="h-screen bg-gray-100">
    <div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-24">
        <div class="flex justify-end mb-4">
            <button class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded" onclick="logout()">تسجيل الخروج</button>
        </div>
        <h1 class="text-3xl text-emerald-600 mb-4">مرحباً!</h1>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-lg shadow-md p-4 glassmorphism-card">
                <h2 class="text-lg text-emerald-600 mb-2">عدد اللاعبون</h2>
                <p id="players-count" class="text-3xl text-teal-500"></p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-4 glassmorphism-card">
                <h2 class="text-lg text-emerald-600 mb-2">عدد المباريات</h2>
                <p id="matches-count" class="text-3xl text-teal-500"></p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-4 glassmorphism-card">
                <h2 class="text-lg text-emerald-600 mb-2">ترتيب الفرق</h2>
                <p id="teams-rank" class="text-3xl text-teal-500"></p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-4 glassmorphism-card">
                <h2 class="text-lg text-emerald-600 mb-2">مباريات قادمة</h2>
                <p id="upcoming-matches" class="text-3xl text-teal-500"></p>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
            <a href="players.php" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded">إدارة اللاعبون</a>
            <a href="matches.php" class="bg-teal-500 hover:bg-teal-600 text-white font-bold py-2 px-4 rounded">إدارة المباريات</a>
            <a href="rank.php" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded">إدارة الترتيب</a>
        </div>
    </div>

    <script>
        function logout() {
            window.location.href = 'logout.php';
        }

        // Fetch stats dynamically via Javascript API calls from the backend files
        fetch('api/players-count.php')
            .then(response => response.json())
            .then(data => document.getElementById('players-count').innerText = data.count);

        fetch('api/matches-count.php')
            .then(response => response.json())
            .then(data => document.getElementById('matches-count').innerText = data.count);

        fetch('api/teams-rank.php')
            .then(response => response.json())
            .then(data => document.getElementById('teams-rank').innerText = data.rank);

        fetch('api/upcoming-matches.php')
            .then(response => response.json())
            .then(data => document.getElementById('upcoming-matches').innerText = data.count);
    </script>
</body>
</html>