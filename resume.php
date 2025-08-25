<?php

session_start();
require_once 'ResumeUploader.php';

use App\ResumeUploader;

$resumeUploader = new ResumeUploader();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $success = $resumeUploader->upload($_POST, $_FILES);

    $_SESSION['submit'] = $success ? 'Resume added successfully' : 'Resume add error';
    header('Location: index.php');
    exit;
}