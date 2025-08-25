<?php
session_start();
$submitMessage = $_SESSION['submit'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resume submit</title>
</head>

<body>
    <?php if (!$submitMessage): ?>
        <h1>Submit your resume</h1>
        <form action="resume.php" method="POST" enctype="multipart/form-data">
            <h2>Your Name</h2>
            <input id="name" type="name" name="name" style="margin: 0 5px 5px 5px"><br>

            <h2>Your Email</h2>
            <input id="email" type="email" name="email" autocomplete="email" style="margin: 0 5px 5px 5px"> <br>

            <h4 style="margin-bottom: 1px">Input your CV</h4>
            <input id="cv" type="file" name="file" accept="application/pdf" style="margin: 5px"><br>

            <button disabled id="submit" type="submit" style="margin: 5px">Send Resume</button>
        <?php else: ?>
            <h1> <?= htmlspecialchars($submitMessage) ?></h1>
        <?php endif; ?>
        </form>
        <script src="frontValidator.js"></script>
</body>

</html>