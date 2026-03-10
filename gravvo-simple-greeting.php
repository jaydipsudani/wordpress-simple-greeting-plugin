<?php
/**
 * Plugin Name: Gravvo Simple Greeting
 * Description: A simple WordPress plugin that displays a greeting using a shortcode.
 * Version: 1.0
 * Author: Jaydip Sudani
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

// Shortcode function
function gravvo_greeting_shortcode() {
    $message = "Welcome to our website! Have a great day.";
    return "<div style='padding:10px;background:#f4f4f4;border-radius:5px;'>$message</div>";
}

// Register shortcode
add_shortcode('gravvo_greeting', 'gravvo_greeting_shortcode');