<?php
// Start session
session_start();

// Include database connection file
include("database_connection.php");

// Get the current year
$currentYear = date("Y");

// Check if a year is selected (use 'years' to match the second code)
$selectedYear = isset($_GET['years']) ? intval($_GET['years']) : $currentYear;

// Renumber the records in the 'faculty' table
$renumberQuery = "SET @new_num = 0;
                  UPDATE faculty SET Num = (@new_num := @new_num + 1) ORDER BY Num ASC";

if ($conn->multi_query($renumberQuery)) {
    while ($conn->next_result()) {
        if ($conn->more_results()) continue;
        break;
    }
}

// Prepare and execute a query to fetch records from 'faculty' for the selected year
$sql = "SELECT Num, IDNumber, FirstName, LastName, GmailAccount, Department, Position, 
               IF(Temperature = 0, '', Temperature) AS Temperature, 
               IF(BloodPressure = 0, '', BloodPressure) AS BloodPressure, 
               IF(HeartRate = 0, '', HeartRate) AS HeartRate, 
               IF(BloodSugar = 0, '', BloodSugar) AS BloodSugar,
               years
        FROM faculty 
        WHERE years = ? 
        ORDER BY Num ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $selectedYear);
$stmt->execute();
$resultFaculty = $stmt->get_result();

if (!$resultFaculty) {
    die("Error fetching data: " . mysqli_error($conn));
}

// Close the statement and connection
$stmt->close();
$conn->close();
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <title>Personnel Records</title>
    <style>
            * {
    margin: 0;
    padding: 0;
    box-sizing: border-box; /* Ensures padding and border are included in element's total width and height */
}

/* Additional Improvements */
html, body {
    height: 100%; /* Ensures the body takes the full height of the viewport */
    font-size: 16px; /* Base font size for better scaling */
    line-height: 1.5; /* Improved line height for readability */
}

/* A smoother scroll experience */
html {
    scroll-behavior: smooth; /* Smooth scrolling for anchor links */
}

/* Prevent overflow on small screens */
body {
    overflow-x: hidden; /* Prevents horizontal overflow */
}

/* Ensure all elements have consistent transition properties */
*,
*:before,
*:after {
    transition: all 0.3s ease; /* Smooth transition for all properties */
}

/* Target specific elements for consistent styling */
h1, h2, h3, h4, h5, h6 {
    margin-bottom: 10px; /* Consistent margin for headings */
}

p {
    margin-bottom: 15px; /* Consistent margin for paragraphs */
}

a {
    text-decoration: none; /* Remove underline from links */
    color: inherit; /* Inherit color for links */
    transition: color 0.3s; /* Smooth color transition for links */
}

a:hover {
    color: #1abc9c; /* Change link color on hover */
}
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; /* Clean font */
    font-size: 18px; /* Adjust to suit the design */
    background-color: lightblue; /* Soft background color */
    color: black; /* Darker text for better readability */
  
   
}
body {
    background-image: url(image.jpeg);
    background-repeat: no-repeat;
    background-size: 100% 100%;
    background-attachment: fixed;
    
}

header {
    background-color: green; /* Green for a fresh look */
    color: white;
    display: flex;
    justify-content: center; /* Center horizontally */
    align-items: center; /* Center vertically */
    text-align: center;
    padding: 20px 0;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); /* Slight shadow for depth */
    height: 100px; /* Define a fixed height for better vertical alignment */
    border-radius: 8px;
}


.sidebar {
    background-color: #2c3e50;
    width: 200px; /* Reduced width */
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    padding-top: 10px;
    overflow-y: auto;
    z-index: 1000;
    transition: width 0.3s;
}

.sidebar a {
    display: flex;
    align-items: center;
    padding: 8px; /* Reduced padding */
    text-decoration: none;
    color: white;
    font-size: 12px; /* Reduced font size */
}

.sidebar a:hover {
    background-color: green;
    border-radius: 5px;
}

.container {
    margin-left: 200px; /* Adjusted for new sidebar width */
    padding: 15px; /* Reduced padding */
    transition: margin-left 0.3s;
}


        .resizer {
            width: 10px; /* Width of the resizer */
            cursor: ew-resize; /* Cursor style */
            position: fixed; /* Fixed position */
            top: 0;
            left: 195px; /* Initially set to match the sidebar width */
            height: 100vh; /* Full height */
            background-color: transparent; /* Invisible, can change for visibility */
            z-index: 1100; /* Above sidebar */
        }

.main-content { 
    background-color: rgba(173, 216, 230, 0.50); /* Light blue background with 50% transparency */
    border-radius: 8px;
    padding: 0px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    font-size: 11.5px;
    justify-content: center; /* Center horizontally */
    align-items: center; /* Center vertically */
    text-align: center;
    height: auto; /* Set a fixed height */
   
}



h3 {
    margin-bottom: 20px;
    color: green; /* Keeping the green theme */
    font-size: 24px; /* Larger font for headings */
    border-bottom: 2px solid #4CAF50; /* Underline for emphasis */
    padding-bottom: 10px; /* Spacing below the heading */
}

h1 {
    margin-bottom: 5px;
    color: white; /* Keeping the green theme */
    font-size: 40px; /* Larger font for headings */
    border-bottom: 0px solid #4CAF50; /* Underline for emphasis */
    padding-bottom: 0px; /* Spacing below the heading */
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th, td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #ddd;
    
}

th {
            background-color: green; /* Green header */
            color: white;
            font-weight: bold; /* Bold text for headers */
            cursor: pointer; /* Change cursor to pointer for clickable headers */
            
        }


tr:hover {
    background-color: lightgreen; /* Light green hover for rows */
}

.btn {
    background-color: blue; /* Blue button for better visibility */
    color: white;
    border: none;
    padding: 10px 10px; /* Increased padding */
    border-radius: 4px;
    cursor: pointer;
    transition: background 0.3s, transform 0.2s; /* Added transform for effect */
}

.btn:hover {
    background-color: darkblue; /* Darker blue on hover */
    transform: scale(1.05); /* Slightly enlarges button */
}

.button {
    background-color: red; /* Blue button for better visibility */
    color: white;
    border: none;
    padding: 10px 15px; /* Increased padding */
    border-radius: 4px;
    cursor: pointer;
    transition: background 0.3s, transform 0.2s; /* Added transform for effect */
}

.button:hover {
    background-color: darkred; /* Darker blue on hover */
    transform: scale(1.05); /* Slightly enlarges button */
}




        #searchInput {
            width: 50%;
            padding: 10px; /* Increased padding for comfort */
            margin: 10px 0; /* Space between elements */
            border: 1px solid #ccc; /* Border for input fields */
            border-radius: 5px; /* Rounded corners */
            font-size: 14px; /* Consistent font size */
        }

        #searchContainer {
            margin-bottom: 5px; /* Space below the search bar */
        }

        select {
    padding: 10px;
    border: 1px solid #ccc; /* Light gray border */
    border-radius: 4px; /* Slightly rounded corners */
    font-size: 14px;
    margin-right: 20px; /* Space between dropdown and search input */
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); /* Subtle shadow for depth */
    font-family: 'Fira Code', monospace;
}

input[type="text"] {
    padding: 10px;
    border: 1px solid #ccc; /* Light gray border */
    border-radius: 4px; /* Slightly rounded corners */
    font-size: 14px;
    width: 200px; /* Width for the search input */
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); /* Subtle shadow for depth */
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; /* Clean font */
}

input[type="text"]:focus, select:focus {
    border-color: #007bff; /* Change border color on focus */
    outline: none; /* Remove default outline */
    box-shadow: 0 0 5px rgba(0, 123, 255, 0.5); /* Light blue shadow on focus */
}

.alert-btn {
            background-color: red;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 4px;
            cursor: pointer;
            transition: background 0.3s, transform 0.2s;
            margin-left: 10px;
            margin-top: 3px;
        }

        .alert-btn:hover {
            background-color: blue; /* Darker shade on hover */
    transform: translateY(-2px); /* Lift the button slightly */
    border-color: #1e7e34; /* Change border color on hover */
        }

        .btn1 {
            background-color: green;
            color: white;
            border: none;
            padding: 12px 18px;
            border-radius: 4px;
            cursor: pointer;
            transition: background 0.3s, transform 0.2s;
            margin-left: 10px;
}

.btn1:hover {
    background-color: blue; /* Darker shade on hover */
    transform: translateY(-2px); /* Lift the button slightly */
    border-color: #1e7e34; /* Change border color on hover */
}

.btn1:active {
    transform: translateY(1px); /* Slightly lower when clicked */
}

.button-container {
    display: flex;
    align-items: center;
    gap: 10px;
}
.icon-container {
    width: 30px; /* Smaller width */
    height: 21.3px; /* Smaller height */
    display: flex;
    justify-content: center;
    align-items: center;
    background-color: lightblue;
    border-radius: 50%;
    margin-right: 3px; /* Smaller margin */
    font-size: 16px; /* Smaller font size */
}


.logout { background-color: #ff4c4c; } /* Red */
.dashboard { background-color: #4caf50; } /* Green */
.students { background-color: #2196f3; } /* Blue */
.faculty { background-color: #9c27b0; } /* Purple */
.consultations { background-color: #ff9800; } /* Orange */
.treatments { background-color: #f44336; } /* Dark Red */
.medical { background-color: #009688; } /* Teal */
.inventory { background-color: #673ab7; } /* Deep Purple */
.online-appointment { background-color: #3f51b5; } /* Indigo */
.search { background-color: #00bcd4; } /* Cyan */
.alert { background-color: #ffeb3b; } /* Yellow */
.events { background-color: #ff5722; } /* Deep Orange */
.account { background-color: #607d8b; } /* Blue Grey */
.reports { background-color: #795548; } /* Brown */

.icon-container i {
    color: #fff; /* White icon color */
}

.logo-container {
    text-align: center; /* Center the logo */
    margin-bottom: 20px; /* Space below the logo */
    margin-left: 55px; /* Automatically adds space on the left */
    margin-right: 0; /* Optional: Ensure no right margin */
    width: 80px; /* Reduced width for a more compact look */
    height: 80px; /* Reduced height for a more compact look */
    border-radius: 50%; /* Makes the container circular */
    overflow: hidden; /* Hides overflow */
    display: flex; /* Center the image within the circle */
    justify-content: center; /* Center horizontally */
    align-items: center; /* Center vertically */
    padding-left: 0; /* Remove left padding for perfect centering */
    background-color: #fff; /* Optional: background color for visibility */
    border: 2px solid green; /* Optional: border for better visibility */
}

.sksu-logo {
    width: 100%; /* Makes the logo responsive to container size */
    height: auto; /* Maintain aspect ratio */
}
.menu {
            position: relative;
            display: inline-block;
            text-align: center;
            margin-bottom: 10px; /* Space between menu and other content */
        }

        .menu-button {
            background-color: blue; /* Blue button color */
            color: white; /* Text color */
            padding: 10px 15px; /* Padding */
            text-decoration: none; /* Remove underline */
            border-radius: 5px; /* Rounded corners */
            font-size: 16px; /* Larger font size */
            transition: background-color 0.3s; /* Transition for hover effect */
            cursor: pointer; /* Pointer cursor */
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* Subtle shadow */
        }

        .menu-button:hover {
            background-color: darkblue; /* Darker shade on hover */
        }

        .dropdown-content {
            display: none; /* Hidden by default */
            position: absolute; /* Positioning */
            background-color: white; /* White background for dropdown */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Box shadow */
            z-index: 1; /* Ensure it is above other content */
            min-width: 160px; /* Minimum width for dropdown */
        }

        .dropdown-content a {
            color: black; /* Text color */
            padding: 12px 16px; /* Padding for links */
            text-decoration: none; /* Remove underline */
            display: block; /* Make links block elements */
            transition: background-color 0.3s; /* Transition for hover effect */
        }

        .dropdown-content a:hover {
            background-color: #f1f1f1; /* Light gray on hover */
        }
      
        .no-records {
            text-align: center;
            margin-top: 20px;
            font-size: 18px; /* Larger font size for message */
            color: #dc3545; /* Red color for no records */
        }

      
    </style>
</head>
<body>
<div class="sidebar">
<div class="logo-container">
        <img src="sksu-logo.jpg" alt="SKSU Logo" class="sksu-logo">
        </div> 
        <a href="logout_admin.php"><span class="icon-container logout"><i class="fas fa-sign-out-alt"></i></span> Logout</a>
<a href="dashboard.php"><span class="icon-container dashboard"><i class="fas fa-tachometer-alt"></i></span> Dashboard</a>
<a href="display_faculty.php"><span class="icon-container faculty"><i class="fas fa-chalkboard-teacher"></i></span> Personnel Records</a>
<a href="student_information.php"><span class="icon-container students"><i class="fas fa-user-graduate"></i></span> Students Records</a>
<a href="display_intv.php"><span class="icon-container consultations"><i class="fas fa-comments"></i></span> Consultations Records</a>
<a href="display_illmed.php"><span class="icon-container treatments"><i class="fas fa-stethoscope"></i></span> Treatments Records</a>
<a href="display_medical.php"><span class="icon-container medical"><i class="fas fa-file-medical"></i></span> Medical History</a>
<a href="display_inventory.php"><span class="icon-container inventory"><i class="fas fa-capsules"></i></span> Medicine Inventory</a>
<a href="display_online_appointment.php"><span class="icon-container online-appointment"><i class="fas fa-laptop"></i></span> Online Appointments</a>
<a href="search.php"><span class="icon-container search"><i class="fas fa-search"></i></span> Search Engine</a>
<a href="events.php"><span class="icon-container events"><i class="fas fa-calendar-alt"></i></span> Create Events</a>
<a href="alert.php"><span class="icon-container alert"><i class="fas fa-exclamation-triangle"></i></span> View Alerts</a>
<a href="account.php"><span class="icon-container account"><i class="fas fa-user-circle"></i></span> View Accounts</a>
<a href="reports.php"><span class="icon-container reports"><i class="fas fa-file-alt"></i></span> View Reports</a>


</div>


<div class="resizer"></div>

<div class="container">
    <div class="main-content">
        <header>
            <h1>SCHOOL CLINIC RECORDS</h1>
        </header>
        
        <div id="searchContainer">
            <input type="text" id="searchInput" onkeyup="searchTable()" placeholder="Search for records..." />
        </div>
        
        <div class="menu">
            <div class="menu-button" onclick="toggleDropdown()">Select Year</div>
            <div class="dropdown-content" id="yearDropdown">
                <?php for ($year = 2024; $year <= 2050; $year++): ?>
                    <a href="?years=<?php echo $year; ?>" class="<?php echo ($year == $selectedYear) ? 'active' : ''; ?>">
                        <?php echo $year; ?>
                    </a>
                <?php endfor; ?>
            </div>
        </div> 

        <form action="alert_faculty.php" method="post" style="margin-bottom: 10px;">
            <a href="events_faculty.php" class="btn1">📅Create Event for All Personnel</a>
            <button type="submit" class="alert-btn">⚠️ View Health Status to All Personnel</button>
        </form>

        <h3>Personnel Records for School Year <?php echo $selectedYear; ?></h3>

        <!-- Faculty Table -->
        <table id="recordsTable">
            <thead>
                <tr>
                <th data-order="asc">Number</th>
            <th data-order="asc">First Name</th>
            <th data-order="asc">Last Name</th>
            <th data-order="asc">ID Number</th>
            <th data-order="asc">Gmail Account</th>
            <th data-order="asc">Department</th>
            <th data-order="asc">Position</th>
            <th data-order="asc">Temperature</th>
            <th data-order="asc">Blood Pressure</th>
            <th data-order="asc">Heart Rate</th>
            <th data-order="asc">Blood Sugar</th>
            <th>Action</th>
                   
                
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($resultFaculty) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($resultFaculty)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['Num']); ?></td>
                            <td><?php echo htmlspecialchars($row['FirstName']); ?></td>
                            <td><?php echo htmlspecialchars($row['LastName']); ?></td>
                            <td><?php echo htmlspecialchars($row['IDNumber']); ?></td>
                            <td><?php echo htmlspecialchars($row['GmailAccount']); ?></td>
                            <td><?php echo htmlspecialchars($row['Department']); ?></td>
                            <td><?php echo htmlspecialchars($row['Position']); ?></td>
                            <td><?php echo htmlspecialchars($row['Temperature']); ?></td>
                            <td><?php echo htmlspecialchars($row['BloodPressure']); ?></td>
                            <td><?php echo htmlspecialchars($row['HeartRate']); ?></td>
                            <td><?php echo htmlspecialchars($row['BloodSugar']); ?></td>
                          
                            <td>
                                <div class="button-container">
                                    <a href="insert_faculty.php?Num=<?php echo $row['Num']; ?>" class="btn">Ins/Upd</a>
                                    <button class="button" onclick="deleteRecord(<?php echo $row['Num']; ?>)">Delete</button>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="13" class="no-records">No personnel records found for the selected year.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        
    </div>
</div>


        <script>
 // Toggle dropdown menu visibility
 function toggleDropdown() {
            const dropdown = document.getElementById("yearDropdown");
            dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
        }

        // Close dropdown if clicked outside
        window.onclick = function(event) {
            if (!event.target.matches('.menu-button')) {
                const dropdowns = document.getElementsByClassName("dropdown-content");
                for (let i = 0; i < dropdowns.length; i++) {
                    if (dropdowns[i].style.display === "block") {
                        dropdowns[i].style.display = "none";
                    }
                }
            }
        };
function deleteRecord(id) {
            if (confirm("Are you sure you want to delete this record?")) {
                window.location.href = 'delete_faculty.php?id=' + id; // Redirect to delete script
            }
        }

            // Search function to filter the faculty table
            function searchTable() {
                const input = document.getElementById('searchInput');
                const filter = input.value.toLowerCase();
                const table = document.getElementById('facultyTable');
                const tr = table.getElementsByTagName('tr');
                
                for (let i = 1; i < tr.length; i++) { // Skip the header row
                    let rowVisible = false;
                    const td = tr[i].getElementsByTagName('td');
                    
                    for (let j = 0; j < td.length; j++) {
                        if (td[j]) {
                            const textValue = td[j].textContent || td[j].innerText;
                            if (textValue.toLowerCase().indexOf(filter) > -1) {
                                rowVisible = true;
                                break; // No need to check other columns if one column has a match
                            }
                        }
                    }
                    
                    tr[i].style.display = rowVisible ? '' : 'none'; // Show or hide row
                }
            }

            function sortTable(columnIndex) {
    const table = document.getElementById("recordsTable");
    const rows = Array.from(table.rows).slice(1); // Get all rows except the header
    const headerCell = table.getElementsByTagName("th")[columnIndex];
    const isAscending = headerCell.getAttribute("data-order") === "asc";

    // Sort rows based on the column index
    rows.sort((a, b) => {
        const aText = a.cells[columnIndex].innerText.trim();
        const bText = b.cells[columnIndex].innerText.trim();
        
        // Determine data type and compare accordingly
        let comparison = 0;
        if (!isNaN(aText) && !isNaN(bText)) {
            // If the text is numeric, compare as numbers
            comparison = parseFloat(aText) - parseFloat(bText);
        } else if (Date.parse(aText) && Date.parse(bText)) {
            // If the text is a date, compare as dates
            comparison = new Date(aText) - new Date(bText);
        } else {
            // Otherwise, compare as strings
            comparison = aText.localeCompare(bText);
        }

        return isAscending ? comparison : -comparison; // Toggle for sort order
    });

    // Clear existing rows and re-append sorted rows
    while (table.rows.length > 1) {
        table.deleteRow(1);
    }
    rows.forEach(row => table.appendChild(row));

    // Toggle sort order for next click
    const newOrder = isAscending ? "desc" : "asc";
    headerCell.setAttribute("data-order", newOrder);

    // Remove sort indicators from all headers
    Array.from(table.getElementsByTagName("th")).forEach(th => {
        th.classList.remove("sort-asc", "sort-desc");
    });

    // Add the appropriate class to the header for visual indication
    headerCell.classList.add(isAscending ? "sort-desc" : "sort-asc");
}

// Set up event listeners for the header cells
document.querySelectorAll("#recordsTable th").forEach((header, index) => {
    header.setAttribute("data-order", "asc"); // Set initial sort order
    header.addEventListener("click", () => sortTable(index));
});


        </script>

<script>
    const resizer = document.querySelector('.resizer');
    const sidebar = document.querySelector('.sidebar');
    const container = document.querySelector('.container');

    let isResizing = false;

    resizer.addEventListener('mousedown', (event) => {
        isResizing = true;
    });

    window.addEventListener('mousemove', (event) => {
        if (!isResizing) return;
        const newWidth = event.clientX;
        sidebar.style.width = `${newWidth}px`;
        container.style.marginLeft = `${newWidth}px`;
        resizer.style.left = `${newWidth}px`; // Adjust the position of the resizer
    });

    window.addEventListener('mouseup', () => {
        isResizing = false;
    });
</script>
    </div>
</div>

</body>
</html>
