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
    <meta charset="UTF-8">Become a member
    <title></title>
    <link rel="stylesheet" href="../css/hompage.css">
    <script src="js/employeevaladation.js"></script>
</head>
<body>
    <h1>sign up and become a member</h1>

<<<<<<< Updated upstream
    <!-- Add the novalidate attribute to the form tag to switch off the browser's own checks
         and show that the server-side checks still protect the page. -->
    <!-- The onsubmit attribute calls the validateForm() function from validation.js to perform client-side validation before submission. -->
     <!-- The action attribute uses htmlspecialchars() to prevent XSS attacks by escaping special characters in the URL. -->
      <!-- The method attribute is set to POST to send form data securely. -->
    <form method="post"  action="student_reflector.php" onsubmit="return validateForm()">
        <p id="clientMsg" class="error"></p>
=======
    <main class="form-page">
        <section class="form-card">
            <header class="form-head">
                <img class="form-badge" src="../images/bank-member-logo.png" alt="">
                <span class="form-kicker">Membership application</span>
                <h1>Sign up and become a member</h1>
                <p class="form-intro">Complete the details below and our team will be in touch.</p>
            </header>
>>>>>>> Stashed changes

        <label for="name">Name</label>
        <input type="text" id="name" name="name" required  maxlength="50"
               value="<?php echo htmlspecialchars($name); ?>">
        <span class="error"><?php echo $nameErr; ?></span>

<<<<<<< Updated upstream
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
                        <label for="email">Email address</label>
                        <input type="email" id="email" name="email" required
                               autocomplete="email" placeholder="you@example.com"
                               value="<?php echo htmlspecialchars($email); ?>">
                        <span class="error"><?php echo $emailErr; ?></span>
                    </div>
                </div>

                <p class="form-note">We use these details only to process your membership request and contact you about your account.</p>

                <div class="form-actions">
                    <button type="submit">Submit</button>
                    <button type="reset">Reset</button>
                </div>
            </form>
        </section>
    </main>
>>>>>>> Stashed changes
</body>
</html>
