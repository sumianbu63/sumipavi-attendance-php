<?php
// Employee photo upload: JPG or PNG only, under 2 MB
const PHOTO_DIR = __DIR__ . '/../uploads/';
const PHOTO_MAX = 2 * 1024 * 1024;

// True when the upload is bigger than PHP's post_max_size
function postTooLarge(): bool {
    return empty($_POST) && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 0;
}

// Returns an error message, or '' when the file is fine or no file was chosen
function photoError(?array $file): string {
    $err = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($err === UPLOAD_ERR_NO_FILE) return '';
    if ($err === UPLOAD_ERR_INI_SIZE || $err === UPLOAD_ERR_FORM_SIZE) return 'Photo must be under 2 MB.';
    if ($err !== UPLOAD_ERR_OK) return 'Photo upload failed. Please try again.';
    if ($file['size'] >= PHOTO_MAX) return 'Photo must be under 2 MB.';
    if (photoExtension($file['tmp_name']) === null) return 'Only JPG and PNG photos are allowed.';
    return '';
}

// Checks the real file content, not the file name
function photoExtension(string $path): ?string {
    $type = (new finfo(FILEINFO_MIME_TYPE))->file($path);
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
    return isset($allowed[$type]) && getimagesize($path) !== false ? $allowed[$type] : null;
}

// Call only after photoError() returned ''. Returns the new file name, or null.
function savePhoto(?array $file): ?string {
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) return null;
    $name = bin2hex(random_bytes(16)) . '.' . photoExtension($file['tmp_name']);
    if (!move_uploaded_file($file['tmp_name'], PHOTO_DIR . $name)) {
        error_log('Could not move uploaded photo');
        return null;
    }
    return $name;
}

function deletePhoto(?string $name): void {
    if ($name && is_file(PHOTO_DIR . basename($name))) {
        unlink(PHOTO_DIR . basename($name));
    }
}
