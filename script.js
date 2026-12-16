document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("contact-form");

    if (!form) {
        return;
    }

    const nameInput = document.getElementById("student-name");
    const emailInput = document.getElementById("student-email");
    const topicInput = document.getElementById("support-topic");
    const requestInput = document.getElementById("support-request");
    const feedback = document.getElementById("form-feedback");
    const characterCount = document.getElementById("character-count");

    const errorFields = [
        { input: nameInput, error: document.getElementById("name-error") },
        { input: emailInput, error: document.getElementById("email-error") },
        { input: topicInput, error: document.getElementById("topic-error") },
        { input: requestInput, error: document.getElementById("request-error") }
    ];

    function showError(input, message) {
        const errorElement = document.getElementById(input.id.replace("student-", "")
            .replace("support-", "") + "-error");
        if (errorElement) {
            errorElement.textContent = message;
        }
        input.setAttribute("aria-invalid", "true");
        input.classList.add("input-invalid");
    }

    function clearFieldError(input, errorElement) {
        errorElement.textContent = "";
        input.removeAttribute("aria-invalid");
        input.classList.remove("input-invalid");
    }

    function validateForm() {
        let isValid = true;

        errorFields.forEach(function (field) {
            clearFieldError(field.input, field.error);
        });

        feedback.hidden = true;
        feedback.textContent = "";
        feedback.classList.remove("success", "error");

        const studentName = nameInput.value.trim();
        const studentEmail = emailInput.value.trim();
        const supportTopic = topicInput.value;
        const supportRequest = requestInput.value.trim();

        if (studentName.length < 2) {
            document.getElementById("name-error").textContent = "Please enter your name (at least 2 characters).";
            nameInput.setAttribute("aria-invalid", "true");
            nameInput.classList.add("input-invalid");
            isValid = false;
        }

        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
        if (!studentEmail) {
            document.getElementById("email-error").textContent = "Please enter your email address.";
            emailInput.setAttribute("aria-invalid", "true");
            emailInput.classList.add("input-invalid");
            isValid = false;
        } else if (!emailPattern.test(studentEmail)) {
            document.getElementById("email-error").textContent = "Please enter a valid email address, for example name@example.com.";
            emailInput.setAttribute("aria-invalid", "true");
            emailInput.classList.add("input-invalid");
            isValid = false;
        }

        if (!supportTopic) {
            document.getElementById("topic-error").textContent = "Please choose a support topic.";
            topicInput.setAttribute("aria-invalid", "true");
            topicInput.classList.add("input-invalid");
            isValid = false;
        }

        if (supportRequest.length < 10) {
            document.getElementById("request-error").textContent = "Please describe your request in at least 10 characters.";
            requestInput.setAttribute("aria-invalid", "true");
            requestInput.classList.add("input-invalid");
            isValid = false;
        }

        return isValid;
    }

    function updateCharacterCount() {
        characterCount.textContent = requestInput.value.length + " / 1000";
    }

    requestInput.addEventListener("input", updateCharacterCount);

    errorFields.forEach(function (field) {
        field.input.addEventListener("input", function () {
            clearFieldError(field.input, field.error);
            feedback.hidden = true;
        });
        field.input.addEventListener("change", function () {
            clearFieldError(field.input, field.error);
            feedback.hidden = true;
        });
    });

    form.addEventListener("submit", function (event) {
        event.preventDefault();

        if (!validateForm()) {
            feedback.hidden = false;
            feedback.className = "form-feedback error";
            feedback.textContent = "Please check the highlighted fields and correct the information before submitting.";

            const firstInvalidField = form.querySelector('[aria-invalid="true"]');
            if (firstInvalidField) {
                firstInvalidField.focus();
            }
            return;
        }

        feedback.hidden = false;
        feedback.className = "form-feedback success";
        feedback.textContent = "Sending your message...";
        form.submit();
    });

    updateCharacterCount();
});
