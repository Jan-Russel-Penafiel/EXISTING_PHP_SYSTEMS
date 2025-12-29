<?php
session_start();
include("database_connection.php");
require 'vendor/autoload.php'; // Adjust the path as necessary

// Include PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Secure credentials using environment variables
$emailUsername = getenv('EMAIL_USERNAME');
$emailPassword = getenv('EMAIL_PASSWORD');

// Function to send email using PHPMailer without auto-deleting faculty after sending alert
function sendAlertEmail($email, $firstName, $lastName, $criticalStatuses, $facultyId) {
    $mail = new PHPMailer(true);
    
    try {
        $mail->SMTPDebug = 0;
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'penafielliezl1122@gmail.com';
        $mail->Password = 'jryi njov tqmd ogct';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('penafielliezl1122@gmail.com', 'Health Alert System');
        $mail->addAddress($email, $firstName . ' ' . $lastName);

        $mail->isHTML(true);
        $mail->Subject = "Health Alert: Critical Conditions Detected for $firstName $lastName";
        $mail->Body = "
            <html>
            <head>
                <style>
                    body {
                        font-family: Arial, sans-serif;
                        color: #333;
                        line-height: 1.6;
                    }
                    h1 {
                        color: #d9534f;
                        font-size: 24px;
                    }
                    p {
                        font-size: 16px;
                    }
                    ul {
                        list-style-type: none;
                        padding: 0;
                    }
                    li {
                        background-color: #f8d7da;
                        margin: 5px 0;
                        padding: 10px;
                        border-left: 4px solid #d9534f;
                    }
                    .footer {
                        margin-top: 20px;
                        font-size: 14px;
                        color: #666;
                    }
                </style>
            </head>
            <body>
                <h1>Urgent Health Alert</h1>
                <p>Dear $firstName $lastName,</p>
                <p>Our monitoring system has detected the following critical health conditions:</p>
                <ul>
                    <li>" . implode('</li><li>', $criticalStatuses) . "</li>
                </ul>
                <p>Please take immediate precautions and consult a healthcare professional if necessary.</p>
                <p>Stay safe and take care of your health.</p>
                <div class='footer'>
                    <p>Regards,<br>Health Monitoring System</p>
                </div>
            </body>
            </html>";
        

        $mail->send();
        echo 'Message has been sent.';

    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}

// Define critical health thresholds
$criticalTemperature = 38.0;
$criticalBP = ['high' => 140, 'low' => 90];
$criticalHeartRate = 100;
$criticalBloodSugar = 180;

// Function to determine critical statuses
function getCriticalStatus($temperature, $bloodPressure, $heartRate, $bloodSugar) {
    global $criticalTemperature, $criticalBP, $criticalHeartRate, $criticalBloodSugar;

    $criticalStatuses = [];
    
    if ($temperature > $criticalTemperature) {
        $criticalStatuses[] = 'High Temperature';
    }
    
    $bpParts = explode("/", $bloodPressure);
    $systolicBP = isset($bpParts[0]) ? (int)$bpParts[0] : 0;
    $diastolicBP = isset($bpParts[1]) ? (int)$bpParts[1] : 0;
    if ($systolicBP > $criticalBP['high'] || $diastolicBP > $criticalBP['low']) {
        $criticalStatuses[] = 'Abnormal Blood Pressure';
    }
    
    if ($heartRate > $criticalHeartRate) {
        $criticalStatuses[] = 'High Heart Rate';
    }
    
    if ($bloodSugar > $criticalBloodSugar) {
        $criticalStatuses[] = 'High Blood Sugar';
    }

    return $criticalStatuses;
}

// Handle faculty deletion
function deleteFaculty($facultyId, $conn) {
    $deleteQuery = "DELETE FROM faculty WHERE Num = ?";
    $stmt = $conn->prepare($deleteQuery);
    $stmt->bind_param("i", $facultyId);

    if ($stmt->execute()) {
        echo " Faculty member deleted successfully.";
    } else {
        echo " Error deleting faculty member: " . $conn->error;
    }
}

// If the form was submitted, process the alert for the specific faculty
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['faculty_id'])) {
    $facultyId = $_POST['faculty_id'];

    $query = "SELECT * FROM faculty WHERE Num = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $facultyId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $faculty = $result->fetch_assoc();

        $criticalStatuses = getCriticalStatus(
            $faculty['Temperature'], 
            $faculty['BloodPressure'], 
            $faculty['HeartRate'], 
            $faculty['BloodSugar']
        );

        if (!empty($criticalStatuses)) {
            sendAlertEmail($faculty['GmailAccount'], $faculty['FirstName'], $faculty['LastName'], $criticalStatuses, $facultyId);
        } else {
            echo 'No critical health conditions detected.';
        }
    } else {
        echo 'Faculty member not found.';
    }
}

$queryFaculty = "SELECT * FROM faculty";
$resultFaculty = $conn->query($queryFaculty);

if (!$resultFaculty) {
    echo "Error fetching faculty data: " . $conn->error;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Health Alerts</title>
    <style>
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
    border-radius: 10px;
}

        h1 {
            color: white;
            text-align: center;
            margin-bottom: 20px;
            font-size: 40px;
        }

        table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 3px;
}

th, td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #ddd;
    
}

th {
            background-color: red; /* Green header */
            color: white;
            font-weight: bold; /* Bold text for headers */
            cursor: pointer; /* Change cursor to pointer for clickable headers */
            
        }


tr:hover {
    background-color: lightgreen; /* Light green hover for rows */
}

        .critical {
            background-color: #ffe5e5;
        }

        .alert {
            color: #dc3545;
            font-weight: bold;
        }

        .alert-btn {
            background-color: red;
            color: white;
            border: none;
            padding: 10px 5px;
            border-radius: 4px;
            cursor: pointer;
            transition: background 0.3s, transform 0.2s;
            font-weight: 500;
        }

        .alert-btn:hover {
            background-color: darkred;
            transform: scale(1.05);
        }

        .button-container {
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        .delete-btn {
            background-color: #dc3545;
            color: white;
        }

        .delete-btn:hover {
            background-color: #c82333;
            transform: scale(1.05);
        }

        #backButton {
            display: inline-block; /* Allows padding and margin */
            background-color: #007bff; /* Blue background */
            color: white; /* White text */
            padding: 10px 20px; /* Padding around the text */
            font-size: 16px; /* Font size */
            border-radius: 5px; /* Rounded corners */
            text-decoration: none; /* Remove underline */
            transition: background-color 0.3s, transform 0.2s; /* Transition effects */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Subtle shadow effect */
            margin: 10px; /* Margin for spacing */
            width: 2.5%;
            

        }

        #backButton:hover {
            background-color: darkred; /* Darker blue on hover */
            transform: translateY(-2px); /* Slight lift effect */
        }

        #backButton:active {
            transform: translateY(0); /* Reset lift effect on click */
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2); /* Reduce shadow on click */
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
            margin-bottom: 20px; /* Space below the search bar */
        }

        .main-content { 
    background-color: rgba(173, 216, 230, 0.50); /* Light blue background with 50% transparency */
    border-radius: 8px;
    padding: 0px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    font-size: 16px;
    justify-content: center; /* Center horizontally */
    align-items: center; /* Center vertically */
    text-align: center;
    height: auto; /* Set a fixed height */
    width: 100%;
   
}

.container {
           
            padding: 0px;
            transition: margin-left 0.3s;
            width: 100%;
        }

        .button {
    background-color: red; /* Blue button for better visibility */
    color: white;
    border: none;
    padding: 10px 15px; /* Increased padding */
    border-radius: 4px;
    cursor: pointer;
    transition: background 0.3s, transform 0.2s; /* Added transform for effect */
    margin-top: 10px;
}

.button:hover {
    background-color: darkred; /* Darker blue on hover */
    transform: scale(1.05); /* Slightly enlarges button */
}

.critical-status {
    color: #dc3545; /* Red color to signify danger */
    font-weight: bold;
    font-size: 1.1em;
    background-color: #ffe5e5; /* Light red background for emphasis */
    padding: 0px;
    border-radius: 5px;
    box-shadow: 0 2px 4px rgba(220, 53, 69, 0.2);
}

        @media (max-width: 600px) {
            table, th, td {
                font-size: 14px;
            }

            .alert-btn {
                padding: 8px 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
    <div class="main-content">
    <header>
        <h1>FACULTY MONITORING HEALTH STATUS</h1>
        <a id="backButton" href="display_faculty.php">Back</a>
    </header>

    <div id="searchContainer">
        <input type="text" id="searchInput" onkeyup="searchTable()" placeholder="Search for records..." />
    </div>

    <table id="recordsTable">
                <thead>
                    <tr>
                    <th data-order="asc">Number</th>
<th data-order="asc">ID Number</th>
<th data-order="asc">First Name</th>
<th data-order="asc">Last Name</th>
<th data-order="asc">Temperature</th>
<th data-order="asc">Blood Pressure</th>
<th data-order="asc">Heart Rate</th>
<th data-order="asc">Blood Sugar</th>
<th>Critical Status</th>

                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($resultFaculty)): ?>
                        <?php 
                            $criticalStatuses = getCriticalStatus(
                                $row['Temperature'], 
                                $row['BloodPressure'], 
                                $row['HeartRate'], 
                                $row['BloodSugar']
                            ); 
                        ?>
                        <tr class="<?php echo !empty($criticalStatuses) ? 'critical' : ''; ?>">
                            <td><?php echo htmlspecialchars($row['Num']); ?></td>
                            <td><?php echo htmlspecialchars($row['IDNumber']); ?></td>
                            <td><?php echo htmlspecialchars($row['FirstName']); ?></td>
                            <td><?php echo htmlspecialchars($row['LastName']); ?></td>
                            <td><?php echo htmlspecialchars($row['Temperature']); ?></td>
                            <td><?php echo htmlspecialchars($row['BloodPressure']); ?></td>
                            <td><?php echo htmlspecialchars($row['HeartRate']); ?></td>
                            <td><?php echo htmlspecialchars($row['BloodSugar']); ?></td>
                            <td>
                                <?php if (!empty($criticalStatuses)): ?>
                                    <span class="critical-status">
                                        <strong>Critical Status: </strong>
                                        <?php echo implode(', ', $criticalStatuses); ?> detected!
                                    </span>
                                <?php else: ?>
                                    <span>No Critical Status</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="button-container">
                                    <form method="post" action="">
                                        <input type="hidden" name="faculty_id" value="<?php echo htmlspecialchars($row['Num']); ?>">
                                        <button type="submit" class="alert-btn">Send Alert</button>
                                    </form>
                                 
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

            <script>
                function deleteRecord(id) {
                    if (confirm("Are you sure you want to delete this record?")) {
                        window.location.href = 'delete_faculty.php?id=' + id; // Redirect to delete script
                    }
                }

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
                                    break;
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
        </div>
    </div>
</body>
</html>