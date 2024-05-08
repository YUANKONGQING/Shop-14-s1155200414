<?php
require_once 'database.php';

function handleFileUpload($file) {
    // Make sure the file is uploaded without errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    // Get the ID of the last inserted row
    $db = new Database();
    $lastId = $db->getLastInsertId();
    if ($lastId === false) {
        return false;
    }

    // Build new filename
    $newFilename = $lastId . '.' . pathinfo($file['name'], PATHINFO_EXTENSION);

    // Define the path to the images directory
    $imagesDirectory = '/var/www/html/images/';

    // Resize the image
    $sourceImage = null;
    switch ($file['type']) {
        case 'image/jpeg':
            $sourceImage = imagecreatefromjpeg($file['tmp_name']);
            break;
        case 'image/png':
            $sourceImage = imagecreatefrompng($file['tmp_name']);
            break;
        case 'image/gif':
            $sourceImage = imagecreatefromgif($file['tmp_name']);
            break;
        default:
            return false; // Unsupported file type
    }

    // Check if image was created
    if (!$sourceImage) {
        return false;
    }

    // Create a new true color image with the desired dimensions
    $resizedImage = imagecreatetruecolor(376, 200);

    // Copy and resize the image
    imagecopyresampled($resizedImage, $sourceImage, 0, 0, 0, 0, 376, 200, imagesx($sourceImage), imagesy($sourceImage));

    // Save the resized image to the images directory
    switch ($file['type']) {
        case 'image/jpeg':
            imagejpeg($resizedImage, $imagesDirectory . $newFilename);
            break;
        case 'image/png':
            imagepng($resizedImage, $imagesDirectory . $newFilename);
            break;
        case 'image/gif':
            imagegif($resizedImage, $imagesDirectory . $newFilename);
            break;
    }

    // Free up memory
    imagedestroy($sourceImage);
    imagedestroy($resizedImage);

    // Return the web-accessible path of the new file
    return '/images/' . $newFilename;
}
?>
