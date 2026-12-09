
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CAAC Registration</title>

    @vite(['resources/js/app.js'])

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --caac-green: #06452B;
            --caac-dark: #03351F;
            --caac-leaf: #145C38;
            --caac-gold: #D5A52C;
            --caac-cream: #F7F3E5;
            --caac-muted: #738276;
        }

        * {
            box-sizing: border-box;
        }

        body {
            background-color: var(--caac-cream) !important;
            font-family: Arial, sans-serif;
            min-height: 100vh;
            margin: 0;
            color: #333;
        }

        /* MAIN CONTAINER */
        .container {
            max-width: 1100px;
        }

        /* PAGE HEADER */
        .header {
            color: var(--caac-green);
            font-size: 25px;
            font-weight: 700;
        }

        /* MAIN REGISTRATION CARD */
        .card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08) !important;
        }

        .card-body {
            padding: 35px !important;
        }

        /* REGISTRATION TABS */
        .registration-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            border-bottom: 1px solid #e5e9e5;
            padding-bottom: 12px;
        }

        .registration-tabs .nav-item {
            flex: 1 1 auto;
        }

        .registration-tabs .nav-link {
            display: block;
            width: 100%;
            height: 100%;
            text-align: center;
            color: var(--caac-green);
            background: #f3f6f2;
            border: 1px solid #dce3dc;
            border-radius: 6px;
            padding: 10px 12px;
            font-size: 12px;
            font-weight: 600;
            cursor: default;
            pointer-events: none;
            white-space: normal;
            transition: all 0.2s ease;
        }

        .registration-tabs .nav-link.active {
            color: #fff;
            background: var(--caac-green);
            border-color: var(--caac-green);
        }

        .registration-tabs .nav-link.completed {
            color: #fff;
            background: var(--caac-leaf);
            border-color: var(--caac-leaf);
        }

        /* FORM SECTION HEADINGS */
        .tab-pane h5 {
            color: var(--caac-green);
            font-size: 18px;
            font-weight: 700;
        }

        .tab-pane h6 {
            color: var(--caac-green) !important;
            font-size: 14px;
            font-weight: 600;
        }

        .tab-pane p {
            color: var(--caac-muted);
        }

        /* FORM LABELS */
        .form-label {
            color: var(--caac-dark);
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        /* INPUT FIELDS */
        .form-control,
        .form-select {
            min-height: 42px;
            padding: 10px 12px;
            border: 1px solid #dce3dc;
            border-radius: 6px;
            font-size: 13px;
            color: #333;
        }

        .form-control::placeholder {
            color: #a0aaa2;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--caac-leaf);
            box-shadow: 0 0 0 0.2rem rgba(6, 69, 43, 0.1);
        }

        textarea.form-control {
            resize: vertical;
        }

        .form-text {
            color: var(--caac-muted);
            font-size: 11px;
        }

        .form-check-input:checked {
            background-color: var(--caac-green);
            border-color: var(--caac-green);
        }

        /* DEPENDENT CARDS */
        .dependent-item {
            background: #fafcf9;
            border-color: #dce3dc !important;
            border-radius: 8px !important;
        }

        .dependent-item h6 {
            color: var(--caac-green);
        }

        /* ADD DEPENDENT BUTTON */
        .btn-outline-primary {
            color: var(--caac-green);
            border-color: var(--caac-green);
        }

        .btn-outline-primary:hover {
            color: #fff;
            background: var(--caac-green);
            border-color: var(--caac-green);
        }

        /* REMOVE DEPENDENT BUTTON */
        .btn-outline-danger {
            border-radius: 5px;
        }

        /* INFORMATION ALERTS */
        .alert-info {
            background: #f1f6f1;
            color: var(--caac-green);
            border: 1px solid #dce8dc;
        }

        .alert-success,
        .alert-danger {
            border-radius: 6px;
        }

        /* PASSWORD CHECKLIST */
        #passwordRequirements li {
            font-size: 12px;
            margin-bottom: 4px;
        }

        .text-success {
            color: var(--caac-leaf) !important;
        }

        /* PASSWORD TOGGLE */
        .input-group .btn-outline-secondary {
            color: var(--caac-green);
            border-color: #dce3dc;
        }

        .input-group .btn-outline-secondary:hover {
            background: #f1f6f1;
            color: var(--caac-dark);
        }

        /* NAVIGATION BUTTONS */
        #prevBtn,
        #nextBtn,
        #submitBtn {
            min-width: 125px;
            padding: 10px 18px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        #prevBtn {
            background: #fff;
            color: var(--caac-green);
            border: 1px solid var(--caac-green);
        }

        #prevBtn:hover:not(:disabled) {
            background: #f1f6f1;
        }

        #prevBtn:disabled {
            opacity: 0.45;
        }

        #nextBtn,
        #submitBtn {
            background: var(--caac-green) !important;
            border: 1px solid var(--caac-green) !important;
            color: #fff !important;
        }

        #nextBtn:hover,
        #submitBtn:hover {
            background: var(--caac-dark) !important;
            border-color: var(--caac-dark) !important;
        }

        #nextBtn:focus,
        #submitBtn:focus,
        #prevBtn:focus {
            box-shadow: 0 0 0 0.2rem rgba(6, 69, 43, 0.15) !important;
        }

        /* FOOTER */
        .registration-footer {
            color: var(--caac-muted);
            font-size: 12px;
        }

        hr {
            border-color: #e5e9e5;
            opacity: 1;
        }

        /* MOBILE RESPONSIVE */
        @media (max-width: 768px) {
            body {
                padding: 15px 0;
            }

            .container {
                padding-left: 12px;
                padding-right: 12px;
            }

            .card-body {
                padding: 20px !important;
            }

            .header {
                font-size: 22px;
            }

            .registration-tabs {
                gap: 5px;
            }

            .registration-tabs .nav-item {
                flex: 1 1 30%;
            }

            .registration-tabs .nav-link {
                font-size: 11px;
                padding: 9px 6px;
            }
        }

        @media (max-width: 480px) {
            .registration-tabs .nav-item {
                flex: 1 1 45%;
            }

            #prevBtn,
            #nextBtn,
            #submitBtn {
                min-width: 105px;
                padding: 9px 12px;
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

    <div class="container py-5">

        <div class="row justify-content-center">
            <div class="col-lg-11">

                <!-- PAGE HEADER -->
                <div class="mb-4">
                    <h3 class="fw-bold header">Applicant Registration</h3>
                    <p class="text-muted">
                        Enter your legal and personal details as shown on your identification documents.
                    </p>
                </div>

                <div class="card border-0 shadow-sm">

                    <div class="card-body p-4">

                        <!-- SUCCESS MESSAGE -->
                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <!-- VALIDATION ERRORS -->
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

                        <form id="registrationForm"
                              action="{{ route('registration.store') }}"
                              method="POST">

                            @csrf

                            <!-- TAB NAVIGATION -->
                            <ul class="nav nav-tabs registration-tabs mb-4" id="registrationTabs">

                                <li class="nav-item">
                                    <span class="nav-link active" aria-current="step">
                                        Personal Information
                                    </span>
                                </li>

                                <li class="nav-item">
                                    <span class="nav-link">
                                        Address & Contact
                                    </span>
                                </li>

                                <li class="nav-item">
                                    <span class="nav-link">
                                        Background
                                    </span>
                                </li>

                                <li class="nav-item">
                                    <span class="nav-link">
                                        Dependents
                                    </span>
                                </li>

                                <li class="nav-item">
                                    <span class="nav-link">
                                        Recommender
                                    </span>
                                </li>

                                <li class="nav-item">
                                    <span class="nav-link">
                                        Account Registration
                                    </span>
                                </li>

                            </ul>

                            <div class="tab-content">

                                <!-- ================================= -->
                                <!-- PERSONAL INFORMATION -->
                                <!-- ================================= -->

                                <div class="tab-pane fade show active" id="personal">

                                    <h5 class="fw-bold mb-3">Personal Information</h5>

                                    <p class="text-muted small">
                                        Basic information of the applicant.
                                    </p>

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

                                <!-- ================================= -->
                                <!-- ADDRESS AND CONTACT -->
                                <!-- ================================= -->

                                <div class="tab-pane fade" id="address">

                                    <h5 class="fw-bold mb-3">
                                        Address & Contact Information
                                    </h5>

                                    <p class="text-muted small">
                                        Provide your full residential address and contact information.
                                    </p>

                                    <h6 class="mt-3 mb-3">
                                        Residential Address
                                    </h6>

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

                                    <h6 class="mb-3">Contact Details</h6>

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

                                <!-- ================================= -->
                                <!-- BACKGROUND -->
                                <!-- ================================= -->

                                <div class="tab-pane fade" id="background">

                                    <h5 class="fw-bold mb-3">Background Information</h5>

                                    <p class="text-muted small">
                                        Provide identification numbers and education information requested.
                                    </p>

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
                                            <label class="form-label">
                                                Year Graduated From PMS/PNPA/Others *
                                            </label>
                                            <input type="number" name="year_graduated"
                                                class="form-control" required>
                                        </div>

                                        <div class="col-md-12">
                                            <label class="form-label">
                                                Institution (PMS/PNPA/Others) *
                                            </label>
                                            <input type="text" name="graduation_school"
                                                class="form-control" required>
                                        </div>

                                    </div>

                                </div>

                                <!-- ================================= -->
                                <!-- DEPENDENTS -->
                                <!-- ================================= -->

                                <div class="tab-pane fade" id="dependents">

                                    <div class="d-flex justify-content-between align-items-center mb-3">

                                        <div>
                                            <h5 class="fw-bold mb-1">
                                                Dependents Information
                                            </h5>

                                            <p class="text-muted small mb-0">
                                                Add each child or dependent, relationship, and date of birth.
                                            </p>
                                        </div>

                                        <button type="button"
                                            class="btn btn-outline-primary btn-sm"
                                            onclick="addDependent()">
                                            <i class="bi bi-plus-lg me-1"></i>
                                            Add Dependent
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

                                <!-- ================================= -->
                                <!-- RECOMMENDER -->
                                <!-- ================================= -->

                                <div class="tab-pane fade" id="recommender">

                                    <h5 class="fw-bold mb-3">Recommender Information</h5>

                                    <p class="text-muted small">
                                        Details of the regular CAAC member recommending the applicant.
                                    </p>

                                    <div class="row g-3">

                                        <div class="alert alert-info small">
                                            <i class="bi bi-info-circle me-1"></i>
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

                                        <input class="form-check-input"
                                            type="checkbox"
                                            id="declaration"
                                            name="declaration"
                                            value="1"
                                            required>

                                        <label class="form-check-label" for="declaration">
                                            I hereby certify that the information provided in this registration form is true and correct to the best of my knowledge.
                                        </label>

                                    </div>

                                </div>

                                <!-- ================================= -->
                                <!-- ACCOUNT REGISTRATION -->
                                <!-- ================================= -->

                                <div class="tab-pane fade" id="account">

                                    <h5 class="fw-bold mb-3">Account Registration</h5>

                                    <p class="text-muted small">
                                        Create your login credentials. The email address will be used to access your CAAC System account.
                                    </p>

                                    <div class="row g-3">

                                        <div class="col-md-12">

                                            <label for="accountEmail" class="form-label">
                                                Email Address *
                                            </label>

                                            <input type="email"
                                                id="accountEmail"
                                                name="account_email"
                                                class="form-control"
                                                autocomplete="email"
                                                required>

                                            <div class="form-text">
                                                Please provide a valid and active email address.
                                            </div>

                                        </div>

                                        <div class="col-md-6">

                                            <label for="password" class="form-label">
                                                Password *
                                            </label>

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

                                            <ul class="list-unstyled small mb-0"
                                                id="passwordRequirements">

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

                            <!-- FORM NAVIGATION -->
                            <hr class="my-4">

                            <div class="d-flex justify-content-between">

                                <button type="button" id="prevBtn" disabled>
                                    <i class="bi bi-arrow-left me-1"></i>
                                    Previous
                                </button>

                                <button type="button" id="nextBtn">
                                    Save & Continue
                                    <i class="bi bi-arrow-right ms-1"></i>
                                </button>

                                <button type="submit" id="submitBtn" class="d-none">
                                    Submit Registration
                                    <i class="bi bi-check-circle ms-1"></i>
                                </button>

                            </div>

                        </form>

                    </div>
                </div>

                <!-- FOOTER -->
                <p class="text-center registration-footer mt-3">
                    © {{ date('Y') }} CAAC System. All rights reserved.
                </p>

            </div>
        </div>
    </div>


    <!-- ============================================= -->
    <!-- REGISTRATION JAVASCRIPT -->
    <!-- ============================================= -->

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

                // Update step indicators.
                tabIndicators.forEach((indicator, i) => {

                    indicator.classList.toggle('active', i === index);
                    indicator.classList.toggle('completed', i < index);

                    if (i === index) {
                        indicator.setAttribute('aria-current', 'step');
                    } else {
                        indicator.removeAttribute('aria-current');
                    }

                });

                // Show selected form section.
                tabPanes.forEach((pane, i) => {

                    pane.classList.toggle('show', i === index);
                    pane.classList.toggle('active', i === index);

                });

                // Update navigation buttons.
                prevBtn.disabled = index === 0;

                nextBtn.classList.toggle(
                    'd-none',
                    index === tabPanes.length - 1
                );

                submitBtn.classList.toggle(
                    'd-none',
                    index !== tabPanes.length - 1
                );

                // Scroll registration tabs into view.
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

                password.setCustomValidity(
                    value.length === 0
                        ? ''
                        : passwordIsValid
                            ? ''
                            : 'Password does not meet all requirements.'
                );

                validatePasswordConfirmation();

                return passwordIsValid;

            }


            function validatePasswordConfirmation() {

                if (!password || !passwordConfirmation) return true;

                const passwordValue = password.value;
                const confirmationValue = passwordConfirmation.value;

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


            // Initialize first step.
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
