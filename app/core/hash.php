<?php

$password = 'passer';

$hash = password_hash($password, PASSWORD_DEFAULT);

echo $hash;