<!-- ✅ index.php (modified with working Google Login) -->
<?php
session_start();
require_once 'vendor/autoload.php'; // Google Client Library
require_once 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['credential'])) {
    $id_token = $_POST['credential'];
    
    $client = new Google_Client(['client_id' => '881702339697-sceotibt520jio9qht1968uedl0bu9ql.apps.googleusercontent.com']);
    $payload = $client->verifyIdToken($id_token);

    if ($payload) {
        $email = $payload['email'];
        $name = $payload['name'];
        $names = explode(" ", $name);
        $firstName = $names[0];
        $lastName = isset($names[1]) ? $names[1] : '';

        $_SESSION['email'] = $email;

        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res->num_rows === 0) {
            $insert = $conn->prepare("INSERT INTO users (firstName, lastName, email, password) VALUES (?, ?, ?, '')");
            $insert->bind_param("sss", $firstName, $lastName, $email);
            $insert->execute();
        }

        echo "<script>window.location.href='TumorTracker.html';</script>";
        exit();
    } else {
        echo "Invalid Google login.";
    }
}
?>

