<?php
// Start session
session_start();

// Include database connection file
include("database_connection.php"); // Ensure correct path to the connection file

// Query to fetch IDNumber and calculate Age in 'personal_info'
$queryPersonalInfo = "SELECT IDNumber, 
                      YEAR(CURDATE()) - YEAR(Birthdate) - (DATE_FORMAT(CURDATE(), '%m%d') < DATE_FORMAT(Birthdate, '%m%d')) AS Age 
                      FROM personal_info ORDER BY Num ASC";
                      
$resultPersonalInfo = mysqli_query($conn, $queryPersonalInfo);

// Get the current year
$currentYear = date("Y");

// Check if a year is selected
$selectedYear = isset($_GET['years']) ? intval($_GET['years']) : $currentYear;

// Renumber 'Num' field in 'illmed' table with error handling
$renumberQuery = "SET @new_num = 0;
                  UPDATE illmed SET Num = (@new_num := @new_num + 1) ORDER BY Appointment_Date ASC";

if (!$conn->multi_query($renumberQuery)) {
    // Output an error message and terminate if renumbering fails
    die("Error renumbering records: " . $conn->error);
}

// Ensure each query is executed before moving on
while ($conn->next_result()) {
    if ($conn->more_results()) continue;
    break;
}

// Modify query to join tables on IDNumber, ensuring no duplication of Num
$sql = "SELECT DISTINCT illmed.Num, illmed.IllName, illmed.MedName, illmed.Temperature, 
               illmed.BloodPressure, illmed.Status, illmed.Appointment_Date, illmed.years, 
               personal_info.IDNumber
        FROM illmed 
      INNER JOIN personal_info ON illmed.IDNumber = personal_info.IDNumber
        WHERE illmed.years = ? 
        ORDER BY illmed.Num ASC";  // Sorting by 'Num'

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $selectedYear); // Bind the selected year to the SQL statement
$stmt->execute();
$resultIntv = $stmt->get_result();

// Close the statement and connection
$stmt->close();
$conn->close();
?>


 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Treatment Records</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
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
    font-size: 12px;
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
    background-color: red; /* Blue button for better visibility */
    color: white;
    border: none;
    padding: 10px 15px; /* Increased padding */
    border-radius: 4px;
    cursor: pointer;
    transition: background 0.3s, transform 0.2s; /* Added transform for effect */
}

.btn:hover {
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
            margin-bottom: 5px; /* Space between menu and other content */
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
        .button-container {
            text-align: center;
            margin-bottom: 20px;
        }

        .button {
            background-color: green; /* Green button color */
            color: white; /* Text color */
            padding: 12px 20px; /* Padding */
            text-decoration: none; /* Remove underline */
            border-radius: 5px; /* Rounded corners */
            margin: 0 5px; /* Margin between buttons */
            font-size: 16px; /* Larger font size */
            transition: background-color 0.3s, transform 0.3s; /* Transition for hover effect */
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* Box shadow */
        }

        .button:hover {
            background-color: #218838; /* Darker shade on hover */
            transform: translateY(-2px); /* Slight lift on hover */
        }
        .no-records {
            text-align: center;
            margin-top: 20px;
            font-size: 18px; /* Larger font size for message */
            color: #dc3545; /* Red color for no records */
        }
        .btn1 {
            background-color: blue; /* Blue button for better visibility */
    color: white;
    border: none;
    padding: 10px 15px; /* Increased padding */
    border-radius: 4px;
    cursor: pointer;
    transition: background 0.3s, transform 0.2s; /* Added transform for effect */
        }

.btn1:hover {
    background-color: green; /* Darker green on hover */
}

/* General styles for the select element */
select {
    width: 95.5%; /* Full width */
    padding: 10px; /* Padding for better spacing */
    border: 1px solid #ccc; /* Light gray border */
    border-radius: 5px; /* Rounded corners */
    font-size: 14px; /* Larger font size for readability */
    background-color: #f9f9f9; /* Light background color */
    color: #333; /* Dark text color */
    transition: border-color 0.3s; /* Smooth transition for border color */
    margin-left: 10px;
}

/* Style when the select element is focused */
select:focus {
    border-color: #66afe9; /* Change border color on focus */
    outline: none; /* Remove default outline */
    box-shadow: 0 0 5px rgba(102, 175, 233, .5); /* Add a subtle shadow */
}

/* Style for the disabled option */
select option[disabled] {
    color: #999; /* Gray color for the placeholder */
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
      
        <h3>Treatment Records for Year <?php echo $selectedYear; ?></h3>

        <?php if ($resultIntv->num_rows > 0): ?>
    <table id="recordsTable">
        <thead>
            <tr>
                <th data-order="asc">Number</th>
                <th data-order="asc">ID Number</th>
                <th data-order="asc">Illness Name</th>
                <th data-order="asc">Medication Name</th>
                <th data-order="asc">Temperature</th>
                <th data-order="asc">Blood Pressure</th>
                <th data-order="asc">Status</th>
                <th data-order="asc">Appointment Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($resultIntv)): ?>
                <tr>
                    <td><?php echo $row['Num']; ?></td>
                    <td><?php echo $row['IDNumber']; ?></td>
                    <td><?php echo $row['IllName']; ?></td>
                    <td><?php echo $row['MedName']; ?></td>
                    <td><?php echo $row['Temperature']; ?></td>
                    <td><?php echo $row['BloodPressure']; ?></td>
                    <td><?php echo $row['Status']; ?></td>
                    <td><?= date("F j, Y, h:i A", strtotime($row['Appointment_Date'])) ?></td>
                    <td>
                    <button class="btn1" onclick="openEditModal(<?php echo htmlspecialchars(json_encode($row)); ?>)">Edit</button>
                        <button class="btn" onclick="deleteRecord(<?php echo $row['Num']; ?>)">Delete</button>
                
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?>
    <p class="no-records">No treatment records found for the selected year.</p>
<?php endif; ?>

<!-- Edit Modal -->
<div id="editModal" class="modal" style="display:none;">
    <div class="modal-content">
        <span class="close" onclick="closeEditModal()">&times;</span>
        <h2>EDIT TREATMENTS</h2>
        <form id="editForm">
            <input type="hidden" name="Num" id="editNum">

            
            <div class="form-group">
            <label for="IllName">Illness Name:</label>
<select name="IllName" id="editIllName" required>
<option value="Flu">1. Flu</option>
                <option value="Colds">2. Colds</option>
                <option value="Headache">3. Headache</option>
                <option value="Cough">4. Cough</option>
                <option value="Allergy">5. Allergy</option>
                <option value="Hyper Acidity">6. Hyper Acidity</option>
                <option value="Diarrhea">7. Diarrhea</option>
                <option value="Stomachache (Hypogastric)">8. Stomachache (Hypogastric)</option>
                <option value="">Other</option>
  
</select>

            </div>

            <div class="form-group">
                <label for="MedName">Medication Name:</label>
<select name="MedName" id="editMedName" required>
<option value="Paracetamol">1. Paracetamol</option>
                <option value="Ibuprofen">2. Ibuprofen</option>
                <option value="Mefenamic">3. Mefenamic</option>
                <option value="Lagundi">4. Lagundi</option>
                <option value="Ceterizine">5. Ceterizine</option>
                <option value="Antacid">6. Antacid</option>
                <option value="Loperamide">7. Loperamide</option>
                <option value="Warm Compress">8. Warm Compress</option>
</select>

            </div>

            <div class="form-group">
    <label for="Temperature">Temperature:</label>
    <input type="text" name="Temperature" id="editTemperature" required>
</div>

<div class="form-group">
    <label for="BloodPressure">Blood Pressure:</label>
    <input type="text" name="BloodPressure" id="editBloodPressure"  required>
</div>

<div class="form-group">
    <label for="Status">Status:</label>
    <input type="text" name="Status" id="editStatus" required readonly>
</div>


<div class="form-group">
    <label for="Appointment_Date">Appointment Date:</label>
    <input type="datetime-local" name="Appointment_Date" id="editAppointmentDate" required>
</div>


            <button type="button" onclick="submitEditForm()">Save Changes</button>
        </form>
    </div>
</div>

<script>
// Function to open the edit modal and populate data
function openEditModal(rowData) {
    document.getElementById('editNum').value = rowData.Num;
    document.getElementById('editIllName').value = rowData.IllName;
    document.getElementById('editMedName').value = rowData.MedName;
    document.getElementById('editTemperature').value = rowData.Temperature;
    document.getElementById('editBloodPressure').value = rowData.BloodPressure;
    document.getElementById('editStatus').value = rowData.Status;
    document.getElementById('editAppointmentDate').value = new Date(rowData.Appointment_Date).toISOString().slice(0, -1);
    
    document.getElementById('editModal').style.display = 'block';
}

// Function to close the edit modal
function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
}

// AJAX function to submit the edited data
function submitEditForm() {
    const formData = new FormData(document.getElementById('editForm'));

    fetch('update_illmed.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Record updated successfully!');
            location.reload();
        } else {
            alert('Failed to update record: ' + data.error);
        }
    })
    .catch(error => {
        alert('Error: ' + error.message);
    });
}
</script>

<!-- Modal styling -->
<style>
/* Modal backdrop */
.modal {
    position: fixed;
    z-index: 1000; /* Increased z-index for better stacking */
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: hidden;
    background-color: rgba(0, 0, 0, 0.7); /* Darker background for better focus */
}

/* Modal content */
.modal-content {
    background-color: lightblue; /* Dark
    border-radius: 8px; /* Added border radius for rounded corners */
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2); /* Subtle shadow for depth */
    margin: 4% auto;
    padding: 20px;
    width: 90%; /* Wider modal for larger screens */
    max-width: 500px;
    transition: transform 0.3s ease; /* Smooth opening animation */
    transform: translateY(-30px); /* Start position for animation */
    border-radius: 5px;

}

/* Modal open animation */
.modal.show .modal-content {
    transform: translateY(0); /* End position for animation */
}

/* Close button styling */
.close {
    color: #888; /* Slightly darker for better visibility */
    float: right;
    font-size: 28px;
    font-weight: bold;
    transition: color 0.2s; /* Smooth transition on hover */
}

.close:hover,
.close:focus {
    color: #ff0000; /* Change to red on hover for better visibility */
    text-decoration: none;
    cursor: pointer;
}

/* Form group styling */
.form-group {
    margin-bottom: 15px; /* Space between form fields */
}

label {
    display: block; /* Labels on their own line */
    margin-bottom: 5px; /* Space below labels */
}

/* Input field styling */
input[type="text"], input[type="datetime-local"] {
    width: calc(100% - 20px); /* Full width minus padding */
    padding: 10px; /* Padding for input fields */
    border: 1px solid #ccc; /* Border for inputs */
    border-radius: 4px; /* Rounded corners for inputs */
}

/* Button styling */
button {
    background-color: #28a745; /* Green background for the button */
    color: white; /* White text */
    padding: 10px 15px; /* Padding around text */
    border: none; /* Remove border */
    border-radius: 4px; /* Rounded corners */
    cursor: pointer; /* Pointer cursor on hover */
}

button:hover {
    background-color: blue; /* Darker green on hover */
}

/* Responsive design adjustments */
@media (max-width: 600px) {
    .modal-content {
        width: 95%; /* Adjust width for smaller screens */
    }

    .close {
        font-size: 24px; /* Slightly smaller close button on small screens */
    }
}
</style>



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
                window.location.href = 'delete_illmed.php?id=' + id; // Redirect to delete script
            }
        }

 // Search function to filter the faculty table
 function searchTable() {
                const input = document.getElementById('searchInput');
                const filter = input.value.toLowerCase();
                const table = document.getElementById('recordsTable');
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

</body>
</html>
