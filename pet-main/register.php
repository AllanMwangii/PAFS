<?php
// ==================== BACKEND LOGIC ====================

include('db_connect.php'); // Ensure this file connects to your database correctly

$message = ''; // To display user feedback

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['create_account'])) {

    // Check if user accepted Terms and Conditions
    if (!isset($_POST['terms'])) {
        $message = "<div class='alert alert-danger text-center mt-3'>You must agree to the Terms and Conditions.</div>";
    } else {
        // Sanitize form inputs
        $first_name = htmlspecialchars(trim($_POST['first_name']));
        $last_name = htmlspecialchars(trim($_POST['last_name']));
        $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
        $phone_number = htmlspecialchars(trim($_POST['phone_number']));
        $address = htmlspecialchars(trim($_POST['address']));
        $city = htmlspecialchars(trim($_POST['city']));
        $username = htmlspecialchars(trim($_POST['username']));
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];

        // ✅ Gmail-only (case-insensitive)
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match("/@gmail\.com$/i", $email)) {
            $message = "<div class='alert alert-danger text-center mt-3'>Only Gmail addresses are allowed (e.g., example@gmail.com).</div>";
        }

        // Validate phone number (digits only)
        elseif (!preg_match("/^[0-9]+$/", $phone_number)) {
            $message = "<div class='alert alert-danger text-center mt-3'>Phone number must contain digits only.</div>";
        }

        // Check password match
        elseif ($password !== $confirm_password) {
            $message = "<div class='alert alert-danger text-center mt-3'>Passwords do not match.</div>";
        }

        // Validate password strength
        elseif (strlen($password) < 6) {
            $message = "<div class='alert alert-danger text-center mt-3'>Password must be at least 6 characters long.</div>";
        } else {
            // Hash the password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Check for existing email or username
            $check = $conn->prepare("SELECT * FROM users WHERE email = ? OR username = ?");
            $check->bind_param("ss", $email, $username);
            $check->execute();
            $result = $check->get_result();

            if ($result->num_rows > 0) {
                $message = "<div class='alert alert-danger text-center mt-3'>Email or Username already exists.</div>";
            } else {
                // Insert new user
                $sql = $conn->prepare("INSERT INTO users (first_name, last_name, email, phone_number, address, city, username, password)
                                       VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $sql->bind_param("ssssssss", $first_name, $last_name, $email, $phone_number, $address, $city, $username, $hashed_password);

                if ($sql->execute()) {
                    $message = "<div class='alert alert-success text-center mt-3'>
                                    Registration successful! You can now <a href='login.php' class='alert-link'>log in</a>.
                                </div>";
                } else {
                    $message = "<div class='alert alert-danger text-center mt-3'>Error: Could not register user. Please try again later.</div>";
                }

                $sql->close();
            }

            $check->close();
        }
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - PAFS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>

<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card shadow border-0">
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <h2 class="fw-bold text-primary">Create Your Account</h2>
                            <p class="text-muted">Join our community and help make a difference in the lives of pets in need.</p>
                        </div>

                        <!-- Feedback Message -->
                        <?php if (!empty($message)) echo $message; ?>

                        <form action="register.php" method="POST" class="needs-validation" novalidate>
                            <!-- Personal Info -->
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">First Name</label>
                                    <input type="text" class="form-control" name="first_name" required>
                                    <div class="invalid-feedback">Please enter your first name.</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Last Name</label>
                                    <input type="text" class="form-control" name="last_name" required>
                                    <div class="invalid-feedback">Please enter your last name.</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email (Gmail only)</label>
                                    <input type="email" class="form-control" name="email" id="email" required>
                                    <div class="invalid-feedback">Please enter a valid Gmail address.</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" name="phone_number" id="phone" required>
                                    <div class="invalid-feedback">Please enter a valid phone number (digits only).</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Address</label>
                                    <input type="text" class="form-control" name="address" required>
                                    <div class="invalid-feedback">Please enter your address.</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">City</label>
                                    <input type="text" class="form-control" name="city" required>
                                    <div class="invalid-feedback">Please enter your city.</div>
                                </div>
                            </div>

                            <!-- Account Info -->
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">Username</label>
                                    <input type="text" class="form-control" name="username" required>
                                    <div class="invalid-feedback">Please choose a username.</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Password</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" name="password" id="password" required>
                                        <button class="btn btn-outline-secondary" type="button" id="togglePassword"><i class="bi bi-eye"></i></button>
                                    </div>
                                    <div class="invalid-feedback">Please enter a password.</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Confirm Password</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" name="confirm_password" id="confirmPassword" required>
                                        <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword"><i class="bi bi-eye"></i></button>
                                    </div>
                                    <div class="invalid-feedback">Passwords do not match.</div>
                                    <div id="passwordMismatchMsg" style="color:red; font-size:0.9em; display:none;">Passwords do not match.</div>
                                </div>
                            </div>

                            <!-- Terms -->
                            <div class="mb-3 form-check">
                                <input class="form-check-input" type="checkbox" name="terms" id="terms" required>
                                <label class="form-check-label" for="terms">
                                    I agree to the <a href="#" data-bs-toggle="modal" data-bs-target="#termsModal">Terms and Conditions</a>
                                </label>
                                <div class="invalid-feedback">You must agree to the Terms and Conditions.</div>
                            </div>

                            <!-- Submit -->
                            <div class="d-grid">
                                <button class="btn btn-primary btn-lg" type="submit" name="create_account">Create Account</button>
                            </div>
                        </form>

                        <div class="text-center mt-4">
                            <p>Already have an account? <a href="login.php">Log in here</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ==================== TERMS MODAL ==================== -->
    <div class="modal fade" id="termsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Terms and Conditions</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>By creating an account, you agree to follow all site policies and use this system responsibly.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap & Script -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    (() => {
        'use strict';
        const forms = document.querySelectorAll('.needs-validation');
        const emailInput = document.getElementById('email');
        const phoneInput = document.getElementById('phone');
        const password = document.getElementById('password');
        const confirmPassword = document.getElementById('confirmPassword');
        const mismatchMsg = document.getElementById('passwordMismatchMsg');

        Array.from(forms).forEach(form => {
            form.addEventListener('submit', event => {
                let valid = true;

                // Gmail-only (case-insensitive)
                const gmailPattern = /^[a-zA-Z0-9._%+-]+@gmail\.com$/i;
                if (!gmailPattern.test(emailInput.value.trim())) {
                    emailInput.setCustomValidity('Email must be a valid Gmail address.');
                    valid = false;
                } else {
                    emailInput.setCustomValidity('');
                }

                // Digits-only phone
                const phonePattern = /^[0-9]+$/;
                if (!phonePattern.test(phoneInput.value.trim())) {
                    phoneInput.setCustomValidity('Phone must contain only digits.');
                    valid = false;
                } else {
                    phoneInput.setCustomValidity('');
                }

                // Password match
                if (password.value.trim() !== confirmPassword.value.trim()) {
                    confirmPassword.setCustomValidity('Passwords do not match.');
                    mismatchMsg.style.display = 'block';
                    valid = false;
                } else {
                    confirmPassword.setCustomValidity('');
                    mismatchMsg.style.display = 'none';
                }

                if (!form.checkValidity() || !valid) {
                    event.preventDefault();
                    event.stopPropagation();
                }

                form.classList.add('was-validated');
            });
        });

        // Toggle Password Visibility
        const togglePassword = document.getElementById('togglePassword');
        const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');

        togglePassword.addEventListener('click', () => {
            const type = password.type === 'password' ? 'text' : 'password';
            password.type = type;
            togglePassword.innerHTML = type === 'password' ? '<i class="bi bi-eye"></i>' : '<i class="bi bi-eye-slash"></i>';
        });

        toggleConfirmPassword.addEventListener('click', () => {
            const type = confirmPassword.type === 'password' ? 'text' : 'password';
            confirmPassword.type = type;
            toggleConfirmPassword.innerHTML = type === 'password' ? '<i class="bi bi-eye"></i>' : '<i class="bi bi-eye-slash"></i>';
        });
    })();
    </script>
</body>
</html>
