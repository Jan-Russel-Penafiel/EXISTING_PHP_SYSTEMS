<?php
include("database_connection.php");

// Fetching the student records from the database
$query = "SELECT * FROM bsit ORDER BY LastName ASC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BSIT DBMS</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            margin: 0;
            padding: 20px;
        }
        h1 , h2{
            text-align: center;
            color: #1e88e5;
            margin-bottom: 20px;
            font-size: 2.5rem;
            text-transform: uppercase;
        }
        .center {
            text-align: center;
            margin-bottom: 20px;
        }
        .btn {
            background-color: #1e88e5;
            border: none;
            color: white;
            padding: 12px 25px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            margin: 4px 2px;
            cursor: pointer;
            border-radius: 5px;
            transition: background-color 0.3s ease, transform 0.2s ease;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }
        .btn:hover {
            background-color: #1565c0;
            transform: scale(1.05);
        }
        .btn-danger {
            background-color: #f44336;
        }
        .btn-danger:hover {
            background-color: #e53935;
        }
        .search-input {
            width: 50%;
            padding: 12px;
            margin-bottom: 20px;
            border: 2px solid #ccc;
            border-radius: 5px;
            transition: border-color 0.3s ease;
            font-size: 16px;
        }
        .search-input:focus {
            border-color: #1e88e5;
            outline: none;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            background-color: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 5px;
            overflow: hidden;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 5px;
            text-align: center;
            transition: background-color 0.2s ease;
        }
        th {
            background-color: #1e88e5;
            color: white;
            text-transform: uppercase;
            font-size: 0.9rem;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        tr:hover {
            background-color: #e3f2fd;
        }
        .no-records {
            text-align: center;
            padding: 20px;
            color: #666;
        }
        @media (max-width: 768px) {
            .btn {
                padding: 10px 20px;
                font-size: 14px;
            }
            .search-input {
                padding: 10px;
            }
            th, td {
                padding: 8px;
            }
        }
        /* Additional styles for better UI */
        .container {
            max-width: 1300px;
            margin: auto;
            padding: 20px;
            background: #ffffff;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        .icon {
            margin-right: 8px;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            color: #666;
        }
        .footer a {
            color: #1e88e5;
            text-decoration: none;
        }
        .footer a:hover {
            text-decoration: underline;
        }
    </style>
    <script>
        function deleteRecord(entity, id) {
            if (confirm("Are you sure you want to delete this record?")) {
                $.ajax({
                    url: 'delete.php',
                    type: 'GET',
                    data: { entity: entity, id: id },
                    success: function(response) {
                        alert('Record deleted successfully.');
                        location.reload();
                    },
                    error: function(xhr, status, error) {
                        alert('An error occurred while deleting the record.');
                    }
                });
            }
        }

        function searchTable() {
            const input = document.getElementById("searchInput");
            const filter = input.value.toLowerCase();
            const table = document.getElementById("bsitTable");
            const tr = table.getElementsByTagName("tr");

            for (let i = 1; i < tr.length; i++) {
                let rowFound = false;
                const td = tr[i].getElementsByTagName("td");

                for (let j = 0; j < td.length; j++) {
                    const txtValue = td[j].textContent || td[j].innerText;
                    if (txtValue.toLowerCase().indexOf(filter) > -1) {
                        rowFound = true;
                        break;
                    }
                }
                tr[i].style.display = rowFound ? "" : "none";
            }
        }
    </script>
</head>
<body>

<div class="container">
    <h1>Welcome to the Student Management System</h1>
    <div class="center">
        <a href="insert.php" class="btn"><i class="fas fa-plus-circle icon"></i>INSERT</a>
    </div>

    <div class="center">
        <input type="text" id="searchInput" class="search-input" onkeyup="searchTable()" placeholder="Search for students...">
    </div>

    <h2>Students</h2>

    <table id="bsitTable">
        <thead>
            <tr>
                <th>Number</th>
                <th>Last Name</th>
                <th>First Name</th>
                <th>Middle Initial</th>
                <th>ID Number</th>
                <th>Mobile Number</th>
                <th>Sex</th>
                <th>Age</th>
                <th>Religion</th>
                <th>Region</th>
                <th>Course Curriculum</th>
                <th>Remarks</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php 
                // Initialize counter for renumbering
                $counter = 1; 
                while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $counter++ ?></td>
                        <td><?= htmlspecialchars($row['LastName']) ?></td>
                        <td><?= htmlspecialchars($row['FirstName']) ?></td>
                        <td><?= htmlspecialchars($row['MiddleInitial']) ?></td>
                        <td><?= htmlspecialchars($row['IDNumber']) ?></td>
                        <td><?= htmlspecialchars($row['MobileNumber']) ?></td>
                        <td><?= htmlspecialchars($row['Sex']) ?></td>
                        <td><?= htmlspecialchars($row['Age']) ?></td>
                        <td><?= htmlspecialchars($row['Religion']) ?></td>
                        <td><?= htmlspecialchars($row['Region']) ?></td>
                        <td><?= htmlspecialchars($row['Course_Curriculum']) ?></td>
                        <td><?= htmlspecialchars($row['Remarks']) ?></td>
                        <td>
                            <button class="btn" onclick="window.location.href='edit.php?id=<?= $row['Num'] ?>'"><i class="fas fa-edit"></i>Edit</button>
                            <button class="btn btn-danger" onclick="deleteRecord('bsit', <?= $row['Num'] ?>)"><i class="fas fa-trash"></i>Delete</button>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="13" class="no-records">No records found</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    <div class="footer">
    <p>&copy; 2024 Student Management System. All rights reserved. | <a href="about.php">About Us</a></p>
</div>

</body>
</html>