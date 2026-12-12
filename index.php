<?php
function clean($value) {
    return htmlspecialchars(trim((string)$value), ENT_QUOTES, 'UTF-8');
}

$submitted = ($_SERVER["REQUEST_METHOD"] === "POST");
$errors = [];
$data = [];

if ($submitted) {
    $fields = ["fullname", "email", "phone", "dob", "gender", "course", "address"];
    foreach ($fields as $field) {
        $data[$field] = trim($_POST[$field] ?? "");
        if ($data[$field] === "") {
            $errors[] = "Please fill in all required fields.";
            break;
        }
    }

    if (!$errors && !filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }
    if (!$errors && !preg_match('/^[0-9+\-\s]{10,15}$/', $data["phone"])) {
        $errors[] = "Please enter a valid phone number (10–15 digits).";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Online Student Registration</title>
  <link rel="stylesheet" href="assets/style.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="assets/script.js" defer></script>
</head>
<body>
<header class="topbar">
  <div class="brand">Campus<span>Connect</span></div>
  <div class="tagline">ONLINE APPLICATION PORTAL</div>
</header>

<main class="container">
<?php if ($submitted && !$errors): ?>
  <section class="result-card">
    <div class="success-icon">✓</div>
    <p class="eyebrow">APPLICATION SUBMITTED</p>
    <h1>Thank you, <?= clean($data["fullname"]) ?>!</h1>
    <p class="intro">Your registration details have been received successfully.</p>
    <h2>Application Details</h2>
    <div class="details">
      <div><small>Full name</small><strong><?= clean($data["fullname"]) ?></strong></div>
      <div><small>Email address</small><strong><?= clean($data["email"]) ?></strong></div>
      <div><small>Phone number</small><strong><?= clean($data["phone"]) ?></strong></div>
      <div><small>Date of birth</small><strong><?= clean($data["dob"]) ?></strong></div>
      <div><small>Gender</small><strong><?= clean($data["gender"]) ?></strong></div>
      <div><small>Selected course</small><strong><?= clean($data["course"]) ?></strong></div>
      <div class="full"><small>Address</small><strong><?= nl2br(clean($data["address"])) ?></strong></div>
    </div>
    <p class="notice">This is a demonstration application. Details are displayed for this submission and are not stored in a database.</p>
    <a class="button" href="index.php">Submit another application</a>
    <button class="button secondary" onclick="window.print()">Print application</button>
  </section>
<?php else: ?>
  <section class="form-card">
    <div class="form-heading">
      <p class="eyebrow">WELCOME TO CAMPUSCONNECT</p>
      <h1>Student Registration</h1>
      <p class="intro">Fill in the form below to submit your online application.</p>
    </div>

    <?php if ($errors): ?>
      <div class="error-box"><?= clean($errors[0]) ?></div>
    <?php endif; ?>

    <form id="registrationForm" method="POST" action="index.php" novalidate>
      <div class="form-grid">
        <div class="field">
          <label for="fullname">Full name <span>*</span></label>
          <input id="fullname" name="fullname" type="text" placeholder="Enter your full name" required value="<?= clean($data["fullname"] ?? "") ?>">
        </div>
        <div class="field">
          <label for="email">Email address <span>*</span></label>
          <input id="email" name="email" type="email" placeholder="name@example.com" required value="<?= clean($data["email"] ?? "") ?>">
        </div>
        <div class="field">
          <label for="phone">Phone number <span>*</span></label>
          <input id="phone" name="phone" type="tel" placeholder="10-digit mobile number" required value="<?= clean($data["phone"] ?? "") ?>">
        </div>
        <div class="field">
          <label for="dob">Date of birth <span>*</span></label>
          <input id="dob" name="dob" type="date" required value="<?= clean($data["dob"] ?? "") ?>">
        </div>
        <div class="field">
          <label for="gender">Gender <span>*</span></label>
          <select id="gender" name="gender" required>
            <option value="">Select gender</option>
            <?php foreach (["Female", "Male", "Other", "Prefer not to say"] as $g): ?>
              <option value="<?= clean($g) ?>" <?= (($data["gender"] ?? "") === $g) ? "selected" : "" ?>><?= clean($g) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field">
          <label for="course">Course applying for <span>*</span></label>
          <select id="course" name="course" required>
            <option value="">Select a course</option>
            <?php foreach (["Computer Science", "Information Science", "Electronics", "Mechanical Engineering", "Business Administration", "Other"] as $c): ?>
              <option value="<?= clean($c) ?>" <?= (($data["course"] ?? "") === $c) ? "selected" : "" ?>><?= clean($c) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field full">
          <label for="address">Address <span>*</span></label>
          <textarea id="address" name="address" rows="3" placeholder="Enter your full address" required><?= clean($data["address"] ?? "") ?></textarea>
        </div>
      </div>
      <p class="required-note">Fields marked * are mandatory.</p>
      <button class="button submit-button" type="submit">Submit Application <span>→</span></button>
    </form>
  </section>
<?php endif; ?>
</main>
<footer>© <span id="year"></span> CampusConnect · Student Application Portal</footer>
</body>
</html>
