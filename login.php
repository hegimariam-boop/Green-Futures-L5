<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Open the login form and submit it first.');
}

echo 'Login form received';