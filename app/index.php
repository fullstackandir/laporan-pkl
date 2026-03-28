<?php
echo "<h1>CI/CD Kubernetes PHP SUCCESS </h1>";
echo "<p>Pod: " . gethostname() . "</p>";
echo "<p>IP: " . $_SERVER['SERVER_ADDR'] . "</p>";
echo "<p>Time: " . date("Y-m-d H:i:s") . "</p>";
?>