$(document).ready(function() {

    $("#registrationForm").submit(function(e) {
        e.preventDefault();

        // Basic client-side validation (extra safety)
        let isValid = true;
        $(this).find('input[required], select[required]').each(function() {
            if ($(this).val() === '') {
                isValid = false;
                $(this).css('border-color', 'red');
            } else {
                $(this).css('border-color', '#ddd');
            }
        });

        if (!isValid) {
            alert("Please fill in all required fields.");
            return;
        }

        // AJAX Submission
        $.ajax({
            url: 'submit.php',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    // Build display HTML
                    let data = response.data;
                    let html = `
                        <p><strong>Name:</strong> ${data.name}</p>
                        <p><strong>Email:</strong> ${data.email}</p>
                        <p><strong>Phone:</strong> ${data.phone}</p>
                        <p><strong>Gender:</strong> ${data.gender}</p>
                        <p><strong>Course:</strong> ${data.course || 'Not specified'}</p>
                        ${data.message ? `<p><strong>Message:</strong><br>${data.message.replace(/\n/g, '<br>')}</p>` : ''}
                        <p><strong>Registered On:</strong> ${new Date().toLocaleString()}</p>
                    `;

                    $("#display-data").html(html);
                    $("#form-section").hide();
                    $("#success-section").show();
                } else {
                    alert("Error: " + response.message);
                }
            },
            error: function() {
                alert("Server error. Please try again later.");
            }
        });
    });

    // New Registration Button
    $("#new-registration").click(function() {
        $("#registrationForm")[0].reset();
        $("#success-section").hide();
        $("#form-section").show();
    });
});