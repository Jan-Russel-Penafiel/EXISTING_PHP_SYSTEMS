<?php
session_start(); // Start the session

// Check if the user is logged in, redirect if not
if (!isset($_SESSION['GmailAccount'])) {
    header("Location: login_faculty.php"); // Redirect to login page if not logged in
    exit();
}

// Database connection
$conn = mysqli_connect("localhost", "root", "0922", "ehrdb"); // Modify database credentials as needed

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Retrieve the logged-in Gmail account
$GmailAccount = $_SESSION['GmailAccount'];

// Query to retrieve user information from the faculty table using GmailAccount
$queryPersonalInfo = "SELECT ProfilePicture, IDNumber, FirstName, LastName, GmailAccount, Department, Position, Temperature, BloodPressure, HeartRate, Bloodsugar FROM faculty WHERE GmailAccount = '$GmailAccount'";
$resultPersonalInfo = mysqli_query($conn, $queryPersonalInfo);

if ($resultPersonalInfo && mysqli_num_rows($resultPersonalInfo) > 0) {
    // Fetch the user's personal information
    $userInfo = mysqli_fetch_assoc($resultPersonalInfo);
    
    // Extract values
    $ProfilePicture = !empty($userInfo['ProfilePicture']) ? $userInfo['ProfilePicture'] : 'default.jpg'; // Default picture if none
    $IDNumber = $userInfo['IDNumber'];
    $FirstName = $userInfo['FirstName'];
    $LastName = $userInfo['LastName'];
    $Department = $userInfo['Department'];
    $Position = $userInfo['Position'];
    $Temperature = $userInfo['Temperature'];
    $BloodPressure = $userInfo['BloodPressure'];
    $HeartRate = $userInfo['HeartRate'];
    $Bloodsugar = $userInfo['Bloodsugar'];
} else {
    // Handle case where no user information is found
    $ProfilePicture = 'default.jpg'; // Default picture if none
    $IDNumber = "N/A"; 
    $FirstName = "Unknown User";
    $LastName = "";
    $Department = "N/A";
    $Position = "N/A";
    $Temperature = "N/A";
    $BloodPressure = "N/A";
    $HeartRate = "N/A";
    $Bloodsugar = "N/A";
}

// Close the database connection
mysqli_close($conn);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Dashboard</title>
    <style>
      body { 
        font-family: 'Fira Code', monospace;
            font-size: 15px; /* Adjust to suit the design */
            background-color: lightblue; /* Soft background color */
            display: flex; 
            justify-content: center; 
            align-items: center; 
            flex-direction: column; 
            margin: 0; 
            padding: 20px;
            
        }
        body {
            background-image: url(image.jpeg);
            background-repeat: no-repeat;
            background-size: 100% 100%;
            background-attachment: fixed;  
        }
        .dashboard-container { 
            background-color: lightblue; 
            padding: 30px; 
            border-radius: 10px; 
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1); 
            max-width: 500px; 
            width: 85%; 
            transition: box-shadow 0.3s ease; 
        }
        .dashboard-container:hover {
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
        }
        h1 {
            text-align: center;
            color: #007bff; 
            font-size: 26px; 
            margin-bottom: 10px;
        }
        h2 {
            color: #343a40; 
            font-size: 20px;
        }
        .info-item {
            margin: 10px 0;
            font-size: 16px;
            line-height: 1.5;
        }
        .info-item strong {
            color: #007bff;
        }
        .list-header {
            font-size: 18px;
            margin-top: 20px;
            color: #343a40;
            border-bottom: 2px solid #007bff;
            padding-bottom: 5px;
        }
        .record-list {
            list-style: none;
            padding: 0;
            margin: 10px 0;
        }
        .record-list li {
            padding: 12px;
            background: lightblue;
            margin: 5px 0;
            border-radius: 5px;
            transition: background 0.3s ease;
        }
        .record-list li:hover {
            background: #d1d8db;
        }
        .logout-button {
            display: block;
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: linear-gradient(90deg, #dc3545, #c82333); 
            color: white; 
            border: none; 
            border-radius: 25px; 
            cursor: pointer; 
            font-size: 16px; 
            transition: background 0.3s ease; 
            font-family: 'Fira Code', monospace;
        }
        .logout-button:hover { 
            background: linear-gradient(90deg, #c82333, #bd2130); 
        }

        .link-button {
            display: block;
            width: 75%;
            padding: 12px;
            margin-top: 20px;
            text-align: center;
            background: linear-gradient(90deg, #28a745, #218838); 
            color: white; 
            border: none; 
            border-radius: 25px; 
            cursor: pointer; 
            font-size: 16px; 
            text-decoration: none; 
            transition: background 0.3s ease; 
        }

        .link-button:hover { 
            background: linear-gradient(90deg, #218838, #1e7e34); 
        }

        .health-message {
            background-color: #d1ecf1;
            color: #0c5460;
            
            border-radius: 10px;
            margin-top: 20px;
            text-align: center;
            font-size: 16px;
        }
        .modal {
            display: none; 
            position: fixed; 
            z-index: 1; 
            left: 0;
            top: 0;
            width: 100%; 
            height: 100%; 
            overflow: auto; 
            background-color: rgb(0,0,0); 
            background-color: rgba(0,0,0,0.4); 
            padding-top: 60px;
        }
        .modal-content {
            background-color: #fefefe;
            margin: 5% auto; 
            padding: 20px;
            border: 1px solid #888;
            width: 80%; 
            border-radius: 5px;
        }
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }
        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }

        #featureButton {
    background-color: #4CAF50; /* Green background */
    color: white; /* White text */
    padding: 12px 20px; /* Padding around the text */
    font-size: 16px; /* Font size */
    border: none; /* No border */
    border-radius: 5px; /* Rounded corners */
    cursor: pointer; /* Pointer cursor on hover */
    transition: background-color 0.3s, transform 0.2s; /* Transition effects */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Subtle shadow effect */
    
}

#featureButton:hover {
    background-color: #45a049; /* Darker green on hover */
    transform: translateY(-2px); /* Slight lift effect */
}

#featureButton:active {
    transform: translateY(0); /* Reset lift effect on click */
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2); /* Reduce shadow on click */
}



        @media (max-width: 600px) {
            .dashboard-container { 
                padding: 20px; 
            }
            h1 {
                font-size: 22px; 
            }
            h2 {
                font-size: 18px; 
            }
            .info-item, .logout-button {
                font-size: 14px; 
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
    <button id="featureButton">Other Features</button>
        <div id="myModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>Select a Feature</h2>
        <ul>
        <a href="contacts2.php" class="link-button">View Contacts</a> 
        <a href="online_appointment1.php" class="link-button">Online Appointment</a>
<a href="chatbot1.php" class="link-button">Online Consultation</a> 
<a href="health_resources1.php" class="link-button">View Health Resources</a> 
<a href="guide.php" class="link-button">Guidelines for Hypertension and Diabetes</a>

        </ul>
    </div>
</div>
    
<h1>WELCOME TO YOUR DASHBOARD </h1>
        <hr>
        
       
        
        <div class="profile-container">
      
        <div style="text-align:center; margin-top: 10px;">
            <?php if ($ProfilePicture): ?>
                <img src="<?php echo htmlspecialchars($ProfilePicture); ?>" alt="Profile Picture" style="   width: 200px;
            height: 200px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #007bff;
            display: block;
            margin: 0 auto 20px;">
            <?php else: ?>
                <img src="default_profile_picture.png" alt="Default Profile Picture" >
               
            <?php endif; ?>
        </div>
        <h1>Hi, <?php echo htmlspecialchars($FirstName) . ' ' . htmlspecialchars($LastName); ?>!</h1>
        <h2 class="list-header">Your Records</h2>
        <div class="profile-details">
            <p><strong>ID Number:</strong> <?php echo htmlspecialchars($IDNumber); ?></p>
            <p><strong>First Name:</strong> <?php echo htmlspecialchars($FirstName); ?></p>
            <p><strong>Last Name:</strong> <?php echo htmlspecialchars($LastName); ?></p>
            <p><strong>Gmail Account:</strong> <?php echo htmlspecialchars($GmailAccount); ?></p>
            <p><strong>Department:</strong> <?php echo htmlspecialchars($Department); ?></p>
            <p><strong>Position:</strong> <?php echo htmlspecialchars($Position); ?></p>
            <p><strong>Temperature:</strong> <?php echo htmlspecialchars($Temperature); ?></p>
            <p><strong>Blood Pressure:</strong> <?php echo htmlspecialchars($BloodPressure); ?></p>
            <p><strong>Heart Rate:</strong> <?php echo htmlspecialchars($HeartRate); ?></p>
            <p><strong>Blood Sugar:</strong> <?php echo htmlspecialchars($Bloodsugar); ?></p>
        </div>

        <div class="health-message">
        <p>Your health is our priority! If you have any questions, feel free to reach out.</p>
    </div>

        <form action="logout_faculty.php" method="post">
            <button type="submit" class="logout-button">Logout</button>
        </form>
    </div>
    
</body>
</html>
    <script>
    // Get the modal
    var modal = document.getElementById("myModal");

    // Get the button that opens the modal
    var btn = document.getElementById("featureButton");

    // Get the <span> element that closes the modal
    var span = document.getElementsByClassName("close")[0];

    // When the user clicks the button, open the modal
    btn.onclick = function() {
        modal.style.display = "block";
    }

    // When the user clicks on <span> (x), close the modal
    span.onclick = function() {
        modal.style.display = "none";
    }

    // When the user clicks anywhere outside of the modal, close it
    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }
</script>
       
</body>
</html>
