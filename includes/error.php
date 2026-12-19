<?php
// The main area of the error page. render_error() in helpers.php prints the
// header before this file and the footer after it.
// Uses $errorTitle and $message from render_error().
?>
<main id="main" class="container">
    <h1><?= e($errorTitle) ?></h1>
    <p><?= e($message) ?></p>
    <p><a class="btn btn-primary" href="index.php">Go to the home page</a></p>
</main>
