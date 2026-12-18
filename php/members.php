<?php
//include the validation script to handle form submission and validation
//example: include 'validate.php'; will include the validate.php file and run the validation logic when the form is submitted
// include_once: if index.php already loaded validate.php, don't load it again
// (loading it twice would redeclare clean_input() and cause a fatal error)
include_once 'validatemembers.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Become a Member - Democratic Bank</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/homepage.css">
    <script src="../js/employeevalidation.js" defer></script>
    <script src="../js/main.js" defer></script>
</head>
<body>
    <nav class="banknav">
        <a class="brand" href="../html/index.html">
            <img src="../images/democratic-bank-logo-inverted-transparent (1).png" alt="Democratic Bank">
            <span>Democratic Bank</span>
        </a>
        <ul>
            <li><a href="../html/index.html">Home</a></li>
            <li><a href="../html/aboutus.html">About</a></li>
            <li><a href="../html/services.html">Services</a></li>
            <li><a href="../html/contact.html">Contact</a></li>
        </ul>
        <button class="theme-toggle" type="button" onclick="toggleDarkMode()" aria-label="Switch to dark mode">☾</button>
    </nav>

    <main class="form-page">
        <section class="form-card">
            <h1>Sign up and become a member</h1>
            <p class="form-intro">Complete the details below and our team will be in touch.</p>

            <!-- The onsubmit attribute calls validateForm() before the form is submitted. -->
            <form method="post" action="student_reflector.php" onsubmit="return validateForm()">
                <p id="clientMsg" class="error"></p>

                <label for="name">Name</label>
                <input type="text" id="name" name="name" required maxlength="50"
                       value="<?php echo htmlspecialchars($name); ?>">
                <span class="error"><?php echo $nameErr; ?></span>

                <label for="phonenumber">Phone Number</label>
                <input type="number" id="phonenumber" name="number" required
                       value="<?php echo htmlspecialchars($number); ?>">
                <span class="error"><?php echo $numberErr; ?></span>

                <label for="email">Email</label>
                <input type="email" id="email" name="email" required
                       value="<?php echo htmlspecialchars($email); ?>">
                <span class="error"><?php echo $emailErr; ?></span>

                <div class="form-actions">
                    <button type="submit">Submit</button>
                    <button type="reset">Reset</button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
