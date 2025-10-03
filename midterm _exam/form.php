<?php
session_start();

$lastname = "";
$firstname = "";
$middlename = "";
$gender = "";
$civilstatus = "";
$dateofbirth = "";
$placeofbirth = "";
$nationality = "";
$religion = "";
$contactno = "";
$email = "";
$street = "";
$barangay = "";
$city = "";
$province = "";
$error_messages = [];

if (!isset($_SESSION['students'])) {
    $_SESSION['students'] = [];
}

if (isset($_REQUEST['btnSubmit'])) {
    $lastname = $_REQUEST['lname'];
    $firstname = $_REQUEST['fname'];
    $middlename = $_REQUEST['mname'];
    $gender = $_REQUEST['gender'];
    $civilstatus = $_REQUEST['civilstatus'];
    $dateofbirth = $_REQUEST['dateofbirth'];
    $placeofbirth = $_REQUEST['placeofbirth'];
    $nationality = $_REQUEST['nationality'];
    $religion = $_REQUEST['religion'];
    $contactno = $_REQUEST['contactno'];
    $email = $_REQUEST['email'];
    $street = $_REQUEST['street'];
    $barangay = $_REQUEST['barangay'];
    $city = $_REQUEST['city'];
    $province = $_REQUEST['Province'];

    if (empty($lastname)) {
        $error_messages["lname"] = "Last name is required.";
    }
    if (empty($firstname)) {
        $error_messages["fname"] = "First name is required.";
    }
    if (empty($dateofbirth)) {
        $error_messages["dateofbirth"] = "Date of birth is required.";
    }

    if (empty($error_messages)) {
        array_push($_SESSION['students'], [
            'lname' => $lastname,
            'fname' => $firstname,
            'mname' => $middlename,
            'gender' => $gender,
            'civilstatus' => $civilstatus,
            'dateofbirth' => $dateofbirth,
            'placeofbirth' => $placeofbirth,
            'nationality' => $nationality,
            'religion' => $religion,
            'contactno' => $contactno,
            'email' => $email,
            'street' => $street,
            'barangay' => $barangay,
            'city' => $city,
            'Province' => $province,
            
        ]);
        header("Location: students.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="shortcut icon"
        href="https://dct.edu.ph/wp-content/themes/wp-bootstrap-creative-agency/img/dctLogo.png"
        type="image/x-icon" />
    <title>Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="students.php">
                <img src="https://dct.edu.ph/wp-content/themes/wp-bootstrap-creative-agency/img/dctLogo.png" alt="DCT"
                    width="40" height="40" /> {Group No. 6}
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" aria-current="page" href="students.php">Students</a></li>
                    <li class="nav-item"><a class="nav-link" href="attendance.php">Attendance</a></li>
                    <li class="nav-item"><a class="nav-link active" href="form.php">Form</a></li>
                </ul>
                <form class="d-flex" role="search">
                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" />
                    <button class="btn btn-outline-success" type="submit">Search</button>
                </form>
            </div>
        </div>
    </nav>
    <div class="container p-3 shadow-lg">
        <h1 class="text-center">Add Student Form</h1>
        <form action="form.php" method="post" class="was-validated">
            <div class="row">
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="lname" class="form-label">Last Name</label>
                            <input type="text" name="lname" id="lname" class="form-control"
                                placeholder="ex. Dela Cruz" value="<?php echo htmlspecialchars($lastname); ?>" required />
                            <div class="valid-feedback">Valid</div>
                            <div class="invalid-feedback">
                                <?php echo isset($error_messages['lname']) ? $error_messages['lname'] : 'Last Name is Required!'; ?>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="fname" class="form-label">First Name</label>
                            <input type="text" name="fname" id="fname" class="form-control" placeholder="ex. Juan"
                                value="<?php echo htmlspecialchars($firstname); ?>" required />
                            <div class="valid-feedback">Valid</div>
                            <div class="invalid-feedback">
                                <?php echo isset($error_messages['fname']) ? $error_messages['fname'] : 'First Name is Required!'; ?>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="mname" class="form-label">Middle Name</label>
                            <input type="text" name="mname" id="mname" class="form-control" placeholder="ex. Cruz"
                                value="<?php echo htmlspecialchars($middlename); ?>" />
                            <div class="valid-feedback">Optional</div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Gender</label>
                            <div class="form-check">
                                <input type="radio" name="gender" id="male" value="Male" class="form-check-input"
                                    <?php echo ($gender === 'male' || $gender === '') ? 'checked' : ''; ?> />
                                <label for="male" class="form-label">Male</label>
                            </div>
                            <div class="form-check">
                                <input type="radio" name="gender" id="female" value="Female" class="form-check-input"
                                    <?php echo ($gender === 'female') ? 'checked' : ''; ?> />
                                <label for="female" class="form-label">Female</label>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="civilstatus" class="form-label">Civil Status</label>
                            <select name="civilstatus" id="civilstatus" class="form-select" required>
                                <?php
                                $options = ["Single", "Married", "Divorced", "Separated", "Widowed"];
                                foreach ($options as $opt) {
                                    $selected = ($civilstatus === $opt) ? 'selected' : '';
                                    echo "<option value='{$opt}' {$selected}>{$opt}</option>";
                                }
                                ?>
                            </select>
                            <div class="valid-feedback">Valid</div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="dateofbirth" class="form-label">Date of Birth</label>
                            <input type="date" name="dateofbirth" id="dateofbirth" class="form-control"
                                value="<?php echo htmlspecialchars($dateofbirth); ?>" required />
                            <div class="valid-feedback">Valid</div>
                            <div class="invalid-feedback">
                                <?php echo isset($error_messages['dateofbirth']) ? $error_messages['dateofbirth'] : 'Date of Birth is Required!'; ?>
                            </div>
                        </div>
                        <div class="col-md-8 mb-3">
                            <label for="placeofbirth" class="form-label">Place of Birth</label>
                            <input type="text" name="placeofbirth" id="placeofbirth" class="form-control"
                                placeholder="ex. Tarlac City" value="<?php echo htmlspecialchars($placeofbirth); ?>" required />
                            <div class="valid-feedback">Valid</div>
                            <div class="invalid-feedback">Place of Birth is Required!</div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="nationality" class="form-label">Nationality</label>
                            <input type="text" name="nationality" id="nationality" class="form-control"
                                placeholder="ex. Filipino" value="<?php echo htmlspecialchars($nationality); ?>" required />
                            <div class="valid-feedback">Valid</div>
                            <div class="invalid-feedback">Nationality is Required!</div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="religion" class="form-label">Religion</label>
                            <input list="religions" name="religion" id="religion" class="form-control"
                                placeholder="ex. Roman Catholic" value="<?php echo htmlspecialchars($religion); ?>" required />
                            <datalist id="religions">
                                <option value="Roman Catholic"></option>
                                <option value="INC"></option>
                                <option value="Islam"></option>
                                <option value="Others"></option>
                            </datalist>
                            <div class="valid-feedback">Valid</div>
                            <div class="invalid-feedback">Religion is Required!</div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="contactno" class="form-label">Contact No.</label>
                            <input type="tel" name="contactno" id="contactno" pattern="09[0-9]{9}" class="form-control"
                                placeholder="09XXXXXXXX" value="<?php echo htmlspecialchars($contactno); ?>" required />
                            <div class="valid-feedback">Valid</div>
                            <div class="invalid-feedback">Contact No. is Required! | Invalid Pattern</div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email" class="form-control"
                                placeholder="ex. JuanD@gmail.com" value="<?php echo htmlspecialchars($email); ?>" required />
                            <div class="valid-feedback">Valid</div>
                            <div class="invalid-feedback">Email is Required! | Invalid Pattern</div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="street" class="form-label">Street</label>
                            <input type="text" name="street" id="street" class="form-control" placeholder="ex. 85th Subd."
                                value="<?php echo htmlspecialchars($street); ?>" required />
                            <div class="valid-feedback">Valid</div>
                            <div class="invalid-feedback">Street is Required!</div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="barangay" class="form-label">Barangay</label>
                            <input type="text" name="barangay" id="barangay" class="form-control" placeholder="ex. Sto. Rosario"
                                value="<?php echo htmlspecialchars($barangay); ?>" required />
                            <div class="valid-feedback">Valid</div>
                            <div class="invalid-feedback">Barangay is Required!</div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="city" class="form-label">City</label>
                            <input type="text" name="city" id="city" class="form-control" placeholder="ex. Capas"
                                value="<?php echo htmlspecialchars($city); ?>" required />
                            <div class="valid-feedback">Valid</div>
                            <div class="invalid-feedback">City is Required!</div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="Province" class="form-label">Province</label>
                            <input type="text" name="Province" id="Province" class="form-control" placeholder="ex. Tarlac"
                                value="<?php echo htmlspecialchars($province); ?>" required />
                            <div class="valid-feedback">Valid</div>
                            <div class="invalid-feedback">Province is Required!</div>
                        </div>
                    </div>
                    <input type="submit" name="btnSubmit" value="Add Student" class="btn btn-success btn-lg" />
                </div>
            </div>
        </form>
    </div>
</body>

</html>
