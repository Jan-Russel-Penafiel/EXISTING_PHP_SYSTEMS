<?php
// Test script for file uploads
require_once 'config.php';

function testUploadDirectory() {
    $upload_dir = 'uploads/resumes/';
    
    // Check if directory exists and is writable
    if (!file_exists($upload_dir)) {
        echo "Creating upload directory...\n";
        if (!mkdir($upload_dir, 0755, true)) {
            echo "Failed to create upload directory!\n";
            return false;
        }
    }
    
    if (!is_writable($upload_dir)) {
        echo "Upload directory is not writable!\n";
        return false;
    }
    
    echo "Upload directory is ready and writable.\n";
    return true;
}

function testFileUpload() {
    $test_file = 'test.pdf';
    $upload_dir = 'uploads/resumes/';
    
    // Create test file
    file_put_contents($test_file, 'Test content');
    
    // Test upload
    $destination = $upload_dir . uniqid() . '_' . $test_file;
    if (move_uploaded_file($test_file, $destination)) {
        echo "File upload test successful.\n";
        unlink($destination);
        return true;
    } else {
        echo "File upload test failed!\n";
        return false;
    }
}

// Run tests
testUploadDirectory();
testFileUpload(); 