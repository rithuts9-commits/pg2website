<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Online Application Form</title>
  <link rel="stylesheet" href="css/style.css">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="js/app.js" defer></script>
</head>
<body>
  <div class="container">
    <h1>Online Application / Registration Form</h1>
    <form id="appForm" method="post" action="submit.php">
      <div class="form-row">
        <label for="firstName">First Name</label>
        <input id="firstName" name="firstName" type="text" required maxlength="100">
      </div>
      <div class="form-row">
        <label for="lastName">Last Name</label>
        <input id="lastName" name="lastName" type="text" required maxlength="100">
      </div>
      <div class="form-row">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" required>
      </div>
      <div class="form-row">
        <label for="phone">Phone</label>
        <input id="phone" name="phone" type="tel">
      </div>
      <div class="form-row">
        <label for="dob">Date of Birth</label>
        <input id="dob" name="dob" type="date">
      </div>
      <div class="form-row">
        <label for="gender">Gender</label>
        <select id="gender" name="gender">
          <option value="">-- Select --</option>
          <option>Male</option>
          <option>Female</option>
          <option>Other</option>
        </select>
      </div>
      <div class="form-row">
        <label for="address">Address</label>
        <textarea id="address" name="address" rows="3"></textarea>
      </div>
      <div class="form-row">
        <label for="course">Course Applied</label>
        <input id="course" name="course" type="text">
      </div>
      <div class="form-row">
        <label>Interests</label>
        <label><input type="checkbox" name="interests[]" value="Sports"> Sports</label>
        <label><input type="checkbox" name="interests[]" value="Music"> Music</label>
        <label><input type="checkbox" name="interests[]" value="Reading"> Reading</label>
      </div>
      <div class="form-actions">
        <button id="submitBtn" type="submit">Submit Application</button>
        <button id="resetBtn" type="reset">Reset</button>
      </div>
    </form>

    <div id="result" class="result hidden">
      <!-- Rendered result will appear here after successful submission -->
    </div>
  </div>
</body>
</html>
