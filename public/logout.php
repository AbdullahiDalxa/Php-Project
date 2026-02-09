<?php
session_start();
// Waxaan tirtiraynaa dhamaan xogta session-ka
session_unset();
session_destroy();

// Waxaan u celinaynaa bogga Login-ka
header("Location: login.php");
exit();