<?php
// src/includes/functions.php

function is_logged_in() {
    return isset($_SESSION['loginuser']);
}

function redirect_if_not_logged_in() {
    if (!is_logged_in()) {
        header('Location: logincm.php');
        exit();
    }
}

function redirect(
    $url
) {
    header('Location: ' . $url);
    exit();
}

function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}