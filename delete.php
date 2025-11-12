<?php
$title = "Delete a Record";
require_once './includes/header.php';
require_once './db/conn.php'; // not strictly needed to render form, but ok to include
?>
<div class="container py-5">
  <h1 class="mb-4 text-center">Delete a Record</h1>

  <form class="row g-3" action="delete_action.php" method="post" novalidate>
    <div class="col-md-4">
      <label for="client_id" class="form-label">Primary Key (client_id)</label>
      <input type="number" class="form-control" id="client_id" name="client_id" min="1" required>
    </div>
    <div class="col-12">
      <button type="submit" class="btn btn-danger">Delete</button>
      <a href="index.php" class="btn btn-secondary ms-2">Back</a>
    </div>
  </form>

  <hr class="my-4">

  <!-- Optional helper list of existing IDs (nice for students) -->
  <?php
  $res = mysqli_query($conn, "SELECT client_id, email FROM client_info ORDER BY client_id DESC LIMIT 10");
  if ($res && mysqli_num_rows($res) > 0) {
    echo '<div class="table-responsive"><table class="table table-sm table-striped">';
    echo '<thead><tr><th>client_id</th><th>Email</th></tr></thead><tbody>';
    while ($r = mysqli_fetch_assoc($res)) {
      echo '<tr><td>' . (int)$r['client_id'] . '</td><td>' . htmlspecialchars($r['email']) . '</td></tr>';
    }
    echo '</tbody></table></div>';
    mysqli_free_result($res);
  }
  mysqli_close($conn);
  ?>
</div>
<?php require_once './includes/footer.php'; ?>
