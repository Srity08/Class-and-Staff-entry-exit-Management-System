<<<<<<< HEAD
<?php
session_start();
$_SESSION = [];
session_destroy();
header('Location: index.php');
exit;
=======

<?php
session_start();

$_SESSION = [];

session_destroy();

header("Location: index.php");
exit;
?>
>>>>>>> 642846400ae202611d93c518e3934fd2b0b7d28e
