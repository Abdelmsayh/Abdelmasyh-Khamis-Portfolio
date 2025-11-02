<!-- 

<?php
$receiving_email_address = "abdelmsayhkhamis@gmail.com";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  
  $name    = htmlspecialchars($_POST['name']);
  $email   = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
  $subject = htmlspecialchars($_POST['subject']);
  $message = htmlspecialchars($_POST['message']);

  $email_content  = "Name: $name\n";
  $email_content .= "Email: $email\n";
  $email_content .= "Subject: $subject\n";
  $email_content .= "Message:\n$message\n";

  $headers  = "From: $name <$email>\r\n";
  $headers .= "Reply-To: $email\r\n";
  $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

  if (mail($receiving_email_address, $subject, $email_content, $headers)) {
    echo "OK"; 
  } else {
    echo "Error: Unable to send email.";
  }
} else {
  echo "Error: Invalid request.";
}
?> -->
