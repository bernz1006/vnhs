<?php
use Google\Auth\Credentials\ServiceAccountCredentials;
use Google\Auth\HttpHandler\HttpHandlerFactory;

require 'vendor/autoload.php';

// Connect to your database
$pdo = new PDO('mysql:host=localhost;dbname=event_db', 'root', '');

// Prepare SQL statement to select all device tokens from the database
$stmt = $pdo->prepare("SELECT token FROM device_tokens");

// Execute the SQL statement
$stmt->execute();

// Fetch all tokens from the database
$deviceTokens = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Check if any tokens were retrieved
if ($deviceTokens) {
    // Continue with your notification sending logic
    $credential = new ServiceAccountCredentials(
        "https://www.googleapis.com/auth/firebase.messaging",
        json_decode(file_get_contents("pcnhs-notifications-event-firebase-adminsdk-bd4hr-91605fc297.json"), true)
    );

    $token = $credential->fetchAuthToken(HttpHandlerFactory::build());

    foreach ($deviceTokens as $deviceToken) {
        $ch = curl_init("https://fcm.googleapis.com/v1/projects/pcnhs-notifications-event/messages:send");

        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer '.$token['access_token']
        ]);

        curl_setopt($ch, CURLOPT_POSTFIELDS, '{
            "message": {
              "token": "'.$deviceToken.'",
              "notification": {
               "title": "VNHS New Events",
          "body": "Hello, this is new events",
          "image": "./admin/images/logo.png"
              },
              "webpush": {
                "fcm_options": {
                  "link": "https://afe8-175-176-4-102.ngrok-free.app/vnhs_event/index.php?page=venue"
                }
              }
            }
          }');

        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);

        curl_close($ch);

        echo $response;
    }
} else {
    echo 'No device tokens found in the database';
}
?>
