<h1>Guest Comments</h1>

<?php
	$lines = file('data.txt');
	foreach ($lines as $line) {
		echo "<p>Comment: " . $line . "</p>";
	}
?>