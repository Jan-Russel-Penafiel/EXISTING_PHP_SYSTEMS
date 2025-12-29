<?php
// reports.php - EHR Reports Module

// Connect to the database
include('database_connection.php');

// Fetch data from the database based on the type of report
function getReportData($reportType) {
    global $conn;

    switch ($reportType) {
        case 'students_report':
            $query = "SELECT Num, FirstName, LastName, IDNumber, GmailAccount, 
                             DATE_FORMAT(BirthDate, '%M %d, %Y') AS BirthDate, 
                             Age, Gender, Course, Yr, Section ,years 
                      FROM personal_info";
            break;
        
        
            case 'treatments_report':
                $query = "SELECT Num, IDNumber, IllName, MedName, Temperature, BloodPressure, Status, 
                                 DATE_FORMAT(Appointment_Date, '%M %d, %Y %h:%i %p') AS Appointment_Date,
                                 alert_sent, years 
                          FROM illmed";
                break;
            
        case 'consultations_report':
            $query = "SELECT * FROM intv";
            break;
        case 'personnels_report':
            $query = "SELECT Num, IDNumber, FirstName,LastName,GmailAccount, Department,Position,Temperature,
          BloodPressure,HeartRate,BloodSugar,years   FROM faculty";
            break;
        case 'medicine_inventory_report':
            $query = "SELECT Num,medicine_name,supplier_name,quantity FROM medicine_inventory";
            break;
        case 'medical_history_report':
            $query = "SELECT Num,height,weight,heartrate,bloodpressure,temperature,year FROM medical_history";
            break;
    
           
        default:
            return [];
    }

    $result = mysqli_query($conn, $query);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// Handle report type selection
$reportType = isset($_GET['report_type']) ? $_GET['report_type'] : 'personal_info_report';
$reportData = getReportData($reportType);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <title>EHR Reports</title>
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

.main-content {
    background-color: rgba(173, 216, 230, 0.50);
    border-radius: 8px;
    padding: 15px; /* Reduced padding */
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    font-size: 14px; /* Reduced font size */
    text-align: center;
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
        .main-content {
    background-color: rgba(173, 216, 230, 0.50); /* Light blue background with 50% transparency */
    border-radius: 8px;
    padding: 0px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    font-size: 12px;
    justify-content: center; /* Center horizontally */
    align-items: center; /* Center vertically */
    text-align: center;
    height: auto; /* Set a fixed height */
   
}
        h1 {
            color: white;
            font-size: 40px;
        }
        h3 {
            margin-bottom: 20px;
            color: #4CAF50;
            font-size: 20px;
            border-bottom: 2px solid #4CAF50;
            padding-bottom: 10px;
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
            background-color: green;
            color: white;
        }
        tr:hover {
            background-color: lightgreen;
        }
        .error-message {
            color: red;
            margin-top: 15px;
            font-weight: bold;
        }

        .form-group {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-bottom: 20px;
    align-items: center; /* Center align items */
}

label {
    font-weight: bold;
    color: #555;
}

.input-select {
    width: 25%; /* Width can be adjusted */
    padding: 10px;
    text-align: center;
    font-size: 1rem;
    border: 1px solid #ccc;
    border-radius: 5px;
    background-color: #f9f9f9;
    transition: border-color 0.3s;
}

.input-select:focus {
    border-color: #007bff;
}

.btn {
    padding: 10px 15px;
    background-color: #007bff;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 1rem;
    cursor: pointer;
    transition: background-color 0.3s;
}

.btn:hover {
    background-color: #0056b3;
}

.form-group select {
    cursor: pointer;
}

        /* Responsive Design */
        @media (max-width: 768px) {
            .sidebar {
                width: 100px;
            }
            .container {
                margin-left: 120px;
            }
            .sidebar a {
                padding: 10px 15px;
            }
            .container {
                padding: 15px;
            }

            h1 {
                font-size: 1.5rem;
            }

            .btn {
                font-size: 0.9rem;
            }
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



<body>
<?php
// Assuming you've already established a connection and fetched reportData based on report type

// Sorting logic
$sortColumn = isset($_GET['sort_column']) ? $_GET['sort_column'] : null;
$sortOrder = isset($_GET['sort_order']) ? $_GET['sort_order'] : 'ASC';

// Validate sort order
$sortOrder = strtoupper($sortOrder) === 'DESC' ? 'DESC' : 'ASC';

// Sort report data if a valid column is selected
if ($sortColumn && in_array($sortColumn, array_keys($reportData[0]))) {
    usort($reportData, function ($a, $b) use ($sortColumn, $sortOrder) {
        if ($sortOrder === 'ASC') {
            return $a[$sortColumn] <=> $b[$sortColumn];
        } else {
            return $b[$sortColumn] <=> $a[$sortColumn];
        }
    });
}
?>

<div class="container">
    <div class="main-content">
        <header>
            <h1>REPORTS MODULE</h1>
        </header>
        <form method="GET" action="reports.php" class="form-group">
            <label for="report_type">Select Report Type:</label>
            <select id="report_type" name="report_type" class="input-select">
                <option value="students_report" <?= ($reportType == 'students_report') ? 'selected' : '' ?>>Students Report</option>
                <option value="treatments_report" <?= ($reportType == 'treatments_report') ? 'selected' : '' ?>>Treatments Report</option>
                <option value="consultations_report" <?= ($reportType == 'consultations_report') ? 'selected' : '' ?>>Consultations Report</option>
                <option value="personnels_report" <?= ($reportType == 'personnels_report') ? 'selected' : '' ?>>Personnels Report</option>
                <option value="medicine_inventory_report" <?= ($reportType == 'medicine_inventory_report') ? 'selected' : '' ?>>Medicines Inventory Report</option>
                <option value="medical_history_report" <?= ($reportType == 'medical_history_report') ? 'selected' : '' ?>>Medicals History Report</option>
            </select>
            <button type="submit" class="btn">Generate Report</button>
        </form>

        <div class="table-container">
            <table id="recordsTable">
                <thead>
                    <tr>
                        <!-- Dynamically generate table headers based on report data -->
                        <?php if (!empty($reportData)) {
                            foreach (array_keys($reportData[0]) as $column) {
                                echo "<th data-order='asc'>"; // Add data-order attribute
                                echo ucfirst(str_replace('_', ' ', $column));
                                echo "</th>";
                            }
                        } ?>
                    </tr>
                </thead>
                <tbody>
                    <!-- Populate table rows with report data -->
                    <?php if (!empty($reportData)) {
                        foreach ($reportData as $row) {
                            echo "<tr>";
                            foreach ($row as $cell) {
                                echo "<td>" . htmlspecialchars($cell) . "</td>";
                            }
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='100%' style='color: red;'>No data available for this report.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
// Close the database connection
mysqli_close($conn);
?>

<script>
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

