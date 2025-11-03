<?php
require 'vendor/autoload.php';

use Aws\S3\S3Client;
use Aws\Exception\AwsException;

define('BUCKET_NAME', 'cc-lab4-pub-k1'); 
define('REGION', 'eu-central-1');            

// S3 client initialization 
$s3 = new S3Client([
    'version' => 'latest',
    'region'  => REGION,
]);

// connect to db
$db = new PDO('sqlite:uploads.db');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['fileToUpload'])) {
    $file = $_FILES['fileToUpload']['tmp_name'];
    $originalName = $_FILES['fileToUpload']['name'];

    // unique name (timestamp + random)
    $uniqueName = time() . '_' . bin2hex(random_bytes(4)) . '_' . basename($originalName);
    $destinationKey = 'avatars/' . $uniqueName;

    try {
        $result = $s3->putObject([
            'Bucket'     => BUCKET_NAME,
            'Key'        => $destinationKey,
            'SourceFile' => $file,
            'ACL'        => 'public-read', 
        ]);

        $url = $result['ObjectURL'];

        // Save to db
        $stmt = $db->prepare("
            INSERT INTO uploads (original_name, stored_name, url)
            VALUES (:original_name, :stored_name, :url)
        ");
        $stmt->execute([
            ':original_name' => $originalName,
            ':stored_name'   => $uniqueName,
            ':url'           => $url,
        ]);

        echo "<p>✅ File uploaded successfully!</p>";
        echo "<p>URL: <a href='$url' target='_blank'>$url</a></p>";
        echo "<p><a href='list.php'>View uploaded files</a></p>";

    } catch (AwsException $e) {
        echo "❌ Error uploading file: " . $e->getMessage();
    }
}
