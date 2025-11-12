<?php
// C:\xampp\htdocs\www\lab_8\receive.php
$title = "Received";
require_once './includes/header.php';
require_once './includes/db.php';

// 1) Required fields (must match your form name="" attributes)
$required = ['firstName','lastName','username','email','address','city','province','postal_code'];

// 2) Collect & validate
$errors = [];
$data = [];

foreach ($required as $key) {
  if (!isset($_POST[$key]) || trim($_POST[$key]) === '') {
    $errors[] = $key;
  } else {
    $data[$key] = trim($_POST[$key]);
  }
}

// 3) If validation fails, show errors and stop
if ($errors) {
  echo '<div class="container py-5">
          <div class="alert alert-danger"><strong>Missing required fields:</strong> '
            . htmlspecialchars(implode(', ', $errors)) .
          '.</div>
          <a href="index.php" class="btn btn-secondary">Go back</a>
        </div>';
  require_once './includes/footer.php';
  exit;
}

// 4) Insert using a prepared statement
$sql = "INSERT INTO submissions
          (first_name, last_name, username, email, address, city, province, postal_code)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $mysqli->prepare($sql);

if (!$stmt) {
  echo '<div class="container py-5"><div class="alert alert-danger">Prepare failed: '
       . htmlspecialchars($mysqli->error) . '</div></div>';
  require_once './includes/footer.php';
  exit;
}

$stmt->bind_param(
  'ssssssss',
  $data['firstName'],
  $data['lastName'],
  $data['username'],
  $data['email'],
  $data['address'],
  $data['city'],
  $data['province'],
  $data['postal_code']
);

$ok = $stmt->execute();

// 5) Output result
?>
<div class="container py-5">
  <h1 class="mb-4 text-center">Form Data Received</h1>

  <?php if ($ok): ?>
    <div class="alert alert-success">Saved to database successfully (ID: <?= (int)$stmt->insert_id ?>).</div>
  <?php else: ?>
    <div class="alert alert-danger">
      Could not save to database:
      <br><code><?= htmlspecialchars($stmt->error ?: $mysqli->error) ?></code>
    </div>
  <?php endif; ?>

  <div class="table-responsive">
    <table class="table table-bordered align-middle">
      <tbody>
        <tr><th class="w-25">First name</th><td><?= htmlspecialchars($data['firstName']) ?></td></tr>
        <tr><th>Last name</th><td><?= htmlspecialchars($data['lastName']) ?></td></tr>
        <tr><th>Username</th><td><?= htmlspecialchars($data['username']) ?></td></tr>
        <tr><th>Email</th><td><?= htmlspecialchars($data['email']) ?></td></tr>
        <tr><th>Address</th><td><?= htmlspecialchars($data['address']) ?></td></tr>
        <tr><th>City</th><td><?= htmlspecialchars($data['city']) ?></td></tr>
        <tr><th>Province</th><td><?= htmlspecialchars($data['province']) ?></td></tr>
        <tr><th>Postal Code</th><td><?= htmlspecialchars($data['postal_code']) ?></td></tr>
      </tbody>
    </table>
  </div>

  <a href="index.php" class="btn btn-secondary mt-3">Back</a>
</div>
<?php
$stmt->close();
$mysqli->close();
require_once './includes/footer.php';
