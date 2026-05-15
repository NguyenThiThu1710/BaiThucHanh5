<?php
if (isset($_POST['name'])) {
    echo "POST: Chào " . htmlspecialchars($_POST['name']);
}

if (isset($_GET['name'])) {
    echo "GET: Chào " . htmlspecialchars($_GET['name']);
}
?>