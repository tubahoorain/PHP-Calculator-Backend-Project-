<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PHP Calculator</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow-lg p-4" style="width: 400px;">
      <h3 class="text-center mb-4 text-primary">Simple PHP Calculator</h3>

      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Enter First Number</label>
          <input type="number" name="num1" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Enter Second Number</label>
          <input type="number" name="num2" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Select Operation</label>
          <select name="operator" class="form-select" required>
            <option value="add">Addition (+)</option>
            <option value="sub">Subtraction (-)</option>
            <option value="multi">Multiplication (×)</option>
            <option value="div">Division (÷)</option>
          </select>
        </div>

        <div class="d-grid">
          <button type="submit" class="btn btn-primary">Calculate Now</button>
        </div>
      </form>

      <hr>

      <?php
      if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $num1 = $_POST['num1'];
        $num2 = $_POST['num2'];
        $operator = $_POST['operator'];
        $result = '';

        switch ($operator) {
          case "add":
            $result = $num1 + $num2;
            $symbol = "+";
            break;
          case "sub":
            $result = $num1 - $num2;
            $symbol = "-";
            break;
          case "multi":
            $result = $num1 * $num2;
            $symbol = "×";
            break;
          case "div":
            $result = ($num2 != 0) ? $num1 / $num2 : "Error (Division by zero)";
            $symbol = "÷";
            break;
          default:
            $result = "Invalid Operation";
        }

        echo "<div class='alert alert-success mt-3 text-center'>
                <strong>Result:</strong> {$num1} {$symbol} {$num2} = <b>{$result}</b>
              </div>";
      }
      ?>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
