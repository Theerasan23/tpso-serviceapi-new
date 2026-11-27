<?php


//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader
require '../vendor/autoload.php';

function fn_sendemail($dest)
{

//Create an instance; passing true enables exceptions
    $mail = new PHPMailer(true);

try {
    //Server settings
    $mail->SMTPDebug = 0;   //SMTP::DEBUG_SERVER;                      //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = 'mail.moc.go.th';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'tpsowebsite@moc.go.th';                     //SMTP username
    $mail->Password   = 'Tpso@itdc123';                               //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
    $mail->Port       = 465;
    $mail->Timeout = 600;

    //Recipients
    $mail->setFrom('tpsowebsite@moc.go.th', 'TPSO-Website');
    $mail->addAddress($dest['email'],'To '. $dest['email_name']); //Name is optional
    $mail->addReplyTo('tpsowebsite@moc.go.th', 'TPSO-Website');
    // $mail->addCC('cc@example.com');
    // $mail->addBCC('bcc@example.com');

    //ไฟล์แนบ (ถ้ามี)
    // $mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
    // $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = $dest['subject'];
    $mail->Body = $dest['body'];
    $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

    $send_result = $mail->send();
    if ($send_result)
    {
        $result = ['result' => 'success'];
    }
    else {
        $result = ['result' => 'fail'];
    }
    
    // echo 'Message has been sent';
    } catch (Exception $e) {
        $result = ['result' => 'error'];
    // echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
    $mail->SmtpClose();
    return $result;
}