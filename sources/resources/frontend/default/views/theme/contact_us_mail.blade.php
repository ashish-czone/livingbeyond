<h6>Hello,</h6>

<p>Person tried to contact you with details as follows:</p>

<p>Name: {{ $name }}</p>
<p>Email: {{ $email }}</p>
<p>Phone: {{ $phone }}</p>
<?php if(isset($address)){?>
<p>Address: {{ $address }}</p>
<?php } ?>
<?php if(isset($msg)){?>
<p>Message: {{ $msg }}</p>
<?php } ?>



