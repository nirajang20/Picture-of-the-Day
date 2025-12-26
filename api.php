<?php
// Set the content type to JSON
header('Content-Type: application/json');
$apiKey = 'USE YOUR API KEY HERE'; 
$apiUrl = 'https://api.nasa.gov/planetary/apod?api_key=' . $apiKey;
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
curl_setopt($ch, CURLOPT_USERAGENT, 'My-Picture-Of-The-Day-App');
$result = curl_exec($ch);
if (curl_errno($ch)) {
    http_response_code(500);
    echo json_encode(['error' => true, 'message' => 'Failed to connect to the NASA API: ' . curl_error($ch)]);
} else {
    json_decode($result);
    if (json_last_error() === JSON_ERROR_NONE) {
        http_response_code(200);
        echo $result;
    } else {
        http_response_code(502);
        echo json_encode(['error' => true, 'message' => 'Received an invalid response from the NASA API.']);
    }
}
curl_close($ch);
?>