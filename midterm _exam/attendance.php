<?php
session_start();

if (!isset($_SESSION['students'])) {
    $_SESSION['students'] = [];
}

if (isset($_GET['status']) && isset($_GET['index'])) {
    $index = intval($_GET['index']);
    $status = $_GET['status'];
    if (($status === 'Present' || $status === 'Absent') && isset($_SESSION['students'][$index])) {
        $_SESSION['students'][$index]['attendance'] = $status;
    }
    header("Location: attendance.php");
    exit();
}

if (isset($_GET['remove'])) {
    $index = intval($_GET['remove']);
    if (isset($_SESSION['students'][$index])) {
        unset($_SESSION['students'][$index]);
        $_SESSION['students'] = array_values($_SESSION['students']);
    }
    header("Location: attendance.php");
    exit();
}

$students = $_SESSION['students'];

$students_no_status = [];
$present = [];
$absent = [];

foreach ($students as $i => $s) {
    if (empty($s['attendance'])) {
        $students_no_status[$i] = $s;
    } elseif ($s['attendance'] === 'Present') {
        $present[$i] = $s;
    } elseif ($s['attendance'] === 'Absent') {
        $absent[$i] = $s;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="shortcut icon" href="https://dct.edu.ph/wp-content/themes/wp-bootstrap-creative-agency/img/dctLogo.png" type="image/x-icon" />
    <title>Attendance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="students.php">
            <img src="https://dct.edu.ph/wp-content/themes/wp-bootstrap-creative-agency/img/dctLogo.png" alt="DCT" width="40" height="40" />
            {Group No. 6}
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="students.php">Students</a></li>
                <li class="nav-item"><a class="nav-link active" href="attendance.php">Attendance</a></li>
                <li class="nav-item"><a class="nav-link" href="form.php">Form</a></li>
            </ul>
            <form class="d-flex" role="search">
                <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" />
                <button class="btn btn-outline-success" type="submit">Search</button>
            </form>
        </div>
    </div>
</nav>

<div class="container p-3 shadow-lg">
    <h1 class="text-primary">Students <span class="badge bg-primary"><?= count($students_no_status) ?></span></h1>
    <div class="row">
        <?php foreach ($students_no_status as $i => $student): ?>
            <div class="col-md-3 mb-3">
                <div class="card border border-primary">
                    <img src="https://static.vecteezy.com/system/resources/previews/009/292/244/non_2x/default-avatar-icon-of-social-media-user-vector.jpg"
                         class="card-img-top" alt="none">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($student['fname'] . ' ' . $student['lname']) ?></h5>
                        <p class="card-text"><?= 'STU2025' . str_pad($i + 1, 4, '0', STR_PAD_LEFT) ?></p>
                        <div class="dropdown float-end">
                            <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Action
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="attendance.php?status=Present&index=<?= $i ?>">Present</a></li>
                                <li><a class="dropdown-item" href="attendance.php?status=Absent&index=<?= $i ?>">Absent</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <hr/>

    <h1 class="text-success">Present <span class="badge bg-success"><?= count($present) ?></span></h1>
    <div class="row">
        <?php foreach ($present as $i => $student): ?>
            <div class="col-md-3 mb-3">
                <div class="card border border-success">
                    <img src="https://static.vecteezy.com/system/resources/previews/009/292/244/non_2x/default-avatar-icon-of-social-media-user-vector.jpg"
                         class="card-img-top" alt="none">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($student['fname'] . ' ' . $student['lname']) ?></h5>
                        <p class="card-text"><?= 'STU2025' . str_pad($i + 1, 4, '0', STR_PAD_LEFT) ?></p>
                        <div class="dropdown float-end">
                            <button class="btn btn-success dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Action
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="attendance.php?status=Absent&index=<?= $i ?>">Absent</a></li>
                                <li><a class="dropdown-item" href="attendance.php?remove=<?= $i ?>" onclick="return confirm('Remove this student?')">Remove</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <hr/>

    <h1 class="text-danger">Absent <span class="badge bg-danger"><?= count($absent) ?></span></h1>
    <div class="row">
        <?php foreach ($absent as $i => $student): ?>
            <div class="col-md-3 mb-3">
                <div class="card border border-danger">
                    <img src="https://static.vecteezy.com/system/resources/previews/009/292/244/non_2x/default-avatar-icon-of-social-media-user-vector.jpg"
                         class="card-img-top" alt="none">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($student['fname'] . ' ' . $student['lname']) ?></h5>
                        <p class="card-text"><?= 'STU2025' . str_pad($i + 1, 4, '0', STR_PAD_LEFT) ?></p>
                        <div class="dropdown float-end">
                            <button class="btn btn-danger dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Action
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="attendance.php?status=Present&index=<?= $i ?>">Present</a></li>
                                <li><a class="dropdown-item" href="attendance.php?remove=<?= $i ?>" onclick="return confirm('Remove this student?')">Remove</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>
