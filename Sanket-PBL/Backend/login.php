<?php
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = getDBConnection();
    
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];

    // Use prepared statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['name'];
            $_SESSION['user_email'] = $row['email'];

            echo "<script>
                    alert('Login successful!');
                    window.location.href='dashboard.php';
                  </script>";
        } else {
            echo "<script>alert('Invalid password!'); 
                  window.location.href='../public/login.html';
                  </script>";
        }
    } else {
        echo "<script>alert('No account found with this email!'); 
              window.location.href='../public/login.html';
              </script>";
    }
    
    $stmt->close();
    $conn->close();
}
?>
