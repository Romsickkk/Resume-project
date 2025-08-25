<?php

namespace App;

require_once __DIR__ . '/DBUpload.php';
require_once __DIR__ . '/Validator.php';

use App\DBUpload;
use App\Validator;

class ResumeUploader
{

    private string $uploadDir;
    private  DBUpload $upload;
    private Validator $validator;

    /**
     * Class constructor.
     */
    public function __construct(string $uploadDir = 'uploads/')
    {
        $this->uploadDir = rtrim($uploadDir, '/') . '/';
        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }
        $this->upload = new DBUpload();
        $this->validator = new Validator();
    }

    public function upload(array $postData, array $fileData): bool
    {


        $_SESSION['name'] = $postData['name'] ?? '';
        $_SESSION['email'] = $postData['email'] ?? '';

        $rules = [
            'name'  => ['required', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
        ];
        if (!$this->validator->validate($postData, $rules)) {
            $_SESSION['errors'] = $this->validator->errors();
            return false;
        }

        if (!isset($fileData['file']) || $fileData['file']['error'] !== 0) {
            $_SESSION['errors']['file'][] = 'File upload error';
            return false;
        }


        $file = $fileData['file'];

        // Type check
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if ($mime !== 'application/pdf') {
            return false;
        }

        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        if ($mime !== 'application/pdf' || strtolower($ext) !== 'pdf') {
            $_SESSION['errors']['file'][] = 'File must be PDF';
            return false;
        }

        $uniqueName = uniqid('cv_', true) . '.pdf';
        $destination = $this->uploadDir . $uniqueName;

        if (move_uploaded_file($file['tmp_name'], $destination)) {
            $_SESSION['file'] = $uniqueName;
            $_SESSION['submit'] = true;

            $this->upload->saveResume($postData['name'], $postData['email'], $uniqueName);
            return true;
        }
        return false;
    }
}
