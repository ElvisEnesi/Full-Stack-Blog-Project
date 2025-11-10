<?php 

require 'Confi/constants.php';
// end sessions and redirect to home page
session_destroy();
header('location: ' . ROOT_URL);
die();