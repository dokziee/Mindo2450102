
<?php

header("Content-Security-Policy: default-src 'self'; script-src 'self'; object-src 'none'; base-uri 'self'; form-action 'self'");

function e($value) {
    return htmlspecialchars(
        $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

function js($value) {
    return json_encode(
        $value,
        JSON_HEX_TAG | JSON_HEX_APOS |
        JSON_HEX_QUOT | JSON_HEX_AMP
    );
}

$value = $_POST['value'] ?? '';

$safeUrl = '';

if (filter_var($value, FILTER_VALIDATE_URL)) {
    $scheme = parse_url($value, PHP_URL_SCHEME);

    if (in_array(strtolower($scheme), ['http', 'https'], true)) {
        $safeUrl = $value;
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Four Destinations - CSP</title>
    <script src="script.js" defer></script>
</head>
<body>

<h2>Four Destinations, Four Escapes</h2>

<form method="POST">
    <label>Enter a value:</label><br>
    <input type="text" name="value" required>
    <button type="submit">Submit</button>
</form>

<hr>

<h3>1. Paragraph</h3>
<p><?php echo e($value); ?></p>

<h3>2. Quoted Attribute</h3>
<input type="text" value="<?php echo e($value); ?>">

<h3>3. Href Attribute</h3>
<a href="<?php echo e($safeUrl); ?>">Open Link</a>

<h3>4. JavaScript String</h3>

<div id="app" data-value="<?php echo e($value); ?>">
    JavaScript value is ready.
</div>

</body>
</html>
