<?php
// Use Composer autoload
require_once __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class User {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    /* =========================
       REGISTER USER
       ========================= */
    public function register($email, $password) {
        try {
            // Check if email exists
            $stmt = $this->conn->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows > 0) {
                $stmt->close();
                return "Email already registered!";
            }
            $stmt->close();

            // Hash password + generate verification code
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            $verificationCode = bin2hex(random_bytes(16));

            // Insert user
            $stmt = $this->conn->prepare(
                "INSERT INTO users (email, password, verification_code, is_verified) VALUES (?, ?, ?, 0)"
            );
            $stmt->bind_param("sss", $email, $hashedPassword, $verificationCode);

            if ($stmt->execute()) {
                $stmt->close();

                // Send verification email using PHPMailer
                $mail = new PHPMailer(true);
                try {
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com';
                    $mail->SMTPAuth = true;

                    // Use environment variables for credentials
                    $mail->Username = getenv('GMAIL_USER'); // e.g., 'yourgmail@gmail.com'
                    $mail->Password = getenv('GMAIL_APP_PASSWORD'); // App password
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port = 587;

                    $mail->setFrom(getenv('GMAIL_USER'), 'Email Auth System');
                    $mail->addAddress($email);

                    $verificationLink = "http://localhost/php-email-auth/index.php?action=verify&code=$verificationCode";

                    $mail->isHTML(true);
                    $mail->Subject = 'Verify Your Email';
                    $mail->Body = "
                        <h3>Email Verification</h3>
                        <p>Click below to verify your account:</p>
                        <a href='$verificationLink'>Verify Account</a>
                    ";

                    $mail->send();
                    return true;
                } catch (Exception $e) {
                    return "Mailer Error: {$mail->ErrorInfo}";
                }

            } else {
                $stmt->close();
                return "Registration failed.";
            }
        } catch (\Exception $e) {
            return "Error: " . $e->getMessage();
        }
    }

    /* =========================
       VERIFY ACCOUNT
       ========================= */
    public function verify($code) {
        try {
            $stmt = $this->conn->prepare(
                "UPDATE users SET is_verified = 1 WHERE verification_code = ?"
            );
            $stmt->bind_param("s", $code);
            $stmt->execute();
            $affectedRows = $stmt->affected_rows;
            $stmt->close();
            return $affectedRows > 0;
        } catch (\Exception $e) {
            return false;
        }
    }

    /* =========================
       LOGIN USER
       ========================= */
    public function login($email, $password) {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();
                $stmt->close();

                if (password_verify($password, $user['password'])) {
                    if ($user['is_verified'] == 1) {
                        return $user;
                    } else {
                        return "Please verify your email first.";
                    }
                } else {
                    return "Incorrect password.";
                }
            }
            $stmt->close();
            return "Email not found.";
        } catch (\Exception $e) {
            return "Error: " . $e->getMessage();
        }
    }
}