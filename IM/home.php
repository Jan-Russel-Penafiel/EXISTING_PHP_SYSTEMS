<?php
session_start(); // Start the session



// Check if the user is logged in
if (!isset($_SESSION['GmailAccount'])) {
    header('Location: login.html'); // Redirect to login page if not logged in
    exit();
}


// Database connection
$conn = mysqli_connect("localhost", "root", "0922", "ehrdb");

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get the user's email from the session
$GmailAccount = $_SESSION['GmailAccount'];

// Query to retrieve user information from the personal_info table
$queryPersonalInfo = "SELECT Num, FirstName, LastName, IDNumber, BirthDate, Age, Gender, Course, Yr, Section, ProfilePicture FROM personal_info WHERE GmailAccount = '$GmailAccount'";
$resultPersonalInfo = mysqli_query($conn, $queryPersonalInfo);

if ($resultPersonalInfo && mysqli_num_rows($resultPersonalInfo) > 0) {
    // Fetch the user's personal information
    $userInfo = mysqli_fetch_assoc($resultPersonalInfo);
    $Num = $userInfo['Num']; // Use Num instead of IDNumber
    $FirstName = $userInfo['FirstName'];
    $LastName = $userInfo['LastName'];
    $IDNumber = $userInfo['IDNumber']; // Use Num instead of IDNumber
    $BirthDate = date("F j, Y", strtotime($userInfo['BirthDate'])); // Format BirthDate
    $Age = $userInfo['Age'];
    $Gender = $userInfo['Gender'];
    $Course = $userInfo['Course']; // Fetching Course directly
    $Yr = $userInfo['Yr'];
    $Section = $userInfo['Section'];
    $profilePicture = !empty($userInfo['ProfilePicture']) ? $userInfo['ProfilePicture'] : null; // Check if ProfilePicture exists
} else {
    // Handle case where no user information is found
    $Num = "N/A"; // Change from IDNumber to Num
    $FirstName = "Unknown User";
    $LastName = "";
    $IDNumber = "N/A"; // Change from IDNumber to Num
    $BirthDate = "N/A";
    $Age = "N/A";
    $Gender = "N/A";
    $Course = "N/A"; // Set default value for Course
    $Yr = "N/A";
    $Section = "N/A";
    $profilePicture = null; // Set profilePicture to null if user info not found
}

// Query to retrieve intervention records using Num
$queryIntv = "SELECT what_you_do, what_is_your_existing_desease, have_you_a_family_history_desease, have_you_a_allergy FROM intv WHERE Num = '$Num'";
$resultIntv = mysqli_query($conn, $queryIntv);

// Variables to check for high fever and high blood pressure
$highFever = false;
$highBloodPressure = false;

// Query to retrieve illness medication records using Num
$queryIllmed = "SELECT IllName, MedName, Temperature, BloodPressure , Appointment_Date  FROM illmed WHERE Num = '$Num'";
$resultIllmed = mysqli_query($conn, $queryIllmed);


$renumberQuery = "SET @new_num = 0;
                  UPDATE personal_info SET Num = (@new_num := @new_num + 1) ORDER BY Num ASC";
mysqli_multi_query($conn, $renumberQuery);

// Ensure the queries have executed before fetching the data
mysqli_next_result($conn);


?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Fira Code', monospace;
            font-size: 18px; /* Adjust to suit the design */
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
        <a href="contacts1.php" class="link-button">View Contacts</a> 
        <a href="online_appointment.php" class="link-button">Online Appointment</a> 
<a href="chatbot.php" class="link-button">Online Consultation</a> 
<a href="health_resources.php" class="link-button">View Health Resources</a> 
<a href="symptom_checker.php" class="link-button">Symptom Checker</a>
<a href="video.php" class="link-button">Telemed Consultation</a>
<a href="about.php" class="link-button">About</a>

        </ul>
    </div>
</div>
    </form>
        <h1>WELCOME TO YOUR DASHBOARD </h1>
        <hr>
        <div style="text-align:center; margin-top: 10px;">
            <?php if ($profilePicture): ?>
                <img src="<?php echo htmlspecialchars($profilePicture); ?>" alt="Profile Picture" style="   width: 200px;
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

        <h1>Hello, <?php echo htmlspecialchars($FirstName) . ' ' . htmlspecialchars($LastName); ?>!</h1>
        <h2 class="list-header">Your Current Records</h2>
        
      
        <div class="info-item"><strong>Your Student ID Number:</strong> <?php echo htmlspecialchars($IDNumber); ?></div>
        <div class="info-item"><strong>Birth Date:</strong> <?php echo htmlspecialchars($BirthDate); ?></div>
        <div class="info-item"><strong>Age:</strong> <?php echo htmlspecialchars($Age); ?></div>
        <div class="info-item"><strong>Gender:</strong> <?php echo htmlspecialchars($Gender); ?></div>
        <div class="info-item"><strong>Course:</strong> <?php echo htmlspecialchars($Course); ?></div>
        <div class="info-item"><strong>Year:</strong> <?php echo htmlspecialchars($Yr); ?></div>
        <div class="info-item"><strong>Section:</strong> <?php echo htmlspecialchars($Section); ?></div>

        <!-- Display profile picture -->
    

        

        <!-- Display intervention records -->
        <h2 class="list-header"> Consultation Records</h2>
        <ul class="record-list">
            <?php if ($resultIntv && mysqli_num_rows($resultIntv) > 0): ?>
                <?php while ($rowIntv = mysqli_fetch_assoc($resultIntv)): ?>
                    <li>
                        <strong>What You Do:</strong> <?php echo htmlspecialchars($rowIntv['what_you_do']); ?><br>
                        <strong>Existing Disease:</strong> <?php echo htmlspecialchars($rowIntv['what_is_your_existing_desease']); ?><br>
                        <strong>Family History:</strong> <?php echo htmlspecialchars($rowIntv['have_you_a_family_history_desease']); ?><br>
                        <strong>Allergy:</strong> <?php echo htmlspecialchars($rowIntv['have_you_a_allergy']); ?>
                    </li>
                <?php endwhile; ?>
            <?php else: ?>
                <li>No Consultation records found.</li>
            <?php endif; ?>
        </ul>

        <!-- Display illness medication records -->
        <h2 class="list-header">Treatment Records</h2>
        <ul class="record-list">
            <?php if ($resultIllmed && mysqli_num_rows($resultIllmed) > 0): ?>
                <?php while ($rowIllmed = mysqli_fetch_assoc($resultIllmed)): ?>
                    <li>
                        <strong>Illness Name:</strong> <?php echo htmlspecialchars($rowIllmed['IllName']); ?><br>
                        <strong>Medication Name:</strong> <?php echo htmlspecialchars($rowIllmed['MedName']); ?><br>
                        <strong>Temperature:</strong> <?php echo htmlspecialchars($rowIllmed['Temperature']); ?><br>
                        <strong>Blood Pressure:</strong> <?php echo htmlspecialchars($rowIllmed['BloodPressure']); ?><br>
                        <strong>Appointment Date:</strong><?= date("h:i A, F j, Y", strtotime($rowIllmed['Appointment_Date'])) ?></strong><br> <!-- Format appointment date here -->
                    </li>
                <?php endwhile; ?>
            <?php else: ?>
                <li>No Treatment records found.</li>
            <?php endif; ?>
        </ul>
        <div class="health-message">
        <p>Your health is our priority! If you have any questions, feel free to reach out.</p>
    </div>

      
        <form action="logout.php" method="post">
            <button type="submit" class="logout-button">Logout</button>
        </form>
     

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
       
    </div>
    
</body>
</html>


<?php
// Close database connection
mysqli_close($conn);
?>
