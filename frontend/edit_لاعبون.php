**edit_لاعبون.php**

<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Get id from URL
$id = $_GET['id'];

// Fetch existing record details
$url = '../backend/لاعبون.php?id=' . $id;
$response = file_get_contents($url);
$data = json_decode($response, true);

// Check if record exists
if (empty($data)) {
    echo 'Error: Record not found.';
    exit;
}

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل لاعب</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="max-w-md mx-auto p-4 bg-white rounded shadow-md">
        <h1 class="text-lg font-bold text-emerald-600 mb-4">تعديل لاعب</h1>
        <form id="edit-form" class="space-y-4">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">اسم اللاعب</label>
                <input type="text" id="name" name="name" class="block w-full px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-emerald-600 focus:border-emerald-600" value="<?= $data['name'] ?>">
            </div>
            <div>
                <label for="position" class="block text-sm font-medium text-gray-700">المركز</label>
                <input type="text" id="position" name="position" class="block w-full px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-emerald-600 focus:border-emerald-600" value="<?= $data['position'] ?>">
            </div>
            <div>
                <label for="team" class="block text-sm font-medium text-gray-700">الفرقة</label>
                <input type="text" id="team" name="team" class="block w-full px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-emerald-600 focus:border-emerald-600" value="<?= $data['team'] ?>">
            </div>
            <button type="submit" class="w-full px-4 py-2 text-sm font-medium text-white bg-emerald-600 border border-emerald-600 rounded-md hover:bg-emerald-700 focus:outline-none focus:ring focus:ring-emerald-600 focus:border-emerald-600">تعديل</button>
        </form>
    </div>

    <script>
        const form = document.getElementById('edit-form');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const response = await fetch('../backend/لاعبون.php', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    id: <?= $id ?>,
                    name: document.getElementById('name').value,
                    position: document.getElementById('position').value,
                    team: document.getElementById('team').value
                })
            });

            if (response.ok) {
                window.location.href = 'list_لاعبون.php';
            } else {
                console.error('Error:', response.statusText);
            }
        });
    </script>
</body>
</html>


**backend/لاعبون.php**

<?php
// Check if id is set
if (!isset($_GET['id'])) {
    http_response_code(400);
    exit;
}

// Connect to database
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get id
$id = $_GET['id'];

// Query to fetch existing record details
$stmt = $conn->prepare("SELECT * FROM لاعبون WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

// Fetch data
$data = $result->fetch_assoc();

// Check if record exists
if (empty($data)) {
    http_response_code(404);
    exit;
}

// Update record
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $json = json_decode(file_get_contents('php://input'), true);
    $name = $json['name'];
    $position = $json['position'];
    $team = $json['team'];

    $stmt = $conn->prepare("UPDATE لاعبون SET name = ?, position = ?, team = ? WHERE id = ?");
    $stmt->bind_param("sssi", $name, $position, $team, $id);
    $stmt->execute();

    http_response_code(200);
    exit;
}

// Close connection
$conn->close();
?>