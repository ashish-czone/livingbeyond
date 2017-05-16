<h6>Hello,</h6>

<p>Person tried to contact you with details as follows:</p>

<p>Name: {{ $name }}</p>
<p>Email: {{ $email }}</p>
<p>Phone: {{ $phone }}</p>

<p>Communication Type: <?php echo isset($communicationtype)?$communicationtype:'' ?></p>

<p>Address: <?php echo isset($address)?$address:'' ?></p>

<p>Message: <?php echo isset($msg)?$msg:'' ?></p>




