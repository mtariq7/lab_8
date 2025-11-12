<?php
$title = "Delete Result";
require_once './includes/header.php';
require_once './db/conn.php';

?>
<div class="container py-5">
  <h1 class="mb-4 text-center">Delete Result</h1>
<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  // Read and validate the primary key
  $id_raw = $_POST['client_id'] ?? '';
  if ($id_raw === '' || !ctype_digit($id_raw)) {
    echo '<div class="alert alert-danger">Invalid ID. Please enter a numeric client_id.</div>';
    echo '<a href="delete.php" class="btn btn-secondary mt-3">Back</a>';
  } else {
    $id = (int)$id_raw; // safe integer

    // Build and run DELETE query
    $sql = "DELETE FROM client_info WHERE client_id = $id LIMIT 1";
    $ok  = mysqli_query($conn, $sql);

    if ($ok && mysqli_affected_rows($conn) === 1) {
      echo '<div class="alert alert-success">Record with client_id ' . $id . ' deleted successfully.</div>';
    } else {
      // Either not found or query failed
      $err = mysqli_error($conn);
      if ($err) {
        echo '<div class="alert alert-danger">Error: ' . htmlspecialchars($err) . '</div>';
      } else {
        echo '<div class="alert alert-warning">No record found with client_id ' . $id . '.</div>';
      }
    }
    echo '<a href="index.php" class="btn btn-primary mt-3 me-2">Home</a>';
    echo '<a href="viewrecords.php" class="btn btn-info mt-3">View Records</a>';
  }
} else {
  echo '<div class="alert alert-warning">Please use the form to delete a record.</div>';
  echo '<a href="delete.php" class="btn btn-secondary mt-3">Go to Delete Form</a>';
}

mysqli_close($conn);
?>
</div>
<?php require_once './includes/footer.php'; ?>
