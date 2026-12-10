<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CAAC Registration</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    @stack('styles')

    <link rel="stylesheet"href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>

        .header {
            color: #00441b;
            font-size: 2rem;
            font-weight: 700;
        }

        .registration-tabs {
            display: flex;
            flex-   wrap: wrap;
            gap: .35rem;
            border-bottom: 1px solid #dee2e6;
        }

        .registration-tabs .nav-link {
            display: block;
            color: #00441b;
            background: #e5f5e0;
            border: 1px solid #dee2e6;
            border-radius: .375rem .375rem 0 0;
            cursor: default;
            pointer-events: none;
            white-space: normal;
        }

        .registration-tabs .nav-link.active {
            color: #fffff;
            background: #00441b;
            border-color: #0d6efd #0d6efd #fff;
            font-weight: 600;
        }

        .registration-tabs .nav-link.completed {
            color: #ffffff;
            background: #00441b;
            border-color: #b7dfc8;
        }

        /*SAVE & CONTINUE BUTTON*/
        #nextBtn {
            background-color: #00441b !important;
            border-color: #00441b !important;
            color: #ffffff !important;
            font-weight: 600;
            transition: all 0.2s ease-in-out;
        }

        #nextBtn:hover {
            background-color: #013215 !important;
            border-color: #f7fcf5 !important;
            color: #f7fcf5 !important;
        }

        /*SUBMIT REGISTRATION BUTTON*/
        #submitBtn {
            background-color: #00441b !important;
            border-color: #00441b !important;
            color: #ffffff !important;
            font-weight: 600;
            transition: all 0.2s ease-in-out;
        }

        #submitBtn:hover {
            background-color: #013215 !important;
            border-color: #f7fcf5 !important;
            color: #f7fcf5 !important;
        }

        /*BUTTON FOCUS EFFECT*/
        #nextBtn:focus,
        #submitBtn:focus {
            box-shadow: 0 0 0 0.2rem rgba(30, 58, 95, 0.2) !important;
        }

        /*BUTTON ACTIVE EFFECT*/
        #nextBtn:active {
            background-color: #12263d !important;
        }

        #submitBtn:active {
            background-color: #0f5132 !important;
        }

    </style>

</head>

<body class="bg-light">

    <div class="container py-5">

        <div class="row justify-content-center">
            <div class="col-lg-11">

                <!-- Page Header -->
                <div class="mb-4">
                    <h3 class="fw-bold header">Applicant Registration</h3>
                    <p class="text-muted">
                        Enter your legal and personal details as shown on your identification documents.
                    </p>
                </div>

                <div class="card border-0 shadow-sm">

                    <div class="card-body p-4">

                            @if (session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif

                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <strong>Please check the following errors:</strong>

                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                        <form form id="registrationForm" action="{{ route('registration.store') }}" method="POST">
                            @csrf

                            <!-- Tab Navigation -->
                            <!-- Non-clickable registration step indicators -->
                            <ul class="nav nav-tabs registration-tabs mb-4" id="registrationTabs">
                                <li class="nav-item">
                                    <span class="nav-link active" aria-current="step">Personal Information</span>
                                </li>
                                <li class="nav-item">
                                    <span class="nav-link">Address & Contact</span>
                                </li>
                                <li class="nav-item">
                                    <span class="nav-link">Background</span>
                                </li>
                                <li class="nav-item">
                                    <span class="nav-link">Dependents</span>
                                </li>
                                <li class="nav-item">
                                    <span class="nav-link">Recommender</span>
                                </li>
                                <li class="nav-item">
                                    <span class="nav-link">Account Registration</span>
                                </li>
                            </ul>

                            <div class="tab-content">

                                <!-- PERSONAL INFORMATION -->

                                <div class="tab-pane fade show active" id="personal">

                                    <h5 class="fw-bold mb-3">Personal Information</h5>
                                    <p class="text-muted small">Basic information of the applicant.</p>

                                    <div class="row g-3">

                                        <div class="col-md-4">
                                            <label class="form-label">Family Name *</label>
                                            <input type="text" name="family_name"
                                                class="form-control" required>
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">First Name *</label>
                                            <input type="text" name="first_name"
                                                class="form-control" required>
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">Middle Name</label>
                                            <input type="text" name="middle_name"
                                                class="form-control">
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">Suffix</label>
                                            <select name="suffix" class="form-select">
                                                <option value="">Select</option>
                                                <option>Jr.</option>
                                                <option>Sr.</option>
                                                <option>II</option>
                                                <option>III</option>
                                                <option>IV</option>
                                            </select>
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">Gender *</label>
                                            <select name="gender" class="form-select" required>
                                                <option value="">Select Gender</option>
                                                <option>Male</option>
                                                <option>Female</option>
                                                <option>Other</option>
                                            </select>
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">Height (cm)</label>
                                            <input type="number" name="height"
                                                class="form-control" step="0.01">
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">Age</label>
                                            <input type="text" name="age"
                                                class="form-control">
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">Birth Date *</label>
                                            <input type="date" name="birth_date"
                                                class="form-control" required>
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">Place of Birth *</label>
                                            <input type="text" name="birth_place"
                                                class="form-control" required>
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">Marital Status *</label>
                                            <select name="marital_status" class="form-select" required>
                                                <option value="">Select</option>
                                                <option>Single</option>
                                                <option>Married</option>
                                                <option>Widowed</option>
                                                <option>Separated</option>
                                                <option>Annulled</option>
                                            </select>
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">Citizenship *</label>
                                            <input type="text" name="citizenship"
                                                class="form-control" required>
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">Religion</label>
                                            <input type="text" name="religion"
                                                class="form-control">
                                        </div>

                                    </div>
                                </div>

                                <!-- ADDRESS AND CONTACT -->

                                <div class="tab-pane fade" id="address">

                                    <h5 class="fw-bold mb-3">Address & Contact Information</h5>
                                    <p class="text-muted small">Provide your full residential address and contact information.</p>

                                    <h6 class="text-primary mt-3 mb-3">Residential Address</h6>

                                    <div class="row g-3">

                                        <div class="col-md-4">
                                            <label class="form-label">House No.</label>
                                            <input type="text" name="House No"
                                                class="form-control">
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">Street</label>
                                            <input type="text" name="Street"
                                                class="form-control">
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">Barangay *</label>
                                            <input type="text" name="barangay"
                                                class="form-control" required>
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">Town or Municipality *</label>
                                            <input type="text" name="municipality"
                                                class="form-control" required>
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">City *</label>
                                            <input type="text" name="city"
                                                class="form-control" required>
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">Province *</label>
                                            <input type="text" name="province"
                                                class="form-control" required>
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">Region</label>
                                            <input type="text" name="region"
                                                class="form-control">
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">ZIP Code</label>
                                            <input type="text" name="zip_code"
                                                class="form-control">
                                        </div>

                                    </div>

                                    <hr class="my-4">

                                    <h6 class="text-primary mb-3">Contact Details</h6>

                                    <div class="row g-3">

                                        <div class="col-md-4">
                                            <label class="form-label">Mobile Number *</label>
                                            <input type="tel" name="mobile_no"
                                                class="form-control" required>
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">Landline</label>
                                            <input type="tel" name="landline"
                                                class="form-control">
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">Email Address *</label>
                                            <input type="email" name="email"
                                                class="form-control" required>
                                        </div>

                                        <div class="col-md-12">
                                            <label class="form-label">Additional Address</label>
                                            <input type="text" name="address_line"
                                                class="form-control">
                                        </div>

                                    </div>
                                </div>

                                <!-- BACKGROUND -->

                                <div class="tab-pane fade" id="background">

                                    <h5 class="fw-bold mb-3">Background Information</h5>
                                    <p class="text-muted small">Provide identification numbers and education information requested.</p>

                                    <div class="row g-3">

                                        <div class="col-md-4">
                                            <label class="form-label">TIN Number</label>
                                            <input type="text" name="tin_no"
                                                class="form-control">
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">SSS / GSIS Number</label>
                                            <input type="text" name="sss_gsis_no"
                                                class="form-control">
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">Year Graduated From PMS/PNPA/Others *</label>
                                            <input type="number" name="year_graduated"
                                                class="form-control" required>
                                        </div>

                                        <div class="col-md-12">
                                            <label class="form-label">Institution (PMS/PNPA/Others) *</label>
                                            <input type="text" name="graduation_school"
                                                class="form-control" required>
                                        </div>

                                    </div>

                                </div>

                                <!-- DEPENDENTS -->

                                <div class="tab-pane fade" id="dependents">

                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div>
                                            <h5 class="fw-bold mb-1">Dependents Information</h5>
                                            <p class="text-muted small mb-0">Add each child or dependent, relationship, and date of birth.</p>
                                        </div>

                                        <button type="button" class="btn btn-outline-primary btn-sm"
                                            onclick="addDependent()">
                                            + Add Dependent
                                        </button>
                                    </div>

                                    <div id="dependentContainer">

                                        <div class="dependent-item border rounded p-3 mb-3">

                                            <div class="d-flex justify-content-between mb-3">
                                                <h6 class="fw-bold">Dependent 1</h6>
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-danger"
                                                    onclick="removeDependent(this)">
                                                    Remove
                                                </button>
                                            </div>

                                            <div class="row g-3">

                                                <div class="col-md-4">
                                                    <label class="form-label">Full Name</label>
                                                    <input type="text"
                                                        name="dependents[0][full_name]"
                                                        class="form-control">
                                                </div>

                                                <div class="col-md-4">
                                                    <label class="form-label">Relationship</label>
                                                    <select name="dependents[0][relationship]"
                                                        class="form-select">
                                                        <option value="">Select</option>
                                                        <option>Spouse</option>
                                                        <option>Son</option>
                                                        <option>Daughter</option>
                                                        <option>Father</option>
                                                        <option>Mother</option>
                                                        <option>Other</option>
                                                    </select>
                                                </div>

                                                <div class="col-md-4">
                                                    <label class="form-label">Birth Date</label>
                                                    <input type="date"
                                                        name="dependents[0][birth_date]"
                                                        class="form-control">
                                                </div>

                                            </div>
                                        </div>

                                    </div>

                                </div>

                                <!-- RECOMMENDER -->

                                <div class="tab-pane fade" id="recommender">

                                    <h5 class="fw-bold mb-3">Recommender Information</h5>
                                    <p class="text-muted small">Details of the regular CAAC member recommending the applicant.</p>

                                    <div class="row g-3">

                                        <div class="alert alert-info small">
                                            Regular CAAC Member Recommending the Applicant.
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">Last Name *</label>
                                            <input type="text" name="recommender_last_name"
                                                class="form-control" required>
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">First Name *</label>
                                            <input type="text" name="recommender_first_name"
                                                class="form-control" required>
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">Middle Name</label>
                                            <input type="text" name="recommender_middle_name"
                                                class="form-control">
                                        </div>

                                        <div class="col-md-12">
                                            <label class="form-label">Year Graduated From PMS</label>
                                            <input type="number" name="recommender_year_graduated"
                                                class="form-control">
                                        </div>

                                    </div>

                                    <hr class="my-4">

                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox"
                                            id="declaration" name="declaration" value="1" required>
                                        <label class="form-check-label" for="declaration">
                                            I hereby certify that the information provided in this registration form is true and correct to the best of my knowledge.
                                        </label>
                                    </div>

                                </div>

                                <!-- ACCOUNT REGISTRATION -->

                                <div class="tab-pane fade" id="account">

                                    <h5 class="fw-bold mb-3">Account Registration</h5>
                                    <p class="text-muted small">
                                        Create your login credentials. The email address will be used to access your CAAC System account.
                                    </p>

                                    <div class="row g-3">

                                        <div class="col-md-12">
                                            <label for="accountEmail" class="form-label">Email Address *</label>
                                            <input type="email" id="accountEmail" name="account_email"
                                                class="form-control" autocomplete="email" required>
                                            <div class="form-text">
                                                Please provide a valid and active email address.
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="password" class="form-label">Password *</label>

                                            <div class="input-group">
                                                <input type="password"
                                                    id="password"
                                                    name="password"
                                                    class="form-control"
                                                    autocomplete="new-password"
                                                    required>

                                                <button type="button"
                                                        class="btn btn-outline-secondary"
                                                        id="togglePassword"
                                                        aria-label="Show password">
                                                    <i class="bi bi-eye" id="passwordEyeIcon"></i>
                                                </button>
                                            </div>

                                            <div class="form-text mb-2">
                                                Your password must meet all the following requirements:
                                            </div>

                                            <ul class="list-unstyled small mb-0" id="passwordRequirements">
                                                <li id="passwordLength" class="text-danger">
                                                    <i class="bi bi-x-circle me-1"></i>
                                                    At least 8 characters
                                                </li>

                                                <li id="passwordUppercase" class="text-danger">
                                                    <i class="bi bi-x-circle me-1"></i>
                                                    At least one uppercase letter (A–Z)
                                                </li>

                                                <li id="passwordLowercase" class="text-danger">
                                                    <i class="bi bi-x-circle me-1"></i>
                                                    At least one lowercase letter (a–z)
                                                </li>

                                                <li id="passwordNumber" class="text-danger">
                                                    <i class="bi bi-x-circle me-1"></i>
                                                    At least one number (0–9)
                                                </li>

                                                <li id="passwordSpecial" class="text-danger">
                                                    <i class="bi bi-x-circle me-1"></i>
                                                    At least one special character (!@#$%^&amp;*)
                                                </li>
                                            </ul>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="passwordConfirmation" class="form-label">
                                                Confirm Password *
                                            </label>

                                            <div class="input-group">
                                                <input type="password"
                                                    id="passwordConfirmation"
                                                    name="password_confirmation"
                                                    class="form-control"
                                                    autocomplete="new-password"
                                                    required>

                                                <button type="button"
                                                        class="btn btn-outline-secondary"
                                                        id="togglePasswordConfirmation"
                                                        aria-label="Show confirmation password">
                                                    <i class="bi bi-eye" id="confirmationEyeIcon"></i>
                                                </button>
                                            </div>

                                            <div id="passwordMatchMessage" class="form-text">
                                                Please re-enter your password.
                                            </div>
                                        </div>

                                    </div>

                                </div>

                            </div>

                            <!-- Form Navigation -->
                            <hr class="my-4">

                            <div class="d-flex justify-content-between">

                                <button type="button" id="prevBtn"
                                    class="btn btn-outline-secondary" disabled>
                                    Previous
                                </button>

                                <button type="button" id="nextBtn"
                                    class="btn btn-primary">
                                    Save & Continue
                                </button>

                                <button type="submit" id="submitBtn"
                                    class="btn btn-success d-none">
                                    Submit Registration
                                </button>

                            </div>

                        </form>

                    </div>
                </div>

                <p class="text-center text-muted small mt-3">
                    CAAC System | Applicant Registration
                </p>

            </div>
        </div>
    </div>

    <!-- Registration Step Navigation -->
   <script>
        document.addEventListener('DOMContentLoaded', function () {

            // =========================================================
            // REGISTRATION STEP NAVIGATION
            // =========================================================

            const tabIndicators = Array.from(
                document.querySelectorAll('#registrationTabs .nav-link')
            );

            const tabPanes = Array.from(
                document.querySelectorAll('.tab-content .tab-pane')
            );

            const prevBtn = document.getElementById('prevBtn');
            const nextBtn = document.getElementById('nextBtn');
            const submitBtn = document.getElementById('submitBtn');

            const registrationForm = document.getElementById('registrationForm');

            let currentStep = 0;

            function showStep(index) {
                currentStep = index;

                // Update the non-clickable step indicators.
                tabIndicators.forEach((indicator, i) => {
                    indicator.classList.toggle('active', i === index);
                    indicator.classList.toggle('completed', i < index);

                    if (i === index) {
                        indicator.setAttribute('aria-current', 'step');
                    } else {
                        indicator.removeAttribute('aria-current');
                    }
                });

                // Show only the selected form section.
                tabPanes.forEach((pane, i) => {
                    pane.classList.toggle('show', i === index);
                    pane.classList.toggle('active', i === index);
                });

                // Show the appropriate navigation buttons.
                prevBtn.disabled = index === 0;

                nextBtn.classList.toggle(
                    'd-none',
                    index === tabPanes.length - 1
                );

                submitBtn.classList.toggle(
                    'd-none',
                    index !== tabPanes.length - 1
                );

                // Bring the registration tabs into view.
                document.getElementById('registrationTabs').scrollIntoView({
                    behavior: 'smooth',
                    block: 'nearest'
                });
            }


            // =========================================================
            // PASSWORD VALIDATION
            // =========================================================

            const password = document.getElementById('password');

            const passwordConfirmation = document.getElementById(
                'passwordConfirmation'
            );

            const passwordRequirements = {
                length: document.getElementById('passwordLength'),
                uppercase: document.getElementById('passwordUppercase'),
                lowercase: document.getElementById('passwordLowercase'),
                number: document.getElementById('passwordNumber'),
                special: document.getElementById('passwordSpecial')
            };

            const passwordMatchMessage = document.getElementById(
                'passwordMatchMessage'
            );


            // Update checklist color and icon.
            function updateRequirement(element, isValid) {

                if (!element) return;

                element.classList.toggle('text-success', isValid);
                element.classList.toggle('text-danger', !isValid);

                const icon = element.querySelector('i');

                if (icon) {
                    icon.className = isValid
                        ? 'bi bi-check-circle me-1'
                        : 'bi bi-x-circle me-1';
                }
            }


            // Validate password complexity requirements.
            function validatePassword() {

                if (!password) return true;

                const value = password.value;

                const checks = {
                    length: value.length >= 8,
                    uppercase: /[A-Z]/.test(value),
                    lowercase: /[a-z]/.test(value),
                    number: /[0-9]/.test(value),
                    special: /[^\p{L}\p{N}\s]/u.test(value)
                };

                // Update the checklist.
                updateRequirement(
                    passwordRequirements.length,
                    checks.length
                );

                updateRequirement(
                    passwordRequirements.uppercase,
                    checks.uppercase
                );

                updateRequirement(
                    passwordRequirements.lowercase,
                    checks.lowercase
                );

                updateRequirement(
                    passwordRequirements.number,
                    checks.number
                );

                updateRequirement(
                    passwordRequirements.special,
                    checks.special
                );

                const passwordIsValid = Object.values(checks).every(Boolean);

                // Show a custom validation message only when a password
                // has been entered but doesn't meet the requirements.
                password.setCustomValidity(
                    value.length === 0
                        ? ''
                        : passwordIsValid
                            ? ''
                            : 'Password does not meet all requirements.'
                );

                // Also validate confirmation whenever the password changes.
                validatePasswordConfirmation();

                return passwordIsValid;
            }


            // Validate password confirmation.
            function validatePasswordConfirmation() {

                if (!password || !passwordConfirmation) return true;

                const passwordValue = password.value;
                const confirmationValue = passwordConfirmation.value;

                // If confirmation is blank, allow the required rule
                // to handle it instead of showing a mismatch message.
                if (confirmationValue.length === 0) {

                    passwordConfirmation.setCustomValidity('');

                    if (passwordMatchMessage) {
                        passwordMatchMessage.textContent =
                            'Please re-enter your password.';

                        passwordMatchMessage.className = 'form-text';
                    }

                    return false;
                }

                const matches = passwordValue === confirmationValue;

                passwordConfirmation.setCustomValidity(
                    matches ? '' : 'The passwords do not match.'
                );

                if (passwordMatchMessage) {

                    passwordMatchMessage.textContent = matches
                        ? 'Passwords match.'
                        : 'Passwords do not match.';

                    passwordMatchMessage.className = matches
                        ? 'form-text text-success'
                        : 'form-text text-danger';
                }

                return matches;
            }


            // Listen for password changes.
            if (password) {
                password.addEventListener('input', validatePassword);
            }

            if (passwordConfirmation) {
                passwordConfirmation.addEventListener(
                    'input',
                    validatePasswordConfirmation
                );
            }


            // =========================================================
            // SHOW / HIDE PASSWORD
            // =========================================================

            function setupPasswordToggle(buttonId, inputId, iconId) {

                const button = document.getElementById(buttonId);
                const input = document.getElementById(inputId);
                const icon = document.getElementById(iconId);

                if (!button || !input || !icon) return;

                button.addEventListener('click', function () {

                    const isPassword = input.type === 'password';

                    input.type = isPassword ? 'text' : 'password';

                    icon.className = isPassword
                        ? 'bi bi-eye-slash'
                        : 'bi bi-eye';

                    button.setAttribute(
                        'aria-label',
                        isPassword ? 'Hide password' : 'Show password'
                    );
                });
            }


            setupPasswordToggle(
                'togglePassword',
                'password',
                'passwordEyeIcon'
            );

            setupPasswordToggle(
                'togglePasswordConfirmation',
                'passwordConfirmation',
                'confirmationEyeIcon'
            );


            // =========================================================
            // CURRENT STEP VALIDATION
            // =========================================================

            function validateCurrentStep() {

                // Always refresh password validation before checking fields.
                validatePassword();
                validatePasswordConfirmation();

                const activePane = tabPanes[currentStep];

                const fields = activePane.querySelectorAll(
                    'input:not([type="hidden"]), select, textarea'
                );

                for (const field of fields) {

                    if (!field.checkValidity()) {

                        field.reportValidity();
                        field.focus();

                        return false;
                    }
                }

                return true;
            }


            // =========================================================
            // SAVE & CONTINUE
            // =========================================================

            nextBtn.addEventListener('click', function () {

                if (!validateCurrentStep()) {
                    return;
                }

                if (currentStep < tabPanes.length - 1) {
                    showStep(currentStep + 1);
                }
            });


            // =========================================================
            // PREVIOUS BUTTON
            // =========================================================

            prevBtn.addEventListener('click', function () {

                if (currentStep > 0) {
                    showStep(currentStep - 1);
                }
            });


            // =========================================================
            // FINAL FORM SUBMISSION
            // =========================================================

            registrationForm.addEventListener('submit', function (event) {

                if (!validateCurrentStep()) {
                    event.preventDefault();
                }

            });


            // Initialize the first step.
            showStep(0);


        });


        // =============================================================
        // ADD DEPENDENT
        // =============================================================

        let dependentCount = 1;

        function addDependent() {

            const container = document.getElementById('dependentContainer');

            const html = `
                <div class="dependent-item border rounded p-3 mb-3">

                    <div class="d-flex justify-content-between mb-3">
                        <h6 class="fw-bold">Dependent ${dependentCount + 1}</h6>

                        <button type="button"
                            class="btn btn-sm btn-outline-danger"
                            onclick="removeDependent(this)">
                            Remove
                        </button>
                    </div>

                    <div class="row g-3">

                        <div class="col-md-4">
                            <label class="form-label">Full Name</label>

                            <input type="text"
                                name="dependents[${dependentCount}][full_name]"
                                class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Relationship</label>

                            <select name="dependents[${dependentCount}][relationship]"
                                class="form-select">

                                <option value="">Select</option>
                                <option>Spouse</option>
                                <option>Son</option>
                                <option>Daughter</option>
                                <option>Father</option>
                                <option>Mother</option>
                                <option>Other</option>

                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Birth Date</label>

                            <input type="date"
                                name="dependents[${dependentCount}][birth_date]"
                                class="form-control">
                        </div>

                    </div>
                </div>
            `;

            container.insertAdjacentHTML('beforeend', html);

            dependentCount++;
        }


        // =============================================================
        // REMOVE DEPENDENT
        // =============================================================

        function removeDependent(button) {

            button.closest('.dependent-item').remove();

        }
</script>

</body>
</html>