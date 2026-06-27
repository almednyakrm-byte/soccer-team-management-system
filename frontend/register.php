<?php
// Initialize session
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="h-screen bg-emerald-600 flex justify-center items-center">
    <div class="bg-teal-500 p-10 rounded-lg shadow-lg">
        <h1 class="text-3xl text-white font-bold mb-4">Register</h1>
        <form id="register-form">
            <div class="mb-4">
                <label for="username" class="block text-white text-sm font-bold mb-2">Username</label>
                <input type="text" id="username" name="username" pattern="[A-Za-z\u0600-\u06FF0-9\s]+" required class="block w-full p-2 text-white bg-teal-500 border border-white rounded">
                <span class="text-red-500 text-xs" id="username-error"></span>
            </div>
            <div class="mb-4">
                <label for="email" class="block text-white text-sm font-bold mb-2">Email</label>
                <input type="email" id="email" name="email" required class="block w-full p-2 text-white bg-teal-500 border border-white rounded">
                <span class="text-red-500 text-xs" id="email-error"></span>
            </div>
            <div class="mb-4">
                <label for="password" class="block text-white text-sm font-bold mb-2">Password</label>
                <input type="password" id="password" name="password" required class="block w-full p-2 text-white bg-teal-500 border border-white rounded">
                <span class="text-red-500 text-xs" id="password-error"></span>
            </div>
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded">Register</button>
        </form>
        <div id="register-response" class="text-white mt-4"></div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#register-form').submit(function(e) {
                e.preventDefault();
                var username = $('#username').val();
                var email = $('#email').val();
                var password = $('#password').val();

                if (username === '') {
                    $('#username-error').text('Username is required');
                } else if (!username.match(/[A-Za-z\u0600-\u06FF0-9\s]+/)) {
                    $('#username-error').text('Invalid username');
                } else {
                    $('#username-error').text('');
                }

                if (email === '') {
                    $('#email-error').text('Email is required');
                } else {
                    $('#email-error').text('');
                }

                if (password === '') {
                    $('#password-error').text('Password is required');
                } else {
                    $('#password-error').text('');
                }

                if (username !== '' && email !== '' && password !== '' && username.match(/[A-Za-z\u0600-\u06FF0-9\s]+/)) {
                    $.ajax({
                        type: 'POST',
                        url: '../backend/auth.php?action=register',
                        data: {
                            username: username,
                            email: email,
                            password: password
                        },
                        success: function(response) {
                            $('#register-response').text(response);
                        }
                    });
                }
            });
        });
    </script>
</body>
</html>