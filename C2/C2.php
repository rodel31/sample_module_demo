<?php
$c1 = '#ff0000';
$c2 = '#0000ff';
$generated = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $c1 = $_POST['color1'] ?? '#ff0000';
    $c2 = $_POST['color2'] ?? '#0000ff';
    $generated = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gradient Generator</title>

<style>
    body {
        margin: 0;
        font-family: 'Segoe UI', Tahoma, sans-serif;
        background: linear-gradient(135deg, #667eea, #764ba2);
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .card {
        background: #ffffff;
        padding: 30px;
        border-radius: 16px;
        width: 360px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        text-align: center;
    }

    h2 {
        margin-bottom: 25px;
        color: #333;
    }

    .form-group {
        margin-bottom: 20px;
        text-align: left;
    }

    label {
        font-weight: 600;
        display: block;
        margin-bottom: 8px;
        color: #555;
    }

    input[type="color"] {
        width: 100%;
        height: 50px;
        border: none;
        cursor: pointer;
        border-radius: 8px;
    }

    button {
        width: 100%;
        padding: 12px;
        border: none;
        border-radius: 10px;
        background: #667eea;
        color: white;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s ease;
    }

    button:hover {
        background: #5a67d8;
        transform: translateY(-2px);
} 
/* <style> */
    .preview {
        margin-top: 25px;
        height: 180px;
        border-radius: 12px;
        border: 1px solid #eee;
    }

    .result-text {
        margin-top: 12px;
        font-size: 14px;
        color: #444;
    }

</style>
</head>
<body>

<div class="card">
    <h2>Gradient Generator</h2>

    <form method="POST">
        <div class="form-group">
            <label>Color 1</label>
            <input type="color" name="color1" value="<?php echo htmlspecialchars($c1); ?>">
        </div>

        <div class="form-group">
            <label>Color 2</label>
            <input type="color" name="color2" value="<?php echo htmlspecialchars($c2); ?>">
        </div>

        <button type="submit">Generate</button>
    </form>

    <?php if ($generated): ?>
        <div class="preview"
            style="background: linear-gradient(to right, <?php echo $c1; ?>, <?php echo $c2; ?>);">
        </div>

        <div class="result-text">
            <strong>Color1:</strong> <?php echo $c1; ?> |
            <strong>Color2:</strong> <?php echo $c2; ?>
        </div>
    <?php endif; ?>

</div>

</body>
</html>
