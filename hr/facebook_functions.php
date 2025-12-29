<?php
require_once 'facebook_config.php';

function postToFacebook($jobData) {
    try {
        // Get stored access token
        $access_token = getStoredAccessToken(); // You'll need to implement this
        
        if (!$access_token) {
            return ['success' => false, 'error' => 'No Facebook access token available'];
        }

        // Create the post message
        $message = "New Job Opening!\n\n" .
                  "Position: {$jobData['title']}\n" .
                  "Department: {$jobData['department']}\n\n" .
                  "Description:\n{$jobData['description']}\n\n" .
                  "Requirements:\n{$jobData['requirements']}\n\n" .
                  "Apply now at: " . getApplicationUrl($jobData['id']);

        // Make the API call to Facebook
        $ch = curl_init('https://graph.facebook.com/v18.0/me/feed');
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
            'message' => $message,
            'access_token' => $access_token
        ]));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200) {
            return ['success' => true];
        } else {
            return ['success' => false, 'error' => 'Facebook API error: ' . $response];
        }
    } catch (Exception $e) {
        return ['success' => false, 'error' => $e->getMessage()];
    }
}

function getApplicationUrl($jobId) {
    // Replace with your actual application URL
    return "https://yourdomain.com/apply.php?job_id=" . $jobId;
}

function getStoredAccessToken() {
    // Check if the session has a valid Facebook access token
    return $_SESSION['fb_access_token'] ?? null;
}

?>