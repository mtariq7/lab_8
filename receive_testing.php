<?php
$title = 'view records';
require_once './includes/header.php';
require_once './db/conn.php'; // include connection per slides
?>
<div class="container py-5">
  <h1 class="mb-4 text-center">Insert Test</h1>
<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  // Variables for user inputs (names from the form)
  $email       = $_POST['email']       ?? '';
  $address     = $_POST['address']     ?? '';
  $city        = $_POST['city']        ?? '';
  $province    = $_POST['province']    ?? '';
  $postal_code = $_POST['postal_code'] ?? '';

  // Escape special characters (as in slides)
  $email       = mysqli_real_escape_string($conn, $email);
  $address     = mysqli_real_escape_string($conn, $address);
  $city        = mysqli_real_escape_string($conn, $city);
  $province    = mysqli_real_escape_string($conn, $province);
  $postal_code = mysqli_real_escape_string($conn, $postal_code);

  // SQL INSERT (table column is 'postalcode' without underscore)
  $sql = "INSERT INTO client_info (email, address, city, province, postalcode)
          VALUES ('$email', '$address', '$city', '$province', '$postal_code')";

  // Execute and check for success (slides)
  if (mysqli_query($conn, $sql)) {
    echo '<div class="alert alert-success">Record added successfully!</div>';
  } else {
    echo '<div class="alert alert-danger">Error: ' . htmlspecialchars(mysqli_error($conn)) . '</div>';
  }

  // Show submitted values (optional)
  echo '<ul class="list-group mt-3">';
  echo '<li class="list-group-item"><strong>Email:</strong> '       . htmlspecialchars($_POST['email'] ?? '')       . '</li>';
  echo '<li class="list-group-item"><strong>Address:</strong> '     . htmlspecialchars($_POST['address'] ?? '')     . '</li>';
  echo '<li class="list-group-item"><strong>City:</strong> '        . htmlspecialchars($_POST['city'] ?? '')        . '</li>';
  echo '<li class="list-group-item"><strong>Province:</strong> '    . htmlspecialchars($_POST['province'] ?? '')    . '</li>';
  echo '<li class="list-group-item"><strong>Postal Code:</strong> ' . htmlspecialchars($_POST['postal_code'] ?? '') . '</li>';
  echo '</ul>';

  echo '<a href="index.php" class="btn btn-secondary mt-3">Back</a>';

} else {
  echo '<div class="alert alert-warning">Please submit the form first.</div>';
  echo '<a href="index.php" class="btn btn-secondary mt-3">Back</a>';
}

// Close connection
mysqli_close($conn);
?>
</div>
<?php require_once './includes/footer.php'; ?>
