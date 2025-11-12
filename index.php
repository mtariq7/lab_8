`<?php
$title = "Create a form";
require_once 'includes/header.php';
?>
<div class="container py-5">
  <h1 class="mb-4 text-center">Create a form</h1>

  <form class="row g-3" action="receive_testing.php" method="post" novalidate>
    <div class="col-md-6">
      <label for="firstName" class="form-label">First name</label>
      <input type="text" class="form-control" id="firstName" name="firstName" required>
    </div>
    <div class="col-md-6">
      <label for="lastName" class="form-label">Last name</label>
      <input type="text" class="form-control" id="lastName" name="lastName" required>
    </div>

    <div class="col-md-6">
      <label for="username" class="form-label">Username</label>
      <div class="input-group">
        <span class="input-group-text">@</span>
        <input type="text" class="form-control" id="username" name="username" required>
      </div>
    </div>
    <div class="col-md-6">
      <label for="email" class="form-label">Email</label>
      <input type="email" class="form-control" id="email" name="email" required>
    </div>

    <div class="col-12">
      <label for="address" class="form-label">Address</label>
      <input type="text" class="form-control" id="address" name="address" required>
    </div>

    <div class="col-md-6">
      <label for="city" class="form-label">City</label>
      <input type="text" class="form-control" id="city" name="city" required>
    </div>

    <div class="col-md-4">
      <label for="province" class="form-label">Province/Territory</label>
      <select id="province" name="province" class="form-select" required>
        <option value="" disabled selected>Choose...</option>
        <option>Alberta</option>
        <option>British Columbia</option>
        <option>Manitoba</option>
        <option>New Brunswick</option>
        <option>Newfoundland and Labrador</option>
        <option>Northwest Territories</option>
        <option>Nova Scotia</option>
        <option>Nunavut</option>
        <option>Ontario</option>
        <option>Prince Edward Island</option>
        <option>Quebec</option>
        <option>Saskatchewan</option>
        <option>Yukon</option>
      </select>
    </div>

    <div class="col-md-2">
      <label for="postal_code" class="form-label">Postal Code</label>
      <input
        type="text"
        class="form-control"
        id="postal_code"
        name="postal_code"
        placeholder="A1A 1A1"
        pattern="[A-Za-z]\d[A-Za-z][ -]?\d[A-Za-z]\d"
        required
      >
      <div class="form-text">Format: A1A 1A1</div>
    </div>

    <div class="col-12">
      <button class="btn btn-primary" type="submit">Submit</button>
    </div>
  </form>

  <div class="row justify-content-center mt-5">
    <div class="col-8">
      <a href="viewrecords.php" class="btn btn-info w-100">View Records</a>
    </div>
  </div>

  <div class="row justify-content-center mt-3">
    <div class="col-3">
      <span class="btn btn-success w-100" disabled>Primary Key</span>
    </div>
    <div class="col-9">
      <a href="delete.php" class="btn btn-danger w-100">To delete a record, click this button</a>
    </div>
  </div>
</div>
<?php require_once 'includes/footer.php'; ?>
