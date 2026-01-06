<?php
if (isset($_POST['submit'])) {

    $user_input = $_POST['message'];

    $safe_input = htmlspecialchars($user_input, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>XSS Assignment</title>
</head>
<body>

<h2>XSS Protection Example</h2>

<form method="post">
    <input type="text" name="message">
    <button type="submit" name="submit">Send</button>
</form>

<br>

<?php
if (isset($safe_input)) {
    echo "Output:<br>";
    echo $safe_input;  
}
?>
</body>
</html>