<?php

$hash = password_hash("test123", PASSWORD_DEFAULT);

echo "<textarea rows='5' cols='100'>$hash</textarea>";

?>