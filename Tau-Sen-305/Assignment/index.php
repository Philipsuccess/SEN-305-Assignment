<?php
// Database configuration for local development
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "success";

// Establish database connection
$database = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Check connection and handle errors
// Check connection
// if ($conn) {
//     echo "Connection succesful";
// }
// else{
//     echo "connection fail";
// }

// // Initialize message variable
 $notification = "";

// // Process form submission
 if ($_SERVER["REQUEST_METHOD"] == "POST") {
     // Sanitize and validate input data
     $matric_no= $database->real_escape_string(trim($_POST['matric_no']));
     $firstname = $database->real_escape_string(trim($_POST['firstname']));
     $lastname = $database->real_escape_string(trim($_POST['lastname']));
     $middlename = $database->real_escape_string(trim($_POST['middlename']));
     $gender = $database->real_escape_string(trim($_POST['gender']));

// Insert data into database
     $query = "INSERT INTO students_info (matric_no, firstname, lastname, middlename, gender) 
        VALUES ('$matric_no', '$firstname', '$middlename', '$lastname', '$gender')";
    
if ($database->query($query) === TRUE) {
    $notification = "<div class='success-msg'>Response recorded successfully!</div>";
    } else {
    $notification = "<div class='error-msg'>Error: " . $database->error . "</div>";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assignment</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
       <div class="container">
    <form method="POST" action="">
        
        <!-- Header -->
        <div class="header-card">
            <h1> THOMAS ADEWUMI UNIVERSITY STUDENT INFORMATION</h1>
            <p>Enter your details below to register.</p>
            <p style="color: red; font-size: 12px;">* Required</p>
            <?php echo $notification; ?>
        </div>

        <!-- Matric No -->
        <div class="input-card">
            <label>Matric No <span style="color:red">*</span></label>
            <input type="text" name="matric_no" placeholder="Your answer" required>
        </div>

        <!-- First Name -->
        <div class="input-card">
            <label>First Name <span style="color:red">*</span></label>
            <input type="text" name="firstname" placeholder="Your answer" required>
        </div>

        <!-- Last Name -->
        <div class="input-card">
            <label>Last Name <span style="color:red">*</span></label>
            <input type="text" name="lastname" placeholder="Your answer" required>
        </div>

        <!-- Middle Name -->
        <div class="input-card">
            <label>Middle Name</label>
            <input type="text" name="middlename" placeholder="Your answer">
        </div>

        <!-- Gender -->
        <div class="input-card">
            <label>Gender <span style="color:red">*</span></label>
            <div class="radio-option">
                <input type="radio" name="gender" value="Male" required> Male
            </div>
            <div class="radio-option">
                <input type="radio" name="gender" value="Female"> Female
            </div>
        </div>

        <!-- Submit -->
        <button type="submit" class="btn-submit">Submit</button>
        <div style="height: 50px;"></div>

    </form>
</div>

</body>
</html>