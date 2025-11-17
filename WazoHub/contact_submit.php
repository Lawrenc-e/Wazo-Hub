<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $name = htmlspecialchars($_POST["name"]);
  $email = htmlspecialchars($_POST["email"]);
  $message = htmlspecialchars($_POST["message"]);

  echo "<script>alert('Thank you, $name! Your message has been sent successfully.'); window.location='index.php#contact';</script>";
}
?>
