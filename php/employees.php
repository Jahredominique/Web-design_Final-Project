<?php
//include the validation script to handle form submission and validation
//example: include 'validate.php'; will include the validate.php file and run the validation logic when the form is submitted
// include_once: if index.php already loaded validate.php, don't load it again
// (loading it twice would redeclare clean_input() and cause a fatal error)
include_once 'validateemployees.php';


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Application Form</title>
    <link rel="stylesheet" href="#">
    <script src="js/employeevaladation.js"></script>
</head>
<body>
    <h1>Employee Application Form</h1>

    <!-- Add the novalidate attribute to the form tag to switch off the browser's own checks
         and show that the server-side checks still protect the page. -->
    <!-- The onsubmit attribute calls the validateForm() function from validation.js to perform client-side validation before submission. -->
     <!-- The action attribute uses htmlspecialchars() to prevent XSS attacks by escaping special characters in the URL. -->
      <!-- The method attribute is set to POST to send form data securely. -->
    <form method="post"  action="student_reflector.php" onsubmit="return validateForm()">
        <p id="clientMsg" class="error"></p>

        <label for="name">Name</label>
        <input type="text" id="name" name="name" required  maxlength="50"
               value="<?php echo htmlspecialchars($name); ?>">
        <span class="error"><?php echo $nameErr; ?></span>

        <label for="specialization">Specialization</label>
        <select id="specialization" name="specialization" required>
            <option value="">-- Select --</option>
            <option value="Accounting" <?php if ($specialization == "Accounting") echo "selected"; ?>>Accounting</option>
            <option value="Information Technology" <?php if ($specialization == "Information Technology") echo "selected"; ?>>Information Technology</option>
            <option value="Business Management" <?php if ($specialization == "Business Management") echo "selected"; ?>>Business Management</option>
        </select>
        <span class="error"><?php echo $specializationErr; ?></span>

        <label for="year">Phone Number</label>
        <input type="number" id="phonenumber" name="number"  required 
               value="<?php echo htmlspecialchars($number); ?>">
        <span class="error"><?php echo $numberErr; ?></span>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required
               value="<?php echo htmlspecialchars($email); ?>">
        <span class="error"><?php echo $emailErr; ?></span>

        <button type="submit">Submit</button>
        <button type="reset">Reset</button>
    </form>
</body>
</html>
