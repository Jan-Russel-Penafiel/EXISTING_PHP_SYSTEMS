<?php
require 'vendor/autoload.php';

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

// Database configuration
$host = "localhost";
$dbname = "e_event";
$username = "root";
$password = "0922";

// Create a connection to the database
$conn = new mysqli($host, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$success = $error = ""; 
$idnumber = $fullname = $course = $yr = $section = $department = $gmail = $password = $screening = $profilePicture = ""; 
$qrCode = ''; 
$screeningDetails = [];

// Fetch screening details from the database
$screeningQuery = "SELECT * FROM screening WHERE screening = 'Mass Dance' LIMIT 1";
$result = $conn->query($screeningQuery);

if ($result->num_rows > 0) {
    $screeningDetails = $result->fetch_assoc();
} else {
    $error = "Screening details not found.";
    $screeningDetails = [
        'screening' => '',
        'date' => '',
        'time' => '',
        'venue' => ''
    ];
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $screening = $_POST['screening'] ?? '';
    $idnumber = $_POST['idnumber'] ?? '';
    $fullname = htmlspecialchars($_POST['fullname'] ?? '');
    $course = htmlspecialchars($_POST['course'] ?? '');
    $yr = $_POST['yr'] ?? '';
    $section = htmlspecialchars($_POST['section'] ?? '');
    $department = htmlspecialchars($_POST['department'] ?? '');
    $gmail = filter_var($_POST['gmail'] ?? '', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';

    // Handle file upload for profile picture
    $profilePicture = '';
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
        $fileTmpPath = $_FILES['profile_picture']['tmp_name'];
        $fileName = $_FILES['profile_picture']['name'];
        $fileType = $_FILES['profile_picture']['type'];
        
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        $uploadDir = 'uploads/';

        if (in_array($fileType, $allowedTypes)) {
            $fileName = uniqid() . '-' . $fileName;
            $destFilePath = $uploadDir . $fileName;

            if (move_uploaded_file($fileTmpPath, $destFilePath)) {
                $profilePicture = $destFilePath; 
            } else {
                $error = "Error uploading profile picture.";
            }
        } else {
            $error = "Invalid file type. Only JPG, PNG, and GIF files are allowed.";
        }
    }

    $stmt = $conn->prepare("INSERT INTO student_acc (idnumber, fullname, course, yr, section, department, gmail, password, screening, profile_picture) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ississssss", $idnumber, $fullname, $course, $yr, $section, $department, $gmail, $password, $screening, $profilePicture);

   // Inside the form submission logic after the database insert
if ($stmt->execute()) {
    // Update the success message and QR code data
    if (!empty($screeningDetails['screening']) && !empty($screeningDetails['date']) && !empty($screeningDetails['time']) && !empty($screeningDetails['venue'])) {
        $success = "Registration successful! See you at the {$screeningDetails['screening']} screening on {$screeningDetails['date']} at {$screeningDetails['time']} in {$screeningDetails['venue']}. Please take a screenshot of your QR code for your attendance.";
    } else {
        $success = "Registration successful! However, screening details are currently unavailable.";
    }

    // Modify the QR code data to include only the idnumber
    $qrData = $idnumber;  // Only include the idnumber in the QR code

    // Generate the QR code with the new data
    $qrCode = generateQRCode($qrData);

    // Reset form fields
    $idnumber = $fullname = $course = $yr = $section = $department = $gmail = $password = $screening = $profilePicture = "";
} else {
    $error = "Error: " . $stmt->error;
}


    $stmt->close();
}

$conn->close();

function generateQRCode($data) {
    $dir = 'qr_code';
    if (!file_exists($dir)) {
        mkdir($dir, 0777, true);
    }

    $qrCode = new QrCode($data);
    $writer = new PngWriter();
    
    $imagePath = $dir . '/' . uniqid('qr_') . '.png';
    $result = $writer->write($qrCode);
    $result->saveToFile($imagePath);

    return $imagePath;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Sign-Up</title>
    <!-- Updated Bootstrap 5.3 and additional resources -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    
    <style>
        :root {
            /* Academic Color Palette */
            --primary-color: #003366;    /* Deep Navy Blue */
            --secondary-color: #990000;  /* University Red */
            --accent-color: #FFD700;     /* Academic Gold */
            --success-color: #006B3C;    /* Scholar Green */
            --text-color: #2C3E50;       /* Rich Black */
            --light-bg: #F8F9FA;
            --border-color: #E2E8F0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f0f2f5 0%, #e3e6f0 100%);
            position: relative;
            overflow-x: hidden;
            background: url('https://images.unsplash.com/photo-1541339907198-e08756dedf3f?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat fixed;

        }

        /* Academic Background Pattern */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                linear-gradient(45deg, transparent 48%, var(--border-color) 49%, transparent 51%),
                linear-gradient(-45deg, transparent 48%, var(--border-color) 49%, transparent 51%);
            background-size: 30px 30px;
            opacity: 0.1;
            z-index: -1;
        }

        .form-container {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 24px;
            box-shadow: 
                0 10px 30px rgba(0, 51, 102, 0.1),
                0 1px 8px rgba(0, 51, 102, 0.2);
            padding: 40px;
            position: relative;
            border: 1px solid var(--border-color);
        }

        /* Academic Shield Design */
        .school-badge {
            position: absolute;
            top: -30px;
            right: -30px;
            width: 120px;
            height: 120px;
            background: var(--primary-color);
            opacity: 0.1;
            clip-path: polygon(50% 0%, 100% 25%, 100% 75%, 50% 100%, 0% 75%, 0% 25%);
        }

        /* Section Headers with Academic Style */
        .section-header {
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 15px 25px;
            border-radius: 12px;
            margin: 30px 0 20px;
            position: relative;
            overflow: hidden;
        }

        .section-header::after {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 30%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1));
        }

        /* Academic Form Elements */
        .form-control, .form-select {
            border: 2px solid var(--border-color);
            border-radius: 12px;
            padding: 12px 16px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(5px);
        }

        /* Progress Steps with Academic Style */
        .form-step-indicator {
            display: flex;
            justify-content: center;
            margin: 0 auto 30px;
            max-width: 300px;
            position: relative;
        }

        .form-step-indicator::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 40px;
            right: 40px;
            height: 2px;
            background: var(--border-color);
            z-index: 0;
        }

        .step {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: var(--light-bg);
            border: 3px solid var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: var(--primary-color);
            position: relative;
            z-index: 1;
            transition: all 0.3s ease;
        }

        .step.active {
            background: var(--primary-color);
            color: white;
            box-shadow: 0 0 0 5px rgba(0, 51, 102, 0.2);
        }

        /* Academic Button Style */
        .btn-primary {
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            border: none;
            padding: 14px 28px;
            font-weight: 600;
            letter-spacing: 1px;
            position: relative;
            overflow: hidden;
        }

        .btn-primary::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                rgba(255, 255, 255, 0.2),
                transparent
            );
            transform: rotate(45deg);
            transition: 0.5s;
        }

        .btn-primary:hover::after {
            transform: rotate(45deg) translate(50%, 50%);
        }

        /* File Upload Academic Style */
        .custom-file-upload {
            border: 2px dashed var(--primary-color);
            background: rgba(0, 51, 102, 0.03);
            border-radius: 16px;
            padding: 30px;
            position: relative;
            overflow: hidden;
        }

        .custom-file-upload::before {
            content: '📚';
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 24px;
            opacity: 0.2;
        }

        /* QR Code Container Academic Style */
        .qr-container {
            background: linear-gradient(45deg, var(--light-bg), #fff);
            border: 2px solid var(--border-color);
            border-radius: 16px;
            padding: 30px;
            position: relative;
        }

        .qr-container::after {
            content: '🎓';
            position: absolute;
            bottom: 10px;
            right: 10px;
            font-size: 24px;
            opacity: 0.2;
        }

        /* Alert Academic Style */
        .alert-success {
            background: linear-gradient(45deg, var(--success-color), #008f4c);
            border-left: 5px solid var(--accent-color);
        }

        /* Input Group Academic Style */
        .input-group-text {
            background: rgba(0, 51, 102, 0.05);
            border: 2px solid var(--border-color);
            color: var(--primary-color);
        }

        /* Responsive Typography */
        @media (max-width: 768px) {
            .section-header h4 {
                font-size: 1rem;
            }
            .form-container {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="form-container">
                <div class="school-badge"></div>
                
                <!-- Add this before the form -->
                <div class="form-step-indicator">
                    <div class="step active">1</div>
                    <div class="step">2</div>
                    <div class="step">3</div>
                </div>

                <h2 class="text-center mb-4">
                    <i class="bi bi-person-plus-fill text-primary"></i>
                    Student Sign-Up
                </h2>

                <?php if (isset($success) && $success) { ?>
                    <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i> <?php echo $success; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <div class="qr-container">
                        <h5 class="text-muted mb-3">Your QR Code</h5>
                        <img src="<?php echo $qrCode; ?>" alt="QR Code" class="img-fluid">
                        <p class="text-muted mt-2">Please save this QR code for attendance</p>
                    </div>
                <?php } ?>

                <?php if (isset($error) && $error) { ?>
                    <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php } ?>

                <?php if (!isset($success) || !$success) { ?>
                    <form action="" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                        <!-- Profile Picture Upload -->
                        <div class="mb-4">
                            <label class="custom-file-upload w-100" for="profile_picture">
                                <i class="bi bi-cloud-upload"></i>
                                <p class="mb-0">Drop your profile picture here or click to upload</p>
                                <input type="file" id="profile_picture" name="profile_picture" class="d-none" accept="image/*" required>
                            </label>
                        </div>

                        <div class="section-header">
                            <h4><i class="bi bi-mortarboard-fill"></i> Event Information</h4>
                        </div>

                        <div class="mb-3 animate__animated animate__fadeInUp">
                            <label for="screening" class="form-label">Screening Event</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
                                <select class="form-select" name="screening" id="screening" required>
                                    <option value="">Choose event...</option>
                                    <option value="Mass Dance" <?php echo ($screening == 'Mass Dance') ? 'selected' : ''; ?>>Mass Dance</option>
                                    <option value="Mr. Intramurals" <?php echo ($screening == 'Mr. Intramurals') ? 'selected' : ''; ?>>Mr. Intramurals</option>
                                    <option value="Ms. Intramurals" <?php echo ($screening == 'Ms. Intramurals') ? 'selected' : ''; ?>>Ms. Intramurals</option>
                                    <option value="Vocalist" <?php echo ($screening == 'Vocalist') ? 'selected' : ''; ?>>Vocalist</option>
                                    <option value="Singers" <?php echo ($screening == 'Singers') ? 'selected' : ''; ?>>Singers</option>
                                </select>
                            </div>
                        </div>

                        <div class="section-header">
                            <h4><i class="bi bi-person-fill"></i> Personal Information</h4>
                        </div>

                        <div class="mb-3 animate__animated animate__fadeInUp">
                            <label for="idnumber" class="form-label">ID Number</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                                <input type="number" class="form-control" id="idnumber" name="idnumber" 
                                       value="<?php echo htmlspecialchars($idnumber); ?>" required maxlength="5" min="1"
                                       placeholder="Enter your 5-digit ID">
                            </div>
                        </div>

                        <div class="mb-3 animate__animated animate__fadeInUp">
                            <label for="fullname" class="form-label">Full Name</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" class="form-control" id="fullname" name="fullname" 
                                       value="<?php echo htmlspecialchars($fullname); ?>" required
                                       placeholder="Enter your full name">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="course" class="form-label">Course</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-book"></i></span>
                                    <select class="form-select" id="course" name="course" required>
                                        <option value="">Select Course</option>
                                        <option value="Computer Science" <?php echo ($course == 'Computer Science') ? 'selected' : ''; ?>>Computer Science</option>
                                        <option value="Information Technology" <?php echo ($course == 'Information Technology') ? 'selected' : ''; ?>>Information Technology</option>
                                        <option value="Information System" <?php echo ($course == 'Information System') ? 'selected' : ''; ?>>Information System</option>
                                        <option value="Industrial Technology" <?php echo ($course == 'Industrial Technology') ? 'selected' : ''; ?>>Industrial Technology</option>
                                        <option value="Civil Engineering" <?php echo ($course == 'Civil Engineering') ? 'selected' : ''; ?>>Civil Engineering</option>
                                        <option value="Computer Engineering" <?php echo ($course == 'Computer Engineering') ? 'selected' : ''; ?>>Computer Engineering</option>
                                        <option value="Electrical Engineering" <?php echo ($course == 'Electrical Engineering') ? 'selected' : ''; ?>>Electrical Engineering</option>
                                        <option value="Automotive Technology" <?php echo ($course == 'Automotive Technology') ? 'selected' : ''; ?>>Automotive Technology</option>
                                        <option value="Technical Vocational Education" <?php echo ($course == 'Technical Vocational Education') ? 'selected' : ''; ?>>Technical Vocational Education</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label for="yr" class="form-label">Year</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-calendar3"></i></span>
                                    <select class="form-select" id="yr" name="yr" required>
                                        <option value="">Year</option>
                                        <option value="1" <?php echo ($yr == '1') ? 'selected' : ''; ?>>1</option>
                                        <option value="2" <?php echo ($yr == '2') ? 'selected' : ''; ?>>2</option>
                                        <option value="3" <?php echo ($yr == '3') ? 'selected' : ''; ?>>3</option>
                                        <option value="4" <?php echo ($yr == '4') ? 'selected' : ''; ?>>4</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label for="section" class="form-label">Section</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-grid"></i></span>
                                    <select class="form-select" id="section" name="section" required>
                                        <option value="">Section</option>
                                        <option value="A" <?php echo ($section == 'A') ? 'selected' : ''; ?>>A</option>
                                        <option value="B" <?php echo ($section == 'B') ? 'selected' : ''; ?>>B</option>
                                        <option value="C" <?php echo ($section == 'C') ? 'selected' : ''; ?>>C</option>
                                        <option value="D" <?php echo ($section == 'D') ? 'selected' : ''; ?>>D</option>
                                        <option value="E" <?php echo ($section == 'E') ? 'selected' : ''; ?>>E</option>
                                        <option value="F" <?php echo ($section == 'F') ? 'selected' : ''; ?>>F</option>
                                        <option value="G" <?php echo ($section == 'G') ? 'selected' : ''; ?>>G</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3 animate__animated animate__fadeInUp">
                            <label for="department" class="form-label">Department</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-building"></i></span>
                                <select class="form-select" id="department" name="department" required>
                                    <option value="">Select Department</option>
                                    <option value="CSS" <?php echo ($department == 'CSS') ? 'selected' : ''; ?>>CSS</option>
                                    <option value="ESO" <?php echo ($department == 'ESO') ? 'selected' : ''; ?>>ESO</option>
                                    <option value="NABA" <?php echo ($department == 'NABA') ? 'selected' : ''; ?>>NABA</option>
                                </select>
                            </div>
                        </div>

                        <div class="section-header">
                            <h4><i class="bi bi-envelope-fill"></i> Account Information</h4>
                        </div>

                        <div class="mb-3 animate__animated animate__fadeInUp">
                            <label for="gmail" class="form-label">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email" class="form-control" id="gmail" name="gmail" 
                                       value="<?php echo htmlspecialchars($gmail); ?>" required
                                       pattern="^[a-zA-Z0-9._%+-]+@sksu\.edu\.ph$"
                                       placeholder="username@sksu.edu.ph">
                            </div>
                            <div class="form-text">Use your SKSU email address</div>
                        </div>

                        <div class="mb-4 animate__animated animate__fadeInUp">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password" class="form-control" id="password" name="password" 
                                       value="<?php echo htmlspecialchars($password); ?>" required
                                       minlength="8" placeholder="Enter numbers only">
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <div class="form-text">Password must contain numbers only and be at least 8 digits long</div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-check-circle-fill me-2"></i>Complete Registration
                        </button>
                    </form>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<!-- Add Bootstrap JS and its dependencies -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

<script>
    // File upload preview
    document.getElementById('profile_picture').addEventListener('change', function(e) {
        const fileName = e.target.files[0].name;
        const label = document.querySelector('.custom-file-upload p');
        label.innerHTML = `Selected file: ${fileName}`;
    });

    // Form validation
    (function () {
        'use strict'
        const forms = document.querySelectorAll('.needs-validation')
        Array.from(forms).forEach(form => {
            form.addEventListener('submit', event => {
                if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                }
                form.classList.add('was-validated')
            }, false)
        })
    })()

    // Password toggle
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password');

    togglePassword.addEventListener('click', function (e) {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        this.querySelector('i').classList.toggle('bi-eye');
        this.querySelector('i').classList.toggle('bi-eye-slash');
    });
</script>

</body>
</html>
