<?php
include("database_connection.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Clinic DBMS - Contacts</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> 
    <style>

header {
            background-color: green;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 20px 0;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            height: 100px;
            border-radius: 10px;
        }

        body { 
           
            margin: 0; 
            padding: 20px; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            flex-direction: column; 
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; /* Clean font */
            font-size: 17.1px;
            background-image: url(image.jpeg);
            background-repeat: no-repeat;
            background-size: cover;
            background-attachment: fixed;
            color: black;
        }
        .container {
            background-color: lightblue; 
            padding: 30px; 
            border-radius: 10px; 
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1); 
            max-width: 700px; 
            width: 80%; 
        }
        h1 {
            text-align: center;
            color: white; 
            font-size: 36px; 
            margin-bottom: 20px; 
        }
        .resource-item {
            border: 1px solid #007bff; 
            border-radius: 5px; 
            padding: 15px; 
            margin-bottom: 15px; 
            transition: background 0.3s ease; 
        }
        .resource-item:hover {
            background-color: #f1f1f1; 
        }
        .resource-title {
            font-size: 20px; 
            color: #343a40; 
        }
        .resource-description {
            font-size: 16px; 
            color: #666; 
        }
        .resource-link {
            display: inline-block; 
            margin-top: 10px; 
            padding: 8px 12px; 
            background: linear-gradient(90deg, #28a745, #218838); 
            color: white; 
            border-radius: 5px; 
            text-decoration: none; 
            transition: background 0.3s ease; 
        }
        .resource-link:hover {
            background: linear-gradient(90deg, #218838, #1e7e34); 
        }

        .btn {
    display: inline-block;
    background-color: #007bff; /* Button color */
    color: white; /* Text color */
    padding: 10px 20px; /* Padding around the text */
    border-radius: 5px; /* Rounded corners */
    text-decoration: none; /* Remove underline */
    transition: background-color 0.3s; /* Transition for hover effect */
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
            width: 13.5%;
        }

        #backButton:hover {
            background-color: #0056b3; /* Darker blue on hover */
            transform: translateY(-2px); /* Slight lift effect */
        }

        #backButton:active {
            transform: translateY(0); /* Reset lift effect on click */
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2); /* Reduce shadow on click */
        }

    </style>
</head>
<body>



<div class="aspect-ratio"></div>
<div class="container">
<a id="backButton" href="home.php">Back</a>

    <div class="main-content">
        
        <header>
        <h1>EMERGENCY CONTACTS</h1>
        </header>
        <table>
            <thead>
                <tr>
                    <th>Organization</th>
                    <th>Phone Number</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>🏥 School Nurse</td>
                    <td>09773028345 <br>
                 
                    </td>
                </tr>
                <hr>
                <tr>
                    <td>🩹 Red Cross SK</td>
                    <td>09453141978</td>
                </tr>
                <tr>
                    <td>🏥 SKPH</td>
                    <td>09050432504</td>
                </tr>
                <tr>
                    <td>🚒 BFP Station</td>
                    <td>09215066641</td>
                </tr>
                <tr>
                    <td>🚓 Police Station</td>
                    <td>09531024582</td>
                </tr>
                <tr>
                    <td>👨‍⚕️ Health Director</td>
                    <td>09177939655</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>