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
    <title>Employee Application Form - Democratic Bank</title>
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
<<<<<<< Updated upstream
            <h1>Employee Application Form</h1>
            <p class="form-intro">Tell us about yourself and the area you would like to work in.</p>
=======
            <header class="form-head">
                <img class="form-badge" src="../images/bank-employee-logo.png" alt="">
                <span class="form-kicker">Employment application</span>
                <h1>Employee Application Form</h1>
                <p class="form-intro">Tell us about yourself and the area you would like to work in.</p>
            </header>
>>>>>>> Stashed changes

            <!-- The onsubmit attribute calls validateForm() before the form is submitted. -->
            <form method="post" action="student_reflector.php" onsubmit="return validateForm()">
                <p id="clientMsg" class="error"></p>

<<<<<<< Updated upstream
                <label for="name">Name</label>
                <input type="text" id="name" name="name" required maxlength="50"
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

                <label for="phonenumber">Phone Number</label>
                <input type="number" id="phonenumber" name="number" required
                       value="<?php echo htmlspecialchars($number); ?>">
                <span class="error"><?php echo $numberErr; ?></span>

                <label for="email">Email</label>
                <input type="email" id="email" name="email" required
                       value="<?php echo htmlspecialchars($email); ?>">
                <span class="error"><?php echo $emailErr; ?></span>
=======
                <div class="form-grid">
                    <div class="form-field">
                        <label for="name">Full name</label>
                        <input type="text" id="name" name="name" required maxlength="50"
                               autocomplete="name" placeholder="Your full name"
                               value="<?php echo htmlspecialchars($name); ?>">
                        <span class="error"><?php echo $nameErr; ?></span>
                    </div>

                    <div class="form-field">
                        <label for="phonenumber">Phone number</label>
                        <input type="number" id="phonenumber" name="number" required
                               inputmode="numeric" autocomplete="tel" placeholder="473XXXXXX"
                               value="<?php echo htmlspecialchars($number); ?>">
                        <span class="field-hint">Start with 473, followed by 6 digits.</span>
                        <span class="error"><?php echo $numberErr; ?></span>
                    </div>

                    <div class="form-field full">
                        <label for="specialization">Specialization</label>
                        <select id="specialization" name="specialization" required>
                            <option value="">-- Select an area --</option>
                            <option value="Accounting" <?php if ($specialization == "Accounting") echo "selected"; ?>>Accounting</option>
                            <option value="Information Technology" <?php if ($specialization == "Information Technology") echo "selected"; ?>>Information Technology</option>
                            <option value="Business Management" <?php if ($specialization == "Business Management") echo "selected"; ?>>Business Management</option>
                        </select>
                        <span class="error"><?php echo $specializationErr; ?></span>
                    </div>

                    <div class="form-field full">
                        <label for="email">Email address</label>
                        <input type="email" id="email" name="email" required
                               autocomplete="email" placeholder="you@example.com"
                               value="<?php echo htmlspecialchars($email); ?>">
                        <span class="error"><?php echo $emailErr; ?></span>
                    </div>
                </div>

                <p class="form-note">Your application is handled confidentially and used only to assess your suitability for the role.</p>
>>>>>>> Stashed changes

                <div class="form-actions">
                    <button type="submit">Submit</button>
                    <button type="reset">Reset</button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
