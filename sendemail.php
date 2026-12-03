<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require "vendor/autoload.php";

// Get form values
$companyname    = $_POST["companyname"]   ?? '';
$companyaddress = $_POST["companyaddress"] ?? '';
$companyemail   = $_POST["companyemail"]  ?? '';
$companynumber  = $_POST["companynumber"] ?? '';
$sendername     = $_POST["sendername"]    ?? '';
$gender         = $_POST["gender"]        ?? '';
$messagebody    = $_POST["message"]       ?? '';

$mail = new PHPMailer(true);

try {
    // SMTP configuration
    $mail->isSMTP();
    $mail->Host       = "smtp.gmail.com";
    $mail->SMTPAuth   = true;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    // Gmail credentials (sender)
    $mail->Username = "agromarenterprises2015@gmail.com";
    $mail->Password = "sngrftznduwwxwit"; // Gmail App Password

    // Email setup
    $mail->setFrom($companyemail ?: "agromarenterprises2015@gmail.com", $companyname ?: "Website Form");
    $mail->addAddress("agromarenterprises2015@gmail.com", "Agromar Enterprises");

    // Embed company logo
    $mail->AddEmbeddedImage('img/Logo.png', 'companylogo');

    // Handle file attachment (if any)
    if (!empty($_FILES['attachment']['name'])) {
        $uploadPath = $_FILES['attachment']['tmp_name'];
        $uploadName = $_FILES['attachment']['name'];
        $mail->addAttachment($uploadPath, $uploadName);
    }

    $mail->isHTML(true);
    $mail->Subject = "NEW COMPANY SUBMISSION from $companyname";

    // HTML Email Body
    $mail->Body = "
<div style='font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 30px;'>
  <div style='max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); overflow: hidden;'>

    <div style='background-color: rgba(85, 107, 47, 0.9); color: #ffffff; padding: 20px; text-align: center; display: flex; align-items: center; justify-content: center; gap: 10px;'>
      <img src='cid:companylogo' alt='Company Logo' style='max-width:50px; height:auto;'>
      <h2 style='margin:0; font-size:20px; letter-spacing:1px;'>NEW COMPANY SUBMISSION</h2>
    </div>

    <div style='padding: 25px 30px; color: #333;'>
      <p style='font-size:16px; margin-bottom:10px;'>
        <strong style='color:#e60000;'>From:</strong> {$companyname}
      </p>

      <table style='width:100%; border-collapse:collapse; font-size:15px;'>
        <tr><td style='padding:8px 0;'><strong>Company Name:</strong></td><td>{$companyname}</td></tr>
        <tr><td style='padding:8px 0;'><strong>Address:</strong></td><td>{$companyaddress}</td></tr>
        <tr><td style='padding:8px 0;'><strong>Email:</strong></td><td>{$companyemail}</td></tr>
        <tr><td style='padding:8px 0;'><strong>Phone Number:</strong></td><td>{$companynumber}</td></tr>
        <tr><td style='padding:8px 0;'><strong>Sender Name:</strong></td><td>{$sendername}</td></tr>
        <tr><td style='padding:8px 0;'><strong>Gender:</strong></td><td>{$gender}</td></tr>
      </table>

      <div style='margin-top:15px;'>
        <p style='font-size:15px;'><strong>Message:</strong></p>
        <div style='background:#f9f9f9; padding:15px; border-left:4px solid rgba(191, 194, 28, 0.863); border-radius:8px; font-size:15px; line-height:1.5;'>
          " . nl2br(htmlspecialchars($messagebody)) . "
        </div>
      </div>

      " . (!empty($_FILES['attachment']['name']) ? "<p style='margin-top:15px; font-size:14px; color:#555;'><strong>Attachment:</strong> " . htmlspecialchars($_FILES['attachment']['name']) . "</p>" : "") . "

      <hr style='border: none; border-top: 1px solid #ddd; margin: 25px 0;'>

      <p style='font-size:14px; color:#777; text-align:center;'>
        <img src='cid:companylogo' alt='Company Logo' style='max-width:50px; height:auto; display:block; margin:0 auto 5px;'>
        <strong>Agromar Enterprises</strong><br>
        &copy; " . date('F j, Y') . "
      </p>
    </div>
  </div>
</div>
";

    // Plain text fallback
    $mail->AltBody =
        "NEW COMPANY SUBMISSION from $companyname\n" .
        "Company Name: $companyname\n" .
        "Company Address: $companyaddress\n" .
        "Email: $companyemail\n" .
        "Phone Number: $companynumber\n" .
        "Sender Name: $sendername\n" .
        "Gender: $gender\n" .
        "Message: $messagebody\n";

    // Send email
    $mail->send();

    // ✅ SweetAlert success popup
    echo "
    <!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <title>Success</title>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    </head>
    <body style='background:#f8f9fa; font-family:Arial,sans-serif;'>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Email Sent Successfully!',
                text: 'Thank you for reaching out. We will contact you soon.',
                confirmButtonColor: 'rgba(191, 194, 28, 0.863)',
                background: '#ffffff',
                color: '#333',
                confirmButtonText: 'OK'
            }).then(() => {
                window.location.href = 'index.html';
            });
        </script>
    </body>
    </html>
    ";

} catch (Exception $e) {
    // ❌ SweetAlert error popup
    echo "
    <!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <title>Error</title>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    </head>
    <body style='background:#fff0f0; font-family:Arial,sans-serif;'>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Email Sending Failed!',
                text: 'Error: " . addslashes($mail->ErrorInfo) . "',
                confirmButtonColor: '#e60000',
                background: '#fff',
                color: '#333'
            }).then(() => {
                window.history.back();
            });
        </script>
    </body>
    </html>
    ";
}
?>
