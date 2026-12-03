
<!DOCTYPE html>
<html>
<head>
    <title>Training Institute</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
        }

        header {
            background: #243348;
            color: white;
            padding: 25px;
            text-align: center;
        }

        .container {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin: 70px 20px;
        }

        .card {
            background: white;
            padding: 35px;
            width: 280px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 12px #ddd;
        }

        a {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 12px 22px;
            text-decoration: none;
            border-radius: 5px;
        }

        a:hover {
            background: #1d4ed8;
        }
    </style>
</head>

<body>

<header>
    <h1>Training Institute Management System</h1>
    <p>Student and Course Management</p>
</header>

<div class="container">

    <div class="card">
        <h2>Manage Students</h2>
        <p>View, add, update and delete students.</p>
        <a href="/students">View Students</a>
    </div>

    <div class="card">
        <h2>Manage Courses</h2>
        <p>View, add, update and delete courses.</p>
        <a href="/courses">View Courses</a>
    </div>

</div>

</body>
</html>