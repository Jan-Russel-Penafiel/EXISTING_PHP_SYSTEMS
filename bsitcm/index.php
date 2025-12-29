<?php
include("database_connection.php");

$query = "SELECT * FROM bsit ORDER BY LastName ASC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>BSIT-CM DBMS</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
           body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa, #c3cfe2);
            margin: 0;
            padding: 20px;
        }
        h1 {
            text-align: center;
            color: #333;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
        }
        .center {
            text-align: center;
            margin-bottom: 20px;
        }
        .btn {
            background-color: #4CAF50;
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
        }
        .btn:hover {
            background-color: #45a049;
            transform: scale(1.05);
        }
        .btn-danger {
            background-color: #f44336;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }
        .btn-danger:hover {
            background-color: #e53935;
            transform: scale(1.05);
        }
        .search-input {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 2px solid #ccc;
            border-radius: 5px;
            transition: border-color 0.3s ease;
        }
        .search-input:focus {
            border-color: #4CAF50;
            outline: none;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            background-color: #fff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            border-radius: 5px;
            overflow: hidden;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #4CAF50;
            color: white;
            transition: background-color 0.3s ease;
        }
        th:hover {
            background-color: #45a049;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        tr:hover {
            background-color: #f1f1f1;
            transition: background-color 0.2s ease;
        }
        td {
            transition: background-color 0.2s ease;
        }
    </style>
    <script>
        function deleteRecord(entity, id) {
            if (confirm("Are you sure you want to delete this record?")) {
                $.ajax({
                    url: 'delete.php',
                    type: 'GET',
                    data: {
                        entity: entity,
                        id: id
                    },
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

        // Function to filter table rows based on search input
        function searchTable() {
            var input, filter, table, tr, td, i, j, txtValue;
            input = document.getElementById("searchInput");
            filter = input.value.toLowerCase();
            table = document.getElementById("bsitTable");
            tr = table.getElementsByTagName("tr");

            for (i = 1; i < tr.length; i++) {
                tr[i].style.display = "none";
                td = tr[i].getElementsByTagName("td");
                for (j = 0; j < td.length; j++) {
                    if (td[j]) {
                        txtValue = td[j].textContent || td[j].innerText;
                        if (txtValue.toLowerCase().indexOf(filter) > -1) {
                            tr[i].style.display = "";
                            break;
                        }
                    }
                }
            }
        }
    </script>
</head>
<body>

<h1>Welcome to Student Management System</h1>
<div class="center">
    <a href="insert.php" class="btn">INSERT</a>
</div>

<!-- Search input field -->
<div class="center">
    <input type="text" id="searchInput" class="search-input" onkeyup="searchTable()" placeholder="Search for students..">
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
        <?php
        include("database_connection.php");
        $query = "SELECT * FROM bsit ORDER BY LastName ASC";
        $result = mysqli_query($conn, $query);
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>".$row['Num']."</td>";
                echo "<td>".$row['LastName']."</td>";
                echo "<td>".$row['FirstName']."</td>";
                echo "<td>".$row['MiddleInitial']."</td>";
                echo "<td>".$row['IDNumber']."</td>";
                echo "<td>".$row['MobileNumber']."</td>";
                echo "<td>".$row['Sex']."</td>";
                echo "<td>".$row['Age']."</td>";
                echo "<td>".$row['Religion']."</td>";
                echo "<td>".$row['Region']."</td>";
                echo "<td>".$row['Course_Curriculum']."</td>";
                echo "<td>".$row['Remarks']."</td>";
                echo "<td>
                        <button class='btn' onclick='window.location.href=\"edit.php?id=".$row['Num']."\"'>Edit</button>
                        <button class='btn btn-danger' onclick='deleteRecord(\"bsit\", ".$row['Num'].")'>Delete</button>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='13'>No records found</td></tr>";
        }
        mysqli_close($conn);
        ?>
        
    </tbody>
</table>

</body>
</html>
