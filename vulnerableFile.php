<?php
// DELIBERATELY VULNERABLE PHP CODE FOR SECURITY TESTING ONLY
// DO NOT USE IN PRODUCTION - CONTAINS INTENTIONAL SECURITY FLAWS

session_start();

// Vulnerable: Hardcoded credentials
$db_host = "localhost";
$db_user = "root";
$db_pass = "password123";
$db_name = "testdb";

// Vulnerable: No input validation, SQL Injection
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Vulnerable: SQL Injection in login
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // SQL Injection vulnerability - no prepared statements
    $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) > 0) {
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $username;
        echo "Login successful!";
    } else {
        echo "Login failed!";
    }
}

// Vulnerable: XSS (Cross-Site Scripting)
if (isset($_GET['message'])) {
    echo "<div class='alert'>" . $_GET['message'] . "</div>";
}

// Vulnerable: Command Injection
if (isset($_POST['ping'])) {
    $host = $_POST['host'];
    // Direct command execution without sanitization
    $output = shell_exec("ping -c 4 " . $host);
    echo "<pre>" . $output . "</pre>";
}

// Vulnerable: File Inclusion
if (isset($_GET['page'])) {
    $page = $_GET['page'];
    // Local File Inclusion vulnerability
    include($page . ".php");
}

// Vulnerable: Insecure file upload
if (isset($_FILES['upload'])) {
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["upload"]["name"]);
    
    // No file type validation
    if (move_uploaded_file($_FILES["upload"]["tmp_name"], $target_file)) {
        echo "File uploaded successfully: " . $target_file;
    }
}

// Vulnerable: Insecure Direct Object Reference (IDOR)
if (isset($_GET['user_id'])) {
    $user_id = $_GET['user_id'];
    // No authorization check
    $query = "SELECT * FROM users WHERE id = $user_id";
    $result = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($result);
    
    echo "User data: " . print_r($user, true);
}

// Vulnerable: Weak password hashing
if (isset($_POST['register'])) {
    $new_username = $_POST['new_username'];
    $new_password = $_POST['new_password'];
    
    // Using MD5 for password hashing (weak)
    $hashed_password = md5($new_password);
    
    $query = "INSERT INTO users (username, password) VALUES ('$new_username', '$hashed_password')";
    mysqli_query($conn, $query);
}

// Vulnerable: Unserialize from user input
if (isset($_POST['data'])) {
    $data = $_POST['data'];
    // Insecure deserialization
    $obj = unserialize($data);
    echo "Data unserialized: " . print_r($obj, true);
}

// Vulnerable: XML External Entity (XXE)
if (isset($_POST['xml'])) {
    $xml = $_POST['xml'];
    // XXE vulnerability
    $dom = new DOMDocument();
    $dom->loadXML($xml, LIBXML_NOENT | LIBXML_DTDLOAD);
    echo $dom->saveXML();
}

// Vulnerable: Open Redirect
if (isset($_GET['redirect'])) {
    $redirect_url = $_GET['redirect'];
    // No validation of redirect URL
    header("Location: " . $redirect_url);
    exit();
}

// Vulnerable: Path Traversal
if (isset($_GET['file'])) {
    $file = $_GET['file'];
    // No path sanitization
    $content = file_get_contents($file);
    echo "<pre>" . $content . "</pre>";
}

// Vulnerable: CSRF - No token validation
if (isset($_POST['delete_account'])) {
    $user_id = $_SESSION['user_id'];
    $query = "DELETE FROM users WHERE id = $user_id";
    mysqli_query($conn, $query);
    echo "Account deleted!";
}

// Vulnerable: Information disclosure
if (isset($_GET['debug'])) {
    phpinfo();
    print_r($_SERVER);
    print_r($_SESSION);
}

// Vulnerable: Weak session management
if (isset($_GET['new_session'])) {
    // Predictable session ID
    session_id(md5($_GET['username']));
    session_start();
}

// Vulnerable: SQL Injection in search
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $query = "SELECT * FROM products WHERE name LIKE '%$search%'";
    $result = mysqli_query($conn, $query);
    
    while ($row = mysqli_fetch_assoc($result)) {
        echo $row['name'] . "<br>";
    }
}

// Vulnerable: eval() usage
if (isset($_POST['calc'])) {
    $expression = $_POST['expression'];
    // Code injection through eval
    $result = eval("return " . $expression . ";");
    echo "Result: " . $result;
}

// Vulnerable: Exposed backup files
if (isset($_GET['backup'])) {
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="database_backup.sql"');
    readfile('/var/backups/database.sql');
}

// Vulnerable: No rate limiting on password reset
if (isset($_POST['reset_password'])) {
    $email = $_POST['email'];
    $token = md5(rand());
    
    $query = "UPDATE users SET reset_token = '$token' WHERE email = '$email'";
    mysqli_query($conn, $query);
    
    // Send email (simulated)
    echo "Password reset link sent to " . $email;
}

// Vulnerable: Exposed API keys
$api_key = "sk_live_51HxYz2K3L4m5N6o7P8q9R0s1T2u3V4w5X6y7Z8a9B0c1D2e3F4g5H6i7J";
$secret_key = "wh_secret_abcdef123456789";

// Vulnerable: Timing attack on token comparison
if (isset($_POST['token'])) {
    $user_token = $_POST['token'];
    $valid_token = "secret_token_12345";
    
    // Vulnerable string comparison
    if ($user_token == $valid_token) {
        echo "Token valid!";
    } else {
        echo "Token invalid!";
    }
}

// Vulnerable: Directory listing enabled
if (isset($_GET['list_files'])) {
    $dir = $_GET['dir'];
    $files = scandir($dir);
    print_r($files);
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Vulnerable Test Application</title>
</head>
<body>
    <h1>Vulnerable PHP Application - FOR TESTING ONLY</h1>
    
    <!-- Vulnerable: Inline JavaScript with user input -->
    <script>
        var username = "<?php echo $_GET['name'] ?? ''; ?>";
        console.log("Welcome " + username);
    </script>
    
    <form method="POST">
        <input type="text" name="username" placeholder="Username">
        <input type="password" name="password" placeholder="Password">
        <button type="submit" name="login">Login</button>
    </form>
    
    <form method="POST">
        <input type="text" name="host" placeholder="Host to ping">
        <button type="submit" name="ping">Ping</button>
    </form>
    
    <form method="POST" enctype="multipart/form-data">
        <input type="file" name="upload">
        <button type="submit">Upload File</button>
    </form>
</body>
</html>