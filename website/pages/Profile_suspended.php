<!DOCTYPE html>

<h1>THIS ACCOUNT IS SUSPENDED</h1>

<?php
session_start();
session_unset();
session_destroy();
exit();