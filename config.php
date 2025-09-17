<?php
require 'vendor/autoload.php'; // Load AWS SDK

use Aws\SecretsManager\SecretsManagerClient;
use Aws\Exception\AwsException;

$client = new SecretsManagerClient([
    'version' => 'latest',
    'region'  => 'us-east-1', // Change your region
]);

$secretName = 'UMS/WebApp/DBCredentials';

try {
    $result = $client->getSecretValue(['SecretId' => $secretName]);
} catch (AwsException $e) {
    echo "Error: " . $e->getAwsErrorMessage(); die();
}

$secret = $result['SecretString'];
$credentials = json_decode($secret, true);

$host = $credentials['host'];
$username = $credentials['username'];
$password = $credentials['password'];
$dbname = $credentials['dbname'];

// Create connection
$db = new mysqli($host, $username, $password, $dbname);
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}
?>