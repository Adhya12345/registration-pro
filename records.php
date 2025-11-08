<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Stored Registrations</title>

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(to right, #6a11cb, #2575fc);
      color: #fff;
      text-align: center;
      padding: 50px;
    }
    table {
      margin: 20px auto;
      border-collapse: collapse;
      width: 90%;
      color: #fff;
      box-shadow: 0 0 15px rgba(0,0,0,0.3);
      border-radius: 10px;
      overflow: hidden;
    }
    th, td {
      padding: 10px;
      border-bottom: 1px solid rgba(255,255,255,0.3);
    }
    th {
      background: rgba(0,0,0,0.3);
    }
    tr:hover {
      background: rgba(255,255,255,0.1);
    }
    a, button {
      display: inline-block;
      margin: 10px;
      padding: 10px 20px;
      border: 1px solid #fff;
      border-radius: 8px;
      text-decoration: none;
      color: #fff;
      background: transparent;
      cursor: pointer;
      font-size: 15px;
    }
    a:hover, button:hover {
      background: #fff;
      color: #2575fc;
    }
    .success {
      background: rgba(0, 255, 0, 0.2);
      padding: 10px;
      border-radius: 8px;
      display: inline-block;
      margin-bottom: 20px;
    }
    .deleted {
      background: rgba(255, 0, 0, 0.3);
      padding: 10px;
      border-radius: 8px;
      display: inline-block;
      margin-bottom: 20px;
    }
    form.inline {
      display: inline;
    }
    button.delete {
      background: rgba(255, 0, 0, 0.3);
      border-color: rgba(255, 0, 0, 0.8);
    }
    button.delete:hover {
      background: red;
      color: white;
    }
  </style>
</head>
<body>
  <h2>🧾 Stored Registrations</h2>

  <?php
  $file = __DIR__ . "/data.txt";

  // ✅ Delete specific record by index
  if (isset($_POST['delete_index'])) {
      $indexToDelete = (int) $_POST['delete_index'];
      $lines = file($file, FILE_IGNORE_NEW_LINES);
      if (isset($lines[$indexToDelete])) {
          unset($lines[$indexToDelete]); // remove that line
          file_put_contents($file, implode("\n", $lines) . "\n");
          echo "<div class='deleted'>🗑️ Record deleted successfully!</div>";
      }
  }

  // ✅ Delete all records
  if (isset($_POST['delete_all'])) {
      file_put_contents($file, "");
      echo "<div class='deleted'>🗑️ All records deleted successfully!</div>";
  }

  // ✅ Success message after registration
  if (isset($_GET['success'])) {
      echo "<div class='success'>✅ Registration Successful!</div>";
  }

  // ✅ Display Table
  if (file_exists($file)) {
      $lines = file($file, FILE_IGNORE_NEW_LINES);
      if (count($lines) > 0 && trim(implode('', $lines)) != '') {
          echo "<table>";
          echo "<tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Gender</th><th>Course</th><th>Action</th></tr>";
          foreach ($lines as $index => $line) {
              if (trim($line) == "") continue;
              $parts = explode("|", $line);
              echo "<tr>";
              echo "<td>" . ($index + 1) . "</td>";
              foreach ($parts as $p) {
                  echo "<td>" . trim($p) . "</td>";
              }
              echo "<td>
                      <form class='inline' method='POST' onsubmit='return confirm(\"Delete this record?\");'>
                        <input type='hidden' name='delete_index' value='$index'>
                        <button class='delete' type='submit'>Delete</button>
                      </form>
                    </td>";
              echo "</tr>";
          }
          echo "</table>";
      } else {
          echo "<p>No registrations yet.</p>";
      }
  } else {
      echo "<p>No registrations found.</p>";
  }
  ?>

  <form method="POST" onsubmit="return confirm('Delete ALL records? This cannot be undone!');">
    <button type="submit" name="delete_all">🗑️ Clear All Records</button>
  </form>

  <a href="index.php">⬅ Back to Registration</a>
</body>
</html>
