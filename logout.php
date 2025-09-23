<?php
require '../blog/partials/header.php';
session_start();       // ✅ start session first
session_unset();       // ✅ remove all session variables
session_destroy();     // ✅ destroy the session

header('location: ' . ROOT_URL);
exit;
