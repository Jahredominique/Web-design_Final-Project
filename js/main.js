// 1. Dark mode toggle (called from every navigation bar).
function toggleDarkMode() {
    document.body.classList.toggle("dark-mode");
    const button = document.querySelector(".theme-toggle");
    if (button) {
        button.textContent = document.body.classList.contains("dark-mode") ? "☀" : "☾";
        button.setAttribute("aria-label", document.body.classList.contains("dark-mode")
            ? "Switch to light mode"
            : "Switch to dark mode");
    }
}

// 2. Picture shuffler (called by the About Us "Next picture" buttons).
function shufflePicture(button) {
    const box = button.closest(".shuffler");
    const image = box.querySelector("img");
    const caption = box.querySelector("p");
    const pictures = JSON.parse(box.dataset.pictures);
    const current = pictures.indexOf(image.src.split("/").pop());
    const next = (current + 1) % pictures.length;
    image.src = "../images/" + pictures[next];
    image.alt = pictures[next].replace(/\.png$/i, "").replace(/-/g, " ");
    caption.textContent = "Picture " + (next + 1) + " of " + pictures.length;
    image.style.animation = "none";
    void image.offsetWidth;
    image.style.animation = "";
}

// 3. Open the privacy policy / terms modal (called from footer buttons).
function openPolicy(type) {
    const modal = document.getElementById("policyModal");
    const title = document.getElementById("policyTitle");
    const body = document.getElementById("policyBody");
    if (type === "terms") {
        title.textContent = "Terms & Conditions";
        body.innerHTML = "<p>By using Democratic Bank's website you agree to the following:</p>" +
            "<ul><li>Use this site only for lawful banking purposes.</li>" +
            "<li>Keep your login details and personal information secure.</li>" +
            "<li>Report any suspicious activity to our support team immediately.</li></ul>";
    } else {
        title.textContent = "Privacy Policy";
        body.innerHTML = "<p>We respect your privacy and protect your information:</p>" +
            "<ul><li>We only collect details needed to provide our banking services.</li>" +
            "<li>Your data is encrypted and is never sold to third parties.</li>" +
            "<li>You may contact us to review or update your information.</li></ul>";
    }
    modal.classList.add("open");
}

// 4. Close the policy modal (called from the modal's close button and backdrop).
function closePolicy(event) {
    const modal = document.getElementById("policyModal");
    if (!event || event.target === modal || event.target.classList.contains("policy-btn")) {
        modal.classList.remove("open");
    }
}

// 5. Keep the copyright year current (called when each page finishes loading).
function updateYear() {
    const year = document.getElementById("year");
    if (year) {
        year.textContent = new Date().getFullYear();
    }
}

window.addEventListener("load", updateYear);
