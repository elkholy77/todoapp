<?php
session_start();

function setMessage($type, $message) {
    $_SESSION['message'] = [
        'type' => $type,
        'message' => $message
    ];
}

function showMessage() {
    if (isset($_SESSION['message'])) {
        $type = $_SESSION['message']['type'];
        $message = $_SESSION['message']['message'];
        echo "<div class='alert alert-$type'>$message</div>";
        unset($_SESSION['message']);
    }
}

function emptyInput($name, $value) {
    return empty($value) ? "$name is required" : null;
}

function validate($title, $content) {
    $fields = [
        'title' => $title,
        'content' => $content
    ];
    
    foreach ($fields as $name => $value) {
        if ($error = emptyInput($name, $value)) {
            return $error;
        }
    }
}