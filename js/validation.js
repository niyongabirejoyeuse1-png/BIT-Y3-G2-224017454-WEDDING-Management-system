function validateForm(formId) {
    const form = document.getElementById(formId);

    form.addEventListener("submit", function (e) {
        let valid = true;

        const inputs = form.querySelectorAll("input[required]");

        inputs.forEach(input => {
            if (input.value.trim() === "") {
                valid = false;
                input.style.border = "1px solid red";
            } else {
                input.style.border = "1px solid #ccc";
            }
        });

        if (!valid) {
            e.preventDefault();
            alert("Please fill all required fields.");
        }
    });
}