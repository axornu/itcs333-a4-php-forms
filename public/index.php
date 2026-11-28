<?php
declare(strict_types=1);

/**
 * ITCS333 A4 starter — contact form.
 * Requirements (see README rubric):
 *   - GET: render the form
 *   - POST: validate name (required, 2-60 chars), email (valid), message (required, 10-1000 chars)
 *   - invalid POST: re-render with inline errors + repopulated fields (200)
 *   - valid POST: redirect (302/303) to a success page (PRG)
 *   - escape all output with htmlspecialchars
 */

require_once __DIR__ . '/../src/validate.php';
$name="";
$email="";
$message="";
$nameE="";
$emailE="";
$messageE="";

if($_SERVER['REQUEST_METHOD']=='POST'){
  if(isset($_POST['name']))
    $name=$_POST['name'];

  if(isset($_POST['email']))
    $email=$_POST['email'];

  if(isset($_POST['message']))
    $message=$_POST['message']; 

  if(!validate_required($name))
    $nameE='Name is required.';
  elseif(!validate_length($name,2,60))
    $nameE="Name must be between 2 and 60 characters.";

  if (!validate_required($email)){
    $emailE='Email is required.';
  }
  elseif(!validate_email($email))
    $emailE="Invalid email address";

if(!validate_required($message))
  $messageE='Message is required.';
elseif(!validate_length($message,10,1000))
    $messageE="Message must be between 10 and 1000 characters.";
if($nameE==''&& $emailE== '' && $messageE==''){
  header('Location: index.php?success=1');
  exit();
}

}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Contact Us</title>
</head>
<body>
  <h1>Contact Us</h1>
  <?php if (isset($_GET['success']))
    echo 'Message sent successfully.<br>'; ?>
  
  <form method="post" action="index.php">
    <label>Name <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" ></label><br>
    <?php if (!empty($nameE))
    echo htmlspecialchars($nameE) .'<br>'; ?>
    <label>Email <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>"></label><br>
    <?php if (!empty($emailE))
    echo htmlspecialchars($emailE) .'<br>'; ?>
    <label>Message <textarea name="message"><?php echo htmlspecialchars($message); ?></textarea></label><br>
     <?php if (!empty($messageE))
     echo htmlspecialchars($messageE) .'<br>'; ?>
    <button type="submit">Send</button>
  </form>
</body>
</html>
