<?php
// utils/email_helper.php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class EmailHelper {
    public static function sendActivationEmail($email, $name, $activation_token) {
        // Load PHPMailer classes
        require_once __DIR__ . '/../PHPMailer/src/Exception.php';
        require_once __DIR__ . '/../PHPMailer/src/PHPMailer.php';
        require_once __DIR__ . '/../PHPMailer/src/SMTP.php';
        
        $mail = new PHPMailer(true);
        
        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'devadewanthi@gmail.com'; // Email pengirim
            $mail->Password   = 'rvls ypzv pwft giuy'; // Ganti dengan App Password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;
            
            // Recipients
            $mail->setFrom('devadewanthi@gmail.com', 'Kumpulan Resep');
            $mail->addAddress($email, $name); // Email penerima
            $mail->addReplyTo('devadewanthi@gmail.com', 'Kumpulan Resep');
            
            // Content
            $mail->isHTML(true);
            $mail->Subject = 'Aktivasi Akun Chef - Kumpulan Resep';
            
            $activation_link = "http://localhost/resep/activate.php?token=" . $activation_token;
            $mail->Body = "
                <!DOCTYPE html>
                <html>
                <head>
                    <style>
                        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                        .header { background: #4CAF50; color: white; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
                        .content { background: #f9f9f9; padding: 20px; border-radius: 0 0 5px 5px; }
                        .button { background: #4CAF50; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; display: inline-block; margin: 15px 0; }
                        .footer { margin-top: 20px; padding-top: 20px; border-top: 1px solid #ddd; color: #666; }
                    </style>
                </head>
                <body>
                    <div class='container'>
                        <div class='header'>
                            <h1>🎉 Selamat Datang Chef!</h1>
                        </div>
                        <div class='content'>
                            <h2>Halo " . htmlspecialchars($name) . "!</h2>
                            <p>Terima kasih telah mendaftar sebagai Chef kontributor di <strong>Kumpulan Resep</strong>.</p>
                            <p>Akun Anda hampir aktif. Silakan klik tombol berikut untuk mengaktifkan akun:</p>
                            
                            <p style='text-align: center;'>
                                <a href='" . $activation_link . "' class='button'>🔓 AKTIVASI AKUN SAYA</a>
                            </p>
                            
                            <p>Atau copy paste link berikut di browser Anda:</p>
                            <p style='background: #f0f0f0; padding: 10px; border-radius: 3px; word-break: break-all;'>
                                <a href='" . $activation_link . "'>" . $activation_link . "</a>
                            </p>
                            
                            <div class='footer'>
                                <p><strong>⚠️ Perhatian:</strong> Tautan aktivasi ini akan kadaluarsa dalam <strong>24 jam</strong>.</p>
                                <p>Jika Anda tidak merasa mendaftar, abaikan email ini.</p>
                                <br>
                                <p>Salam hangat,<br><strong>Tim Kumpulan Resep</strong></p>
                            </div>
                        </div>
                    </div>
                </body>
                </html>
            ";
            
            $mail->AltBody = "Halo " . $name . "! Aktivasi akun Kumpulan Resep Anda: " . $activation_link . " - Link berlaku 24 jam.";
            
            $mail->send();
            
            // Log keberhasilan
            self::logEmail("SUCCESS", $email, $activation_token, 'activation');
            return true;
            
        } catch (Exception $e) {
            // Log error
            self::logEmail("ERROR", $email, $activation_token, 'activation', $mail->ErrorInfo);
            return false;
        }
    }

    public static function sendPasswordResetEmail($email, $name, $reset_token) {
        // Load PHPMailer classes
        require_once __DIR__ . '/../PHPMailer/src/Exception.php';
        require_once __DIR__ . '/../PHPMailer/src/PHPMailer.php';
        require_once __DIR__ . '/../PHPMailer/src/SMTP.php';
        
        $mail = new PHPMailer(true);
        
        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'devadewanthi@gmail.com';
            $mail->Password   = 'rvls ypzv pwft giuy'; // Ganti dengan App Password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;
            
            // Recipients
            $mail->setFrom('devadewanthi@gmail.com', 'Kumpulan Resep');
            $mail->addAddress($email, $name);
            $mail->addReplyTo('devadewanthi@gmail.com', 'Kumpulan Resep');
            
            // Content
            $mail->isHTML(true);
            $mail->Subject = 'Reset Password - Kumpulan Resep';
            
            $reset_link = "http://localhost/resep/reset_password.php?token=" . $reset_token;
            $mail->Body = "
                <!DOCTYPE html>
                <html>
                <head>
                    <style>
                        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                        .header { background: #ff6b6b; color: white; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
                        .content { background: #f9f9f9; padding: 20px; border-radius: 0 0 5px 5px; }
                        .button { background: #ff6b6b; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; display: inline-block; margin: 15px 0; }
                        .footer { margin-top: 20px; padding-top: 20px; border-top: 1px solid #ddd; color: #666; }
                    </style>
                </head>
                <body>
                    <div class='container'>
                        <div class='header'>
                            <h1>🔐 Reset Password</h1>
                        </div>
                        <div class='content'>
                            <h2>Halo " . htmlspecialchars($name) . "!</h2>
                            <p>Kami menerima permintaan reset password untuk akun Anda di <strong>Kumpulan Resep</strong>.</p>
                            <p>Silakan klik tombol berikut untuk membuat password baru:</p>
                            
                            <p style='text-align: center;'>
                                <a href='" . $reset_link . "' class='button'>🔄 RESET PASSWORD</a>
                            </p>
                            
                            <p>Atau copy paste link berikut di browser Anda:</p>
                            <p style='background: #f0f0f0; padding: 10px; border-radius: 3px; word-break: break-all;'>
                                <a href='" . $reset_link . "'>" . $reset_link . "</a>
                            </p>
                            
                            <div class='footer'>
                                <p><strong>⚠️ Perhatian:</strong> Tautan reset password ini akan kadaluarsa dalam <strong>1 jam</strong>.</p>
                                <p>Jika Anda tidak meminta reset password, abaikan email ini.</p>
                                <br>
                                <p>Salam hangat,<br><strong>Tim Kumpulan Resep</strong></p>
                            </div>
                        </div>
                    </div>
                </body>
                </html>
            ";
            
            $mail->AltBody = "Reset password Kumpulan Resep: " . $reset_link . " - Link berlaku 1 jam.";
            
            $mail->send();
            
            // Log keberhasilan
            self::logEmail("SUCCESS", $email, $reset_token, 'reset');
            return true;
            
        } catch (Exception $e) {
            // Log error
            self::logEmail("ERROR", $email, $reset_token, 'reset', $mail->ErrorInfo);
            return false;
        }
    }

    private static function logEmail($status, $email, $token, $type, $error = '') {
        $log_file = __DIR__ . '/../email_log.txt';
        $timestamp = date('Y-m-d H:i:s');
        
        $log_message = "[$timestamp] $type EMAIL - Status: $status\n";
        $log_message .= "To: $email\n";
        $log_message .= "Token: $token\n";
        if ($error) {
            $log_message .= "Error: $error\n";
        }
        $log_message .= "----------------------------------------\n";
        
        file_put_contents($log_file, $log_message, FILE_APPEND);
    }
}
?>