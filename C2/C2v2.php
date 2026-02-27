<?php
$c1 = '#ff0000';
$c2 = '#00ff00';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $c1 = $_POST['color1'] ?? '#ff0000';
    $c2 = $_POST['color2'] ?? '#00ff00';
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>C2 - Gradient Generator</title>
</head>
<body>

<h2>Gradient Generator</h2>

<form method="POST">
    <label>Color 1:</label>
    <input type="color" name="color1" value="<?php echo htmlspecialchars($c1); ?>" required>
    <br><br>

    <label>Color 2:</label>
    <input type="color" name="color2" value="<?php echo htmlspecialchars($c2); ?>" required>
    <br><br>

    <button type="submit">Generate</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    echo "<div style='width: 100%; height: 200px; 
          background: linear-gradient(to right, $c1, $c2);'>
          </div>";

    echo "<p>Color 1: $c1</p>";
    echo "<p>Color 2: $c2</p>";
}
?>

</body>
</html>