// Client-side validation: runs in the browser before the form is sent
        function validateForm() {
            var name = document.getElementById("name").value.trim();
            var number = document.getElementById("phonenumber").value;
            var msg  = document.getElementById("clientMsg");

            if (name.length < 2) {
                msg.textContent = "Please enter a name with at least 2 characters.";
                return false;
            }
            if (number < 4734000000 || number > 4734999999) {
                msg.textContent = "Please make sure your phone number has 4734 and 6 other digits after.";
                return false;
            }
            msg.textContent = "";
            return true;
        }