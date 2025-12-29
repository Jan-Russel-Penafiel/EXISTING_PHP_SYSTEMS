<?php
// form_faculty.php

// Start the session (if you're using sessions) or retrieve parameters directly from the URL
$IDNumber = isset($_GET['IDNumber']) ? $_GET['IDNumber'] : '';
$GmailAccount = isset($_GET['GmailAccount']) ? $_GET['GmailAccount'] : '';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personnels Registration Form</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Fira Code', monospace;
            font-size: 18px;
            background-color: lightblue;
            color: black;
        }
        body {
            background-image: url(image8.jpeg);
            background-repeat: no-repeat;
            background-size: 100% 100%;
            background-attachment: fixed;
        }
        h2 {
            text-align: center;
            color: #007bff;
            margin-bottom: 20px;
        }
        .form-container {
            max-width: 600px;
            margin: 40px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            background-color: lightblue;
            aspect-ratio: 16/9;
        }
        .label-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }
        input[type="text"],
        input[type="email"],
        input[type="number"],
        select {
            width: 95%;
            font-family: 'Fira Code', monospace;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        input[type="text"]:focus,
        input[type="email"]:focus,
        select:focus {
            border-color: #007bff;
            outline: none;
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        button:hover {
            background-color: #0056b3;
        }
        #imagePreview {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #007bff;
            display: block;
            margin: 0 auto 20px;
        }
        .label-group select {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #ced4da;
            transition: border-color 0.3s ease;
            font-size: 16px;
        }
        .label-group select:focus {
            border-color: #007bff;
            outline: none;
        }
        .success-message {
            color: green;
            font-size: 16px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>PERSONNELS REGISTRATION</h2>

        <!-- Success message to be shown on successful form submission -->
        <div class="success-message" id="successMessage" style="display: none;">
            Form submitted successfully!
        </div>


        <form id="studentForm" action="submit_faculty.php" method="post" enctype="multipart/form-data">
            <div class="label-group">
                <label for="ProfilePicture">Profile Picture:</label>
                <input type="file" id="ProfilePicture" name="ProfilePicture" accept="image/*" required>
                <img id="imagePreview" alt="Image Preview" style="display:none; width:200px; height:200px; border-radius:50%; object-fit:cover; border:4px solid #007bff; margin: 10px auto;">
            </div>
            <div class="label-group">
            <div class="label-group">
    <p>ID Number:</p>
    <input type="number" id="IDNumber" name="IDNumber" required placeholder="Enter your ID number" 
           min="10000" max="99999" maxlength="5" oninput="validateIDNumber()" readonly>
</div>


            <div class="label-group">
                <label for="FirstName">First Name:</label>
                <input type="text" id="FirstName" name="FirstName" required placeholder="Enter your first name">
            </div>
            <div class="label-group">
                <label for="LastName">Last Name:</label>
                <input type="text" id="LastName" name="LastName" required placeholder="Enter your last name">
            </div>
            <div class="label-group">
           <!-- Gmail Account -->
<div class="label-group">
    <p>Gmail Account:</p>
    <input type="email" id="GmailAccount" name="GmailAccount" required placeholder="Enter your SKSU account" 
           oninput="validateEmail()" readonly>
    <small id="emailError" style="color: red; display: none;">Please enter a valid SKSU email (e.g., example@sksu.edu.ph).</small>
</div>

            <div class="label-group">
                <label for="Department">Department:</label>
                <select id="Department" name="Department" required>
                    <option value="">--Select Department--</option>
                    <option value="NONE">None</option>
                    <option value="CSS">CSS</option>
                    <option value="ESO">ESO</option>
                    <option value="NABA">NABA</option>
                </select>
            </div>

            <div class="label-group">
                <label for="Position">Position:</label>
                <select id="Position" name="Position" required>
                    <option value="">--Select Position--</option>
                    <option value="Faculty">Faculty</option>
                    <option value="Staff">Staff</option>
                    <option value="Administrator">Administrator</option>
                    <option value="Dean">Dean</option>
                    <option value="Chancellor">Chancellor</option>
                    <option value="Program Chair">Program Chair</option>
                    <option value="Registrar">Registrar</option>
                    <option value="Librarian">Librarian</option>
                    <option value="Researcher">Researcher</option>
                </select>
            </div>
            <button type="submit">Submit</button>
        </form>
    </div>

    <script>


  // Display success message if the 'success' parameter is in the URL
  window.onload = function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('success') === 'true') {
                document.getElementById('successMessage').style.display = 'block';
            }
        };
         // Function to get URL parameters
         function getUrlParameter(param) {
            const urlParams = new URLSearchParams(window.location.search);
            return urlParams.get(param);
        }

        // Automatically fill IDNumber and GmailAccount from URL parameters
        window.onload = function() {
            const IDNumber = getUrlParameter('IDNumber');
            const GmailAccount = getUrlParameter('GmailAccount');

            if (IDNumber) {
                document.getElementById('IDNumber').value = IDNumber;
            }

            if (GmailAccount) {
                document.getElementById('GmailAccount').value = GmailAccount;
            }
        };
        document.getElementById('ProfilePicture').addEventListener('change', function(event) {
            const imagePreview = document.getElementById('imagePreview');
            const file = event.target.files[0];
            const reader = new FileReader();

            reader.onload = function() {
                imagePreview.src = reader.result; // Set the src of the image
                imagePreview.style.display = 'block'; // Show the image
            }

            if (file) {
                reader.readAsDataURL(file); // Read the file as a data URL
            }
        });

        // Show success message if the 'success' parameter is present in the URL
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('success')) {
            document.getElementById('successMessage').style.display = 'block';
        }

        function validateIDNumber() {
    var idInput = document.getElementById('IDNumber');
    
    // Ensure that only 5 digits are allowed
    if (idInput.value.length > 5) {
        idInput.value = idInput.value.slice(0, 5);
    }
}
 // Function to get URL parameters
 function getUrlParameter(param) {
            const urlParams = new URLSearchParams(window.location.search);
            return urlParams.get(param);
        }

        // Automatically fill IDNumber and GmailAccount from URL parameters
        window.onload = function() {
            const IDNumber = getUrlParameter('IDNumber');
            const GmailAccount = getUrlParameter('GmailAccount');

            if (IDNumber) {
                document.getElementById('IDNumber').value = IDNumber;
            }

            if (GmailAccount) {
                document.getElementById('GmailAccount').value = GmailAccount;
            }
        };
function validateEmail() {
    var emailInput = document.getElementById('GmailAccount');
    var emailError = document.getElementById('emailError');
    var validDomain = "@sksu.edu.ph";

    // Check if the email ends with @sksu.edu.ph
    if (emailInput.value.endsWith(validDomain)) {
        emailError.style.display = "none"; // Hide error message
        emailInput.setCustomValidity("");  // Clear custom validity
    } else {
        emailError.style.display = "block"; // Show error message
        emailInput.setCustomValidity("Invalid email domain"); // Set custom validity
    }
}
    </script>
</body>
</html>
