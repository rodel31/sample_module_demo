<?php
$text = "";
$totalLetters = 0;
$uppercase = 0;
$lowercase = 0;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $text = $_POST["text"] ?? "";

    // Loop through each character
    for ($i = 0; $i < strlen($text); $i++) {
        $char = $text[$i];

        if (ctype_alpha($char)) {
            $totalLetters++;

            if (ctype_upper($char)) {
                $uppercase++;
            } elseif (ctype_lower($char)) {
                $lowercase++;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Count Letters and Case</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f6f9;
            padding: 40px;
        }
        .container {
            max-width: 500px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        textarea {
            width: 100%;
            height: 120px;
            padding: 10px;
            margin-bottom: 15px;
        }
        button {
            padding: 10px 15px;
            background: #2563eb;
            color: white;
            border: none;
            cursor: pointer;
        }
        .result {
            margin-top: 20px;
            background: #f1f5f9;
            padding: 15px;
            border-radius: 6px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Count Letters and Case</h2>

    <form method="POST">
        <textarea name="text" required><?php echo htmlspecialchars($text); ?></textarea>
        <button type="submit">Submit</button>
    </form>

    <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
        <div class="result">
            <p><strong>Total letters:</strong> <?php echo $totalLetters; ?></p>
            <p><strong>Uppercase:</strong> <?php echo $uppercase; ?></p>
            <p><strong>Lowercase:</strong> <?php echo $lowercase; ?></p>
        </div>
    <?php endif; ?>

</div>

</body>
</html>