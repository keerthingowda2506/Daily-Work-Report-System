<?php

namespace App\Controllers;

use App\Repositories\FileRepository;

class FileController
{
    private FileRepository $fileRepository;

    public function __construct()
    {
        $this->fileRepository = new FileRepository();
    }

    private function requireAdmin(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (
            empty($_SESSION['user_id']) ||
            ($_SESSION['role'] ?? '') !== 'admin'
        ) {
            http_response_code(403);
            exit('Access denied.');
        }
    }

    private function getVerifiedFile(int $id): array
    {
        if ($id <= 0) {
            http_response_code(400);
            exit('Invalid attachment ID.');
        }

        $file = $this->fileRepository->getFileById($id);

        if (!$file) {
            http_response_code(404);
            exit('Attachment not found.');
        }

        $allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/gif',
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
        ];

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $actualMime = $finfo->buffer($file['file_data']);

        if (!in_array($actualMime, $allowedTypes, true)) {
            http_response_code(415);
            exit('Unsupported attachment type.');
        }

        $file['actual_mime'] = $actualMime;

        return $file;
    }

    public function preview(int $id): void
    {
        $this->requireAdmin();

        $file = $this->getVerifiedFile($id);

        $imageTypes = [
            'image/jpeg',
            'image/png',
            'image/gif'
        ];

        if (!in_array($file['actual_mime'], $imageTypes, true)) {
            http_response_code(415);
            exit('Preview is available only for images.');
        }

        header('X-Content-Type-Options: nosniff');
        header('Content-Type: ' . $file['actual_mime']);
        header('Content-Length: ' . strlen($file['file_data']));
        header('Content-Disposition: inline');
        header('Cache-Control: private, no-store');

        echo $file['file_data'];
        exit;
    }

    public function download(int $id): void
    {
        $this->requireAdmin();

        $file = $this->getVerifiedFile($id);

        $filename = basename($file['original_filename']);

        header('X-Content-Type-Options: nosniff');
        header('Content-Type: ' . $file['actual_mime']);
        header('Content-Length: ' . strlen($file['file_data']));
        header(
            'Content-Disposition: attachment; filename="' .
            addcslashes($filename, '"\\') .
            '"; filename*=UTF-8\'\'' . rawurlencode($filename)
        );
        header('Cache-Control: private, no-store');

        echo $file['file_data'];
        exit;
    }
}
