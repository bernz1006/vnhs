<?php
/* 
https://fcm.googleapis.com//v1/projects/<YOUR-PROJECT-ID>/messages:send
Content-Type: application/json
Authorization: bearer <YOUR-ACCESS-TOKEN>

{
  "message": {
    "token": "eEz-Q2sG8nQ:APA91bHJQRT0JJ...",
    "notification": {
      "title": "Background Message Title",
      "body": "Background message body"
    },
    "webpush": {
      "fcm_options": {
        "link": "https://dummypage.com"
      }
    }
  }
}
 */

use Google\Auth\Credentials\ServiceAccountCredentials;
use Google\Auth\HttpHandler\HttpHandlerFactory;

require 'vendor/autoload.php';

$credential = new ServiceAccountCredentials(
    "https://www.googleapis.com/auth/firebase.messaging",
    json_decode(file_get_contents("pcnhs-notifications-event-firebase-adminsdk-bd4hr-91605fc297.json"), true)
);

$token = $credential->fetchAuthToken(HttpHandlerFactory::build());

$ch = curl_init("https://fcm.googleapis.com/v1/projects/pcnhs-notifications-event/messages:send");

curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Bearer '.$token['access_token']
]);

curl_setopt($ch, CURLOPT_POSTFIELDS, '{
  "message": {
    "token": "dyXJpSyRwhvlWk2hXq-waY:APA91bFOEuhJeDJqc0uTxyOlc3hR-9rn6mVDkrmfhlHHEzX62Y7vPDmZ9xnSyPPjWKTdo1nuLlPYToGXhYd55HYYCdmXNfvN2Z0j4EpB95o5tzdk3a4P7tvMLnzwIP-vyBVAQL3Z4ZjZ",
    "notification": {
      "title": "HI, Trisha",
      "body": "Love na love po kita",
      "image": "https://scontent.fmnl34-1.fna.fbcdn.net/v/t39.30808-1/295990560_3241111239486504_4814966187865812344_n.jpg?stp=dst-jpg_p200x200&_nc_cat=102&ccb=1-7&_nc_sid=5f2048&_nc_eui2=AeFxLKFdHDqNc6LWEs6aXj1viOgvpUMfqe2I6C-lQx-p7WTY1r5QGmtKZTUILZR2K0oSxCAG4_Am9o0mZOeRP2h1&_nc_ohc=u-AtjkTXWWwAX8b6IkK&_nc_ht=scontent.fmnl34-1.fna&oh=00_AfDPzX0YhD-2UAXICQB4GisBVfR1IW9dyc5ttALuZw-Pfw&oe=65F47A14"
    },
    "webpush": {
      "fcm_options": {
        "link": "http://localhost/pcnhs_event/index.php?page=venue"
      }
    }
  }
  }');

  curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "post");

  $response = curl_exec($ch);

  curl_close($ch);

  echo $response;