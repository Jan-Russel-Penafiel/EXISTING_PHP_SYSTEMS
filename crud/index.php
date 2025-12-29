<?php require_once('connect.php');?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Information Management</title>
    <lin    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">        
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Student Management</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Home</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Container for Student Table -->
    <div class="container mt-5">
        <div class="row">
            <div class="col-lg-12">
                <h2 class="text-center mb-4">Manage Student Information</h2>
                
                <!-- Add Student Button -->
                <div class="mb-3">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addStudentModal">
                        Add Student
                    </button>
                </div>

                <!-- Student Table -->
                <table id = "table" class = "table table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>Name</th>
                            <th>Course</th>
                            <th>Year Level</th>
                            <th>Section</th>
                            <th>Department</th>
                            <th>Campus</th>
                            <th>Contact Number</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                <tbody>

                </tbody>
</table>

<script>
$(document).ready(function() {                                              
    // Fetch student data and populate the table
    function fetchStudents() {
        $.ajax({
            url: 'fetch_student.php', // URL to the PHP script
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                // Clear existing table rows
                var tableBody = $('.table tbody');
                tableBody.empty();

                // Loop through the data and append rows to the table
                $.each(data, function(index, student) {
                    var row = '<tr>' +
                        '<td>' + student.name + '</td>' + 
                        '<td>' + student.course + '</td>' +
                        '<td>' + student.year_level + '</td>' +
                        '<td>' + student.section + '</td>' +
                        '<td>' + student.department + '</td>' +
                        '<td>' + student.campus + '</td>' +
                        '<td>' + student.number + '</td>' +


                        '<td>' +
                            '<button class="btn btn-warning btn-sm edit-btn" ' +
                            'data-stud_id="' + student.stud_id + '" ' +
                            'data-name="' + student.name + '" ' +
                            'data-course="' + student.course + '" ' +
                            'data-year="' + student.year_level + '" ' +
                            'data-section="' + student.section + '" ' +
                            'data-department="' + student.department + '" ' +
                            'data-campus="' + student.campus + '" ' +
                            'data-number="' + student.number + '" >Edit</button> ' +
                            '<button class="btn btn-danger btn-sm delete-btn" data-stud_id="' + student.stud_id + '">Delete</button>' +
                        '</td>' +
                    '</tr>';
                    tableBody.append(row); // Add row to the table body
                });
            },
            error: function(xhr, status, error) {
                alert('An error occurred while fetching data: ' + error);
            }
        });
    }

    // Call the function to fetch students on page load
    fetchStudents();

    // Delete Student
    $(document).on('click', '.delete-btn', function() {
        var studentId = $(this).data('stud_id'); // Corrected to use 'data-stud_id'

        if (confirm("Are you sure you want to delete this student?")) {
            $.ajax({
                url: 'delete_student.php', // The PHP script that will handle the deletion
                type: 'POST',
                data: { stud_id: studentId }, // Corrected to send 'stud_id'
                success: function(response) {
                    if (response.includes("Student Deleted Successfully")) {
                        alert(response);
                        fetchStudents(); // Refresh the table
                    } else {
                        alert("Error: " + response); // Show an error message if the deletion failed
                    }
                },
                error: function(xhr, status, error) {
                    alert('An error occurred: ' + error); // Handle any errors
                }
            });
        }
    });

    // Handle Edit Button Click
    $(document).on('click', '.edit-btn', function() {
        var stud_id = $(this).data('stud_id');
        var name = $(this).data('name');
        var course = $(this).data('course');
        var year = $(this).data('year');
        var number = $(this).data('number');

        var department = $(this).data('department');
        var campus = $(this).data('campus');
        var section = $(this).data('section');

        // Populate the edit modal with student data
        $('#editStudentId').val(stud_id);
        $('#editStudentName').val(name);
        $('#editStudentCourse').val(course);
        $('#editStudentYear').val(year);
        $('#editStudentNumber').val(number);

        $('#editStudentDepartment').val(department);
        
        $('#editStudentCampus').val(campus);
        $('#editStudentSection').val(section);

        // Show the edit modal
        $('#editStudentModal').modal('show');
    });

    // Handle Edit Form Submission
    $('#editStudentForm').on('submit', function(e) {
        e.preventDefault();
        
        $.ajax({
            url: 'edit_student.php',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    $('#editStudentModal').modal('hide');
                    fetchStudents();
                    alert(response.message);
                } else {
                    alert(response.message);
                }
            },
            error: function() {
                alert('Error occurred while updating student');
            }
        });
    });

    // Handle Add Form Submission
    $('#addStudentForm').on('submit', function(e) {
        e.preventDefault(); // Prevent the form from submitting the traditional way

        // Gather form data
        var studentData = $(this).serialize(); // Serialize the form data

        // Send the data using AJAX
        $.ajax({
            url: 'add_student.php', // Make sure the URL is correct
            type: 'POST',
            data: studentData,
            success: function(response) {
                console.log(response); // Log the response to the console
                if (response.includes("Data Added Successfully")) {
                    alert(response); // Show success message
                    $('#addStudentForm')[0].reset(); // Reset form fields
                    var modal = bootstrap.Modal.getInstance(document.getElementById('addStudentModal'));
                    modal.hide(); // Optionally close the modal
                } else {
                    alert("Error: " + response); // Show error message if something went wrong
                }
            },
            error: function(xhr, status, error) {
                alert('An error occurred: ' + error); // Handle error
            }
        });
    });
});
</script>

            </div>
        </div>
    </div>

        <!-- Add Student Modal -->
    <div class="modal fade" id="addStudentModal" tabindex="-1" aria-labelledby="addStudentModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addStudentModalLabel">Add New Student</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addStudentForm">
                        <div class="mb-3">
                            <label for="studentName" class="form-label">Student Name</label>
                            <input type="text" class="form-control" id="studentName" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="studentCourse" class="form-label">Course</label>
                            <select class="form-control" id="studentCourse" name="course" required>
                                <option value="BSIT">BSIT</option>
                                <option value="BSIS">BSIS</option>
                                <option value="BSCS">BSCS</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="studentYear" class="form-label">Year Level</label>
<select class="form-control" id="studentYear" name="year" required>
                                <option value="1st Year">1st Year</option>
                                <option value="2nd Year">2nd Year</option>
                                <option value="3rd Year">3rd Year</option>
                                <option value="4th Year">4th Year</option>
</select>                        </div>
                        <div class="mb-3">
                            <label for="studentSection" class="form-label">Section</label>
<select class="form-control" id="studentSection" name="section" required>
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="C">C</option>
                                <option value="D">D</option>
                                <option value="E">E</option>
</select>                        </div>

                        <div class="mb-3">
                            <label for="studentDepartment" class="form-label">Department</label>
<select class="form-control" id="studentDepartment" name="department" required>
                                <option value="CCS">CCS</option>
                                <option value="ESO">ESO</option>
                                <option value="NABA">NABA</option>
</select>                        </div>

                        <div class="mb-3">
                            <label for="studentCampus" class="form-label">Campus</label>
                            <input type="text" class="form-control" id="studentCampus" name="campus" required>
                        </div>

                        <div class="mb-3">
                            <label for="studentNumber" class="form-label">Number</label>
                            <select class="form-control" id="studentNumber" name="number" required>
                            <option value="123423445">123423445</option>
                                <option value="092736464">092736464</option>
                                <option value="09236364">092363647</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary">Add Student</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- After the Add Student Modal -->
    <div class="modal fade" id="editStudentModal" tabindex="-1" aria-labelledby="editStudentModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editStudentModalLabel">Edit Student</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editStudentForm">
                        <input type="hidden" id="editStudentId" name="stud_id">
                        <div class="mb-3">
                            <label for="editStudentName" class="form-label">Student Name</label>
                            <input type="text" class="form-control" id="editStudentName" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="editStudentCourse" class="form-label">Course</label>
<select class="form-control" id="editStudentCourse" name="course" required>
                                <option value="BSIT">BSIT</option>
                                <option value="BSIS">BSIS</option>
                                <option value="BSCS">BSCS</option>
</select>                        </div>
                        <div class="mb-3">
                            <label for="editStudentYear" class="form-label">Year Level</label>
<select class="form-control" id="editStudentYear" name="year" required>
                                <option value="1st Year">1st Year</option>
                                <option value="2nd Year">2nd Year</option>
                                <option value="3rd Year">3rd Year</option>
                                <option value="4th Year">4th Year</option>

</select>                       
 </div>
                        <div class="mb-3">
                            <label for="editStudentSection" class="form-label">Section</label>
<select class="form-control" id="editStudentSection" name="section" required>
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="C">C</option>
                                <option value="D">D</option>
                                <option value="E">E</option>
</select>                     
   </div>

                        <div class="mb-3">
                            <label for="editStudentDepartmnent" class="form-label">Departmnent</label>
<select class="form-control" id="editStudentDepartmnent" name="department" required>
                                <option value="CCS">CCS</option>
                                <option value="ESO">ESO</option>
                                <option value="NABA">NABA</option>
</select>                        </div>

                        <div class="mb-3">
                            <label for="editStudentCampus" class="form-label">Campus</label>
                            <input type="text" class="form-control" id="editStudentCampus" name="campus" required>
                        </div>

                        <div class="mb-3">
                            <label for="editStudentNumber" class="form-label">Number</label>
<select class="form-control" id="editStudentNumber" name="number" required>
                                <option value="123423445">123423445</option>
                                <option value="092736464">092736464</option>
                                <option value="09236364">092363647</option>
</select>                        </div>

                       

                        <button type="submit" class="btn btn-primary">Update Student</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<br>
<br>
<br>
<br>
    <!-- Footer -->
    <footer class="footer mt-auto py-3 bg-dark text-white">
        <div class="container text-center">
            <span> 2024 Student Management System</span>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


    <!-- Custom JS for handling form submission (Optional)
