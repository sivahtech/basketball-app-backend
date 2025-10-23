<?php

use Google\Client;
use GuzzleHttp\Client as HttpClient;
use GuzzleHttp\Exception\ClientException;
use App\Models\Notification;


if (!function_exists('getFirebaseAccessToken')) {
    function getFirebaseAccessToken()
    {
        $client = new Client();
        $client->setAuthConfig(storage_path('app/cbb-draft-app-firebase-adminsdk-fbsvc-3b00569ec3.json'));
        $client->addScope('https://www.googleapis.com/auth/firebase.messaging');

        if ($client->isAccessTokenExpired()) {
            $client->fetchAccessTokenWithAssertion();
        }

        return $client->getAccessToken()['access_token'];
    }
}

if (!function_exists('sendFirebaseNotification')) {
    function sendFirebaseNotification($targetFcmToken, $title, $body, $user_id, $type)
    {
        $accessToken = getFirebaseAccessToken();
        $projectId = env('FIREBASE_PROJECT_ID');

        $http = new HttpClient();

        try {

            $response = $http->post("https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send", [
                'headers' => [
                    'Authorization' => 'Bearer ' . $accessToken,
                    'Content-Type'  => 'application/json',
                ],
                'json' => [
                    'message' => [
                        'token' => $targetFcmToken,
                        'notification' => [
                            'title' => $title,
                            'body'  => $body,
                        ],
                    ]
                ]
            ]);

            $notify = Notification::create([
                'user_id' => $user_id,
                'title'   => $title,
                'body'    => $body,
                'type'    => $type,
                'is_read' => 0
            ]);

            return json_decode($response->getBody(), true);
        }

        catch (\GuzzleHttp\Exception\ClientException $e) {
            $responseBody = $e->getResponse() ? (string) $e->getResponse()->getBody() : null;
            return [
                'status' => 'error',
                'message' => 'Client error',
                'details' => $responseBody
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
        }
    }
}

