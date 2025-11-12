<?php
// C:\xampp\htdocs\www\lab_8\viewrecords.php
$title = "View Records";
require_once './includes/header.php';
require_once './db/conn.php';
?>
<div class="container py-5">
  <h1 class="mb-4 text-center">All Client Records</h1>
  <div class="mb-3 text-muted">client_info (client database)</div>

  <?php
  // 1) Construct a SQL query (as per slide)
  $sql = "SELECT * FROM client_info WHERE 1";

  // 2) Execute the query
  $result = mysqli_query($conn, $sql);

  // 3) Display all the records (slide-style output)
  if ($result) {
    if (mysqli_num_rows($result) > 0) {
      while ($row = mysqli_fetch_assoc($result)) {
        // raw echo like in the slide (simple text lines)
        echo $row['client_id']  . ' | ';
        echo $row['email']      . ' | ';
        echo $row['address']    . ' | ';
        echo $row['city']       . ' | ';
        echo $row['province']   . ' | ';
        echo $row['postalcode'] . '<br>';
      }
    } else {
      echo "No records found";
    }
  } else {
    echo "Error executing query: " . mysqli_error($conn);
  }

  // Close the connection (optional here)
  mysqli_close($conn);
  ?>

  <div class="mt-4">
    <a href="index.php" class="btn btn-secondary">Back</a>
  </div>
</div>
<?php require_once './includes/footer.php'; ?>
