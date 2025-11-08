<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Online Registration Form</title>

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(to right, #6a11cb, #2575fc);
      color: #fff;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
      flex-direction: column;
    }
    .container {
      background-color: rgba(255, 255, 255, 0.15);
      padding: 30px;
      border-radius: 15px;
      width: 400px;
      box-shadow: 0 0 15px rgba(0,0,0,0.3);
      text-align: center;
    }
    h2 { color: #fff; }
    label {
      display: block;
      text-align: left;
      margin-top: 10px;
      color: #fff;
    }
    input, select {
      width: 100%;
      padding: 8px;
      margin-top: 5px;
      border: none;
      border-radius: 5px;
      outline: none;
    }
    button {
      margin-top: 20px;
      width: 100%;
      padding: 10px;
      background-color: #fff;
      color: #2575fc;
      font-weight: bold;
      border: none;
      border-radius: 8px;
      cursor: pointer;
    }
    button:hover {
      background-color: #2575fc;
      color: #fff;
    }
    a {
      color: #fff;
      text-decoration: none;
      display: inline-block;
      margin-top: 15px;
      border: 1px solid #fff;
      padding: 8px 15px;
      border-radius: 5px;
    }
    a:hover {
      background-color: #fff;
      color: #2575fc;
    }
  </style>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
    $(document).ready(function () {
      $('#regForm').on('submit', function (e) {
        const phone = $('input[name="phone"]').val();
        if (!/^[0-9]{10}$/.test(phone)) {
          alert("Phone number must be 10 digits!");
          e.preventDefault();
        }
      });
    });
  </script>
</head>
<body>
  <div class="container">
    <?php
    $file = __DIR__ . "/data.txt";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $fullname = htmlspecialchars($_POST['fullname']);
        $email = htmlspecialchars($_POST['email']);
        $phone = htmlspecialchars($_POST['phone']);
        $gender = htmlspecialchars($_POST['gender']);
        $course = htmlspecialchars($_POST['course']);

        $entry = "$fullname | $email | $phone | $gender | $course\n";
        file_put_contents($file, $entry, FILE_APPEND);

        // Redirect to records page after success
        header("Location: records.php?success=1");
        exit();
    }
    ?>

    <h2>Online Registration Form</h2>
    <form id="regForm" action="" method="POST">
      <label>Full Name:</label>
      <input type="text" name="fullname" required>

      <label>Email:</label>
      <input type="email" name="email" required>

      <label>Phone:</label>
      <input type="text" name="phone" maxlength="10" required>

      <label>Gender:</label>
      <select name="gender" required>
        <option value="">--Select--</option>
        <option>Male</option>
        <option>Female</option>
        <option>Other</option>
      </select>

      <label>Course:</label>
      <input type="text" name="course" required>

      <button type="submit">Submit</button>
    </form>

    <a href="records.php">📋 View Stored Registrations</a>
  </div>
</body>
</html>
