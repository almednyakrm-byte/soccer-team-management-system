**list_ترتيب.php**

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
    <title>ترتيب</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
        }
        .header {
            background-color: #1a1d23;
            color: #fff;
            padding: 1rem;
            text-align: center;
        }
        .header a {
            color: #fff;
            text-decoration: none;
        }
        .header a:hover {
            color: #ccc;
        }
        .table-container {
            max-width: 800px;
            margin: 2rem auto;
        }
        .table-container table {
            border-collapse: collapse;
            width: 100%;
        }
        .table-container table th, .table-container table td {
            border: 1px solid #ddd;
            padding: 1rem;
            text-align: left;
        }
        .table-container table th {
            background-color: #f0f0f0;
        }
        .search-bar {
            padding: 1rem;
            background-color: #f7f7f7;
            border: 1px solid #ddd;
            border-radius: 0.5rem;
        }
        .search-bar input[type="search"] {
            width: 100%;
            padding: 1rem;
            border: none;
            border-radius: 0.5rem;
        }
        .search-bar input[type="search"]:focus {
            outline: none;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="header">
        <a href="index.php">الرئيسية</a>
        <span class="text-lg font-bold">مركز إدارة</span>
        <span class="text-lg font-bold">اسم المستخدم: <?= $_SESSION['username'] ?></span>
        <a href="logout.php" class="text-lg font-bold text-teal-500 hover:text-teal-600">تسجيل الخروج</a>
    </div>
    <div class="container mx-auto p-4">
        <div class="flex justify-between mb-4">
            <h1 class="text-3xl font-bold text-emerald-600">ترتيب</h1>
            <a href="create_ترتيب.php" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded">إضافة جديد</a>
        </div>
        <div class="search-bar">
            <input type="search" id="search-input" placeholder="بحث...">
            <button class="bg-teal-500 hover:bg-teal-600 text-white font-bold py-2 px-4 rounded" id="search-button">بحث</button>
        </div>
        <div class="table-container">
            <table id="table">
                <thead>
                    <tr>
                        <th>اسم</th>
                        <th>وصف</th>
                        <th>تاريخ الإضافة</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody id="table-body">
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/fetch@2.0.3/dist/fetch.min.js"></script>
    <script>
        const searchInput = document.getElementById('search-input');
        const searchButton = document.getElementById('search-button');
        const tableBody = document.getElementById('table-body');

        searchButton.addEventListener('click', async () => {
            const searchTerm = searchInput.value.trim();
            if (searchTerm) {
                const response = await fetch('../backend/ترتيب.php', {
                    method: 'GET',
                    params: { search: searchTerm }
                });
                const data = await response.json();
                renderTable(data);
            } else {
                renderTable(await fetch('../backend/ترتيب.php').then(response => response.json()));
            }
        });

        async function renderTable(data) {
            tableBody.innerHTML = '';
            data.forEach(item => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${item.اسم}</td>
                    <td>${item.وصف}</td>
                    <td>${item.تاريخ_الإضافة}</td>
                    <td>
                        <a href="edit_ترتيب.php?id=${item.id}" class="text-emerald-600 hover:text-emerald-700">تعديل</a>
                        <button class="text-red-600 hover:text-red-700" onclick="deleteItem(${item.id})">حذف</button>
                    </td>
                `;
                tableBody.appendChild(row);
            });
        }

        async function deleteItem(id) {
            if (confirm('هل أنت متأكد من حذف هذا العنصر؟')) {
                const response = await fetch('../backend/ترتيب.php', {
                    method: 'DELETE',
                    params: { id }
                });
                if (response.ok) {
                    renderTable(await fetch('../backend/ترتيب.php').then(response => response.json()));
                } else {
                    alert('حدث خطأ أثناء الحذف');
                }
            }
        }
    </script>
</body>
</html>

**ترتيب.php (backend)**

<?php
// Database connection
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Search query
if (isset($_GET['search'])) {
    $searchTerm = $_GET['search'];
    $query = "SELECT * FROM ترتيب WHERE اسم LIKE '%$searchTerm%' OR وصف LIKE '%$searchTerm%'";
} else {
    $query = "SELECT * FROM ترتيب";
}

// Fetch data
$result = $conn->query($query);
$data = array();
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

// Output data
header('Content-Type: application/json');
echo json_encode($data);

// Delete query
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "DELETE FROM ترتيب WHERE id = '$id'";
    $conn->query($query);
    echo json_encode(array('success' => true));
}

$conn->close();
?>

Note: This is a basic implementation and you should adjust it according to your specific requirements and database schema. Also, make sure to replace the placeholders with your actual database credentials and table names.