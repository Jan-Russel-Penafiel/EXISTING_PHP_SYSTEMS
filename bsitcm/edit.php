<?php
include("database_connection.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT * FROM bsit WHERE Num = $id";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
    } else {
        echo "<script>alert('No record found with the given ID.'); window.location.href = 'index.php';</script>";
        exit();
    }
} else {
    echo "<script>alert('No ID specified.'); window.location.href = 'index.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        background: linear-gradient(135deg, #f5f7fa, #c3cfe2);
        padding: 20px;
    }
    .form-container {
        max-width: 500px;
        margin: auto;
        padding: 20px;
        border: 1px solid #ccc;
        border-radius: 10px;
        background-color: #f9f9f9;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
    }
    .form-container:hover {
        transform: scale(1.02);
    }
    .form-container h2 {
        text-align: center;
        color: #333;
    }
    .form-container label {
        display: block;
        margin-bottom: 8px;
        color: #333;
    }
    .form-container input[type="text"],
    .form-container input[type="number"],
    .form-container select {
        width: 100%;
        padding: 10px;
        margin: 8px 0;
        border: 1px solid #ccc;
        border-radius: 4px;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }
    .form-container input[type="text"]:focus,
    .form-container input[type="number"]:focus,
    .form-container select:focus {
        border-color: #4CAF50;
        box-shadow: 0 0 5px rgba(76, 175, 80, 0.5);
        outline: none;
    }
    .form-container .btn {
        background-color: #4CAF50;
        color: white;
        padding: 10px 20px;
        border: none;
        cursor: pointer;
        width: 100%;
        border-radius: 4px;
        margin-top: 10px;
        transition: background-color 0.3s ease, transform 0.2s ease;
    }
    .form-container .btn:hover {
        background-color: #45a049;
        transform: scale(1.05);
    }
</style>

</head>
<body>

<div class="form-container">
    <h2>Edit Student</h2>
    <form action="update.php" method="post">
        <input type="hidden" name="Num" value="<?php echo htmlspecialchars($row['Num']); ?>">
        <label for="LastName">Last Name</label>
        <input type="text" id="LastName" name="LastName" value="<?php echo htmlspecialchars($row['LastName']); ?>" required>

        <label for="FirstName">First Name</label>
        <input type="text" id="FirstName" name="FirstName" value="<?php echo htmlspecialchars($row['FirstName']); ?>" required>

        <label for="MiddleInitial">Middle Initial</label>
        <input type="text" id="MiddleInitial" name="MiddleInitial" value="<?php echo htmlspecialchars($row['MiddleInitial']); ?>" required>

        <label for="IDNumber">ID Number</label>
        <input type="text" id="IDNumber" name="IDNumber" value="<?php echo htmlspecialchars($row['IDNumber']); ?>" required>

        <label for="MobileNumber">Mobile Number</label>
        <input type="text" id="MobileNumber" name="MobileNumber" value="<?php echo htmlspecialchars($row['MobileNumber']); ?>" required>

        <label for="Sex">Sex</label>
        <select id="Sex" name="Sex" required>
            <option value="Male" <?php if ($row['Sex'] == 'Male') echo 'selected'; ?>>Male</option>
            <option value="Female" <?php if ($row['Sex'] == 'Female') echo 'selected'; ?>>Female</option>
        </select>

        <label for="Age">Age</label>
        <input type="number" id="Age" name="Age" value="<?php echo htmlspecialchars($row['Age']); ?>" required>

        <label for="Religion">Religion</label>
        <input type="text" id="Religion" name="Religion" value="<?php echo htmlspecialchars($row['Religion']); ?>" required>

        <label for="Region">Region</label>
        <input type="text" id="Region" name="Region" value="<?php echo htmlspecialchars($row['Region']); ?>" required>

        <label for="Course_Curriculum">Course Curriculum</label>
        <input type="text" id="Course_Curriculum" name="Course_Curriculum" value="<?php echo htmlspecialchars($row['Course_Curriculum']); ?>" required>

        <label for="Remarks">Remarks</label>
        <input type="text" id="Remarks" name="Remarks" value="<?php echo htmlspecialchars($row['Remarks']); ?>" required>

        <input type="submit" value="Update" class="btn">
    </form>
</div>

</body>
</html>



  