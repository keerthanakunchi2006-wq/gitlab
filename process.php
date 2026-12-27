
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $address = htmlspecialchars($_POST['address']);
    $service = htmlspecialchars($_POST['service']);
    $network = htmlspecialchars($_POST['network']);
    $date = htmlspecialchars($_POST['date']);
    $message = htmlspecialchars($_POST['message']);

} else {
    die("Invalid Request");
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Request Successful</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>TechNet Solutions</h1>

    <h2>Request Submitted Successfully!</h2>

    <h3>Customer Details</h3>

    <p><b>Name:</b> <?php echo $name; ?></p>
    <p><b>Email:</b> <?php echo $email; ?></p>
    <p><b>Phone:</b> <?php echo $phone; ?></p>
    <p><b>Address:</b> <?php echo $address; ?></p>
    <p><b>Service:</b> <?php echo $service; ?></p>
    <p><b>Network Type:</b> <?php echo $network; ?></p>
    <p><b>Preferred Date:</b> <?php echo $date; ?></p>
    <p><b>Requirements:</b> <?php echo $message; ?></p>

    <h3>Thank you for choosing TechNet Solutions!</h3>

    <a href="index.html">Back to Home</a>

</div>

</body>
</html>
