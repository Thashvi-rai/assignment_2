$(document).ready(function() {
    // Form validation
    $("#registrationForm").on("submit", function(e) {
        e.preventDefault();
        
        let isValid = true;
        let errors = [];

        // Clear previous errors
        $(".errors").remove();
        
        // Required field validation
        $(this).find("[required]").each(function() {
            if (!$(this).val()) {
                isValid = false;
                let fieldName = $(this).prev("label").text() || $(this).attr("name");
                errors.push(`${fieldName} is required`);
                $(this).addClass("is-invalid");
            } else {
                $(this).removeClass("is-invalid");
            }
        });

        // Email validation
        let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        let email = $("#email").val();
        if (email && !emailRegex.test(email)) {
            isValid = false;
            errors.push("Please enter a valid email address");
            $("#email").addClass("is-invalid");
        }

        // Phone validation
        let phoneRegex = /^\d{10}$/;
        let phone = $("#phone").val();
        if (phone && !phoneRegex.test(phone)) {
            isValid = false;
            errors.push("Phone number must be 10 digits");
            $("#phone").addClass("is-invalid");
        }

        // DOB validation - must be in the past
        let dob = new Date($("#dob").val());
        let today = new Date();
        if (dob >= today) {
            isValid = false;
            errors.push("Date of birth must be in the past");
            $("#dob").addClass("is-invalid");
        }

        // Terms checkbox validation
        if (!$("#terms").is(":checked")) {
            isValid = false;
            errors.push("You must accept the terms and conditions");
            $("#terms").addClass("is-invalid");
        }

        // Display errors if any
        if (!isValid) {
            let errorHtml = '<div class="errors"><ul>';
            errors.forEach(error => {
                errorHtml += `<li>${error}</li>`;
            });
            errorHtml += '</ul></div>';
            $(this).prepend(errorHtml);
            return;
        }

        // If valid, submit the form
        this.submit();
    });

    // Print functionality
    $("#printResult").on("click", function() {
        window.print();
    });

    // Reset form and remove errors
    $("#resetForm").on("click", function() {
        $("#registrationForm")[0].reset();
        $(".errors").remove();
        $(".is-invalid").removeClass("is-invalid");
    });

    // Real-time validation feedback
    $("#registrationForm input, #registrationForm select, #registrationForm textarea").on("input change", function() {
        if ($(this).val()) {
            $(this).removeClass("is-invalid");
        }
    });

    // Phone number formatting
    $("#phone").on("input", function() {
        $(this).val($(this).val().replace(/\D/g, '').substring(0, 10));
    });
});