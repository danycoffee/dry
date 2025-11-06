<h1>Thank you for your comment!</h1>

<?php
	$file = 'data.txt';
	$content = $_GET['comment'] . PHP_EOL;
	file_put_contents($file, $content, FILE_APPEND);

    include 'view.php';

    include 'form.html';
?>