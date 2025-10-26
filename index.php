<?php
// Simple registration form and display. Single-file app.
function e($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
$errors = [];
$data = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // sanitize
    $data['fullname'] = trim($_POST['fullname'] ?? '');
    $data['email'] = trim($_POST['email'] ?? '');
    $data['phone'] = trim($_POST['phone'] ?? '');
    $data['dob'] = trim($_POST['dob'] ?? '');
    $data['gender'] = trim($_POST['gender'] ?? '');
    $data['course'] = trim($_POST['course'] ?? '');
    $data['qualifications'] = trim($_POST['qualifications'] ?? '');
    $data['terms'] = isset($_POST['terms']) ? 'yes' : 'no';

    // validate
    if ($data['fullname'] === '') $errors[] = 'Full name is required.';
    if ($data['email'] === '' || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email is required.';
    if ($data['phone'] === '' || !preg_match('/^[0-9\-\s\+\(\)]+$/', $data['phone'])) $errors[] = 'A valid phone number is required.';
    if ($data['terms'] !== 'yes') $errors[] = 'You must accept the terms.';
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Online Application Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="styles.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</head>
<body>
<div class="container">
    <h1>Online Application Form</h1>

    <?php if (!empty($errors)): ?>
        <div class="errors">
            <strong><i class="bi bi-exclamation-triangle-fill"></i> There were problems with your submission:</strong>
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?php echo e($err); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($errors)): ?>
        <div class="result">
            <h2>Application Submitted Successfully</h2>
            <div class="result-card">
                <p><strong>Full Name:</strong> <?php echo e($data['fullname']); ?></p>
                <p><strong>Email:</strong> <?php echo e($data['email']); ?></p>
                <p><strong>Phone:</strong> <?php echo e($data['phone']); ?></p>
                <p><strong>Date of Birth:</strong> <?php echo e($data['dob']); ?></p>
                <p><strong>Gender:</strong> <?php echo e($data['gender']); ?></p>
                <p><strong>Course:</strong> <?php echo e($data['course']); ?></p>
                <p><strong>Qualifications:</strong> <?php echo e($data['qualifications']); ?></p>
                
            </div>
            <div class="result-actions">
                <button id="printBtn">Print / Save as PDF</button>
                <a class="button" href="<?php echo e($_SERVER['PHP_SELF']); ?>">Submit Another Response</a>
            </div>
        </div>
    <?php else: ?>
        <form id="appForm" method="post" action="<?php echo e($_SERVER['PHP_SELF']); ?>" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Full Name *</label>
                <input type="text" class="form-control" name="fullname" value="<?php echo e($_POST['fullname'] ?? ''); ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Email *</label>
                <input type="email" class="form-control" name="email" value="<?php echo e($_POST['email'] ?? ''); ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Phone *</label>
                <input type="text" class="form-control" name="phone" value="<?php echo e($_POST['phone'] ?? ''); ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Date of Birth</label>
                <input type="date" class="form-control" name="dob" value="<?php echo e($_POST['dob'] ?? ''); ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Gender</label>
                <select class="form-select" name="gender">
                    <option value="">Select</option>
                    <option value="Male" <?php echo (($_POST['gender'] ?? '')==='Male')? 'selected':''; ?>>Male</option>
                    <option value="Female" <?php echo (($_POST['gender'] ?? '')==='Female')? 'selected':''; ?>>Female</option>
                    <option value="Other" <?php echo (($_POST['gender'] ?? '')==='Other')? 'selected':''; ?>>Other</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Course Interested In</label>
                <input type="text" class="form-control" name="course" value="<?php echo e($_POST['course'] ?? ''); ?>">
            </div>
            <div class="col-12">
                <label class="form-label">Qualifications</label>
                <input type="text" class="form-control" name="qualifications" value="<?php echo e($_POST['qualifications'] ?? ''); ?>">
            </div>
            
            <div class="col-12">
                <div class="terms">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" name="terms" id="terms" <?php echo isset($_POST['terms'])? 'checked':''; ?>>
                        <label class="form-check-label" for="terms">I accept the terms and conditions *</label>
                    </div>
                </div>
            </div>
            <div class="col-12 text-center">
                <button type="submit" id="submitBtn" class="btn btn-primary btn-lg">Submit Application</button>
            </div>
        </form>
    <?php endif; ?>

    <footer>
        <p>Built by me.</p>
    </footer>
</div>
</body>
</html>
