<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Registration Form</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js"></script>
</head>
<body>

<div class="container">
    <h1>Online Course Registration</h1>

    <!-- Registration Form -->
    <div id="form-section">
        <form id="registrationForm">
            <div class="form-group">
                <label>Full Name <span class="req">*</span></label>
                <input type="text" name="name" required>
            </div>

            <div class="form-group">
                <label>Email <span class="req">*</span></label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label>Phone <span class="req">*</span></label>
                <input type="text" name="phone" required>
            </div>

            <div class="form-group">
                <label>Gender <span class="req">*</span></label>
                <select name="gender" required>
                    <option value="">Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <div class="form-group">
                <label>Course Interested In</label>
                <select name="course">
                    <option value="">-- Select Course --</option>
                    <option>Web Development</option>
                    <option>Data Science</option>
                    <option>Digital Marketing</option>
                    <option>Graphic Design</option>
                    <option>Mobile App Development</option>
                </select>
            </div>

            <div class="form-group">
                <label>Message (Optional)</label>
                <textarea name="message" rows="4"></textarea>
            </div>

            <button type="submit">Register Now</button>
        </form>
    </div>

    <!-- Success Message & Display Area -->
    <div id="success-section" style="display:none;">
        <h2> Registration Successful! 🎉</h2>
        <div id="display-data" class="card"></div>
        <button id="new-registration" class="btn-secondary">New Registration</button>
    </div>
</div>

</body>
</html>