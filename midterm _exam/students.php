<?php
session_start();

if (!isset($_SESSION['students'])) {
    $_SESSION['students'] = [];
}

if (isset($_REQUEST['btnDelete'])) {
    unset($_SESSION['students'][$_REQUEST['btnDelete']]);
    $_SESSION['students'] = array_values($_SESSION['students']);
    header('Location: students.php');
    exit;
}

$students = $_SESSION['students'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <link rel="shortcut icon" href="https://dct.edu.ph/wp-content/themes/wp-bootstrap-agency/img/dctLogo.png" type="image/x-icon"/>
    <title>Students</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="students.php">
                <img src="https://dct.edu.ph/wp-content/themes/wp-bootstrap-creative-agency/img/dctLogo.png" alt="DCT"
                    width="40" height="40" /> {Group No. 6}
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                    aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link active" href="students.php">Students</a></li>
                    <li class="nav-item"><a class="nav-link" href="attendance.php">Attendance</a></li>
                    <li class="nav-item"><a class="nav-link" href="form.php">Form</a></li>
                </ul>
                <form class="d-flex" role="search">
                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
                    <button class="btn btn-outline-success" type="submit">Search</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container p-3 shadow-lg">
        <div class="row">
            <div class="col-md-4">
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <div class="card bg-primary bg-gradient text-white">
                            <div class="card-body">
                                <h5 class="card-title"><?= count($students) ?></h5>
                                <p class="card-text">Total Students</p>
                                <a href="form.php" class="btn btn-outline-light">Add Student</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 mb-3">
                        <div class="card bg-success bg-gradient text-white">
                            <div class="card-body">
                                <?php
                                $presentCount = 0;
                                foreach ($students as $s) {
                                    if (($s['attendance'] ?? '') === 'Present') $presentCount++;
                                }
                                ?>
                                <h5 class="card-title"><?= $presentCount ?></h5>
                                <p class="card-text">Total Present</p>
                                <a href="attendance.php" class="btn btn-outline-light">See More...</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 mb-3">
                        <div class="card bg-danger bg-gradient text-white">
                            <div class="card-body">
                                <?php
                                $absentCount = 0;
                                foreach ($students as $s) {
                                    if (($s['attendance'] ?? '') === 'Absent') $absentCount++;
                                }
                                ?>
                                <h5 class="card-title"><?= $absentCount ?></h5>
                                <p class="card-text">Total Absent</p>
                                <a href="attendance.php" class="btn btn-outline-light">See More...</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="table-responsive rounded pb-0">
                    <table class="table table-bordered table-hover table-sm text-nowrap">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Student No</th>
                                <th>Name</th>
                                <th>Status</th>
                                <th>Gender</th>
                                <th>Civil Status</th>
                                <th>Nationality</th>
                                <th>Date of Birth</th>
                                <th>Place of Birth</th>
                                <th>Address</th>
                                <th>Religion</th>
                                <th>Contact No</th>
                                <th>Email</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($students)): ?>
                            <tr><td colspan="14" class="text-center">No Data!</td></tr>
                        <?php else: ?>
                            <?php foreach ($students as $idx => $student): ?>
                                <tr>
                                    <td><?= $idx + 1 ?></td>
                                    <td>STU2025<?= str_pad($idx + 1, 2, '0', STR_PAD_LEFT) ?></td>
                                    <td><?= htmlspecialchars($student['fname'] . ' ' . $student['mname'] . ' ' . $student['lname']) ?></td>
                                    <td>
                                        <?php if (!empty($student['attendance'])): ?>
                                            <?php if ($student['attendance'] === 'Present'): ?>
                                                <span class="badge bg-success">Present</span>
                                            <?php elseif ($student['attendance'] === 'Absent'): ?>
                                                <span class="badge bg-danger">Absent</span>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($student['gender']) ?></td>
                                    <td><?= htmlspecialchars($student['civilstatus']) ?></td>
                                    <td><?= htmlspecialchars($student['nationality']) ?></td>
                                    <td><?= date('F j, Y', strtotime($student['dateofbirth'])) ?></td>
                                    <td><?= htmlspecialchars($student['placeofbirth']) ?></td>
                                    <td><?= htmlspecialchars($student['street'] . ', ' . $student['barangay'] . ', ' . $student['city'] . ', ' . $student['Province']) ?></td>
                                    <td><?= htmlspecialchars($student['religion']) ?></td>
                                    <td><?= htmlspecialchars($student['contactno']) ?></td>
                                    <td><?= htmlspecialchars($student['email']) ?></td>
                                    <td>
                                        <form method="post" action="students.php" onsubmit="return confirm('Are you sure you want to delete this student?')">
                                            <button name="btnDelete" value="<?= $idx ?>" type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <hr/>

        <h1 class="text-center">Departments</h1>
        <div id="carouselExampleCaptions" class="carousel carousel-dark slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="3" aria-label="Slide 4"></button>
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="4" aria-label="Slide 5"></button>
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="5" aria-label="Slide 6"></button>
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="6" aria-label="Slide 7"></button>
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="7" aria-label="Slide 8"></button>
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="8" aria-label="Slide 9"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="https://dct.edu.ph/wp-content/uploads/2024/11/GS-Logo-150x150.png" class="d-block w-50 mx-auto" alt="GS Department">
                    <div class="carousel-caption">
                        <h5>Elementary Department</h5>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="https://dct.edu.ph/wp-content/uploads/2024/11/JHS-Logo-300x300.png" class="d-block w-50 mx-auto" alt="Junior High School" >
                    <div class="carousel-caption">
                        <h5>Junior High School</h5>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="https://dct.edu.ph/wp-content/uploads/2024/11/SHS-Logo-300x300.png" class="d-block w-50 mx-auto" alt="Senior High School" >
                    <div class="carousel-caption">
                        <h5>Senior High School</h5>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="https://dct.edu.ph/wp-content/uploads/2024/11/CLA-Logo-300x300.png" class="d-block w-50 mx-auto" alt="College of Liberal Arts" >
                    <div class="carousel-caption">
                        <h5>College of Liberal Arts</h5>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="https://dct.edu.ph/wp-content/uploads/2024/11/CED-Logo-300x300.png" class="d-block w-50 mx-auto" alt="College of Education" >
                    <div class="carousel-caption">
                        <h5>College of Education</h5>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="https://dct.edu.ph/wp-content/uploads/2024/11/CHM-Logo-300x300.png" class="d-block w-50 mx-auto" alt="College of Hospitality Management" >
                    <div class="carousel-caption">
                        <h5>College of Hospitality Management</h5>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="https://dct.edu.ph/wp-content/uploads/2024/11/CCS-Logo-300x300.png" class="d-block w-50 mx-auto" alt="College of Computer Studies" >
                    <div class="carousel-caption">
                        <h5>College of Computer Studies</h5>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="https://dct.edu.ph/wp-content/uploads/2024/11/CBA-Logo-300x300.png" class="d-block w-50 mx-auto" alt="College of Business and Accountancy" >
                    <div class="carousel-caption">
                        <h5>College of Business and Accountancy</h5>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="https://dct.edu.ph/wp-content/uploads/2024/11/CCJE-Logo-300x300.png" class="d-block w-50 mx-auto" alt="College of Criminal Justice Education" >
                    <div class="carousel-caption">
                        <h5>College of Criminal Justice Education</h5>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>

        <hr/>

        <h1 class="text-center">PVMGO</h1>

        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="card border border-dark">
                    <div class="card-body text-center">
                        <h5 class="card-title">Vision</h5>
                        <p class="card-text">A God-loving educational community with passion for truth and compassion for humanity.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card border border-dark">
                    <div class="card-body text-center">
                        <h5 class="card-title">Mission</h5>
                        <p class="card-text">We commit ourselves to promote the truth and holistically transform persons for the service of humanity.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-12 mb-3">
                <div class="card border border-dark">
                    <div class="card-body text-center">
                        <h5 class="card-title">Goals, Core Values and Objectives</h5>
                        <p class="card-text">We aim to provide a system of cultivating learner-centered practices that promotes the 21st century skills and a way of life that centers on faith, wisdom, patriotism.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card border border-dark">
                    <div class="card-body text-center">
                        <h5 class="card-title">Faith (Fides)</h5>
                        <p class="card-text">Practice acquired understanding of Gospel values in every aspect of life.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card border border-dark">
                    <div class="card-body text-center">
                        <h5 class="card-title">Patriotism (Patria)</h5>
                        <p class="card-text">Inculcate and promote Filipino Christian values.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card border border-dark">
                    <div class="card-body text-center">
                        <h5 class="card-title">Wisdom (Sapentia)</h5>
                        <p class="card-text">Possess knowledge and skills for effective communication to engage oneself in relevant research-based socio-cultural issues.</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</body>
</html>
