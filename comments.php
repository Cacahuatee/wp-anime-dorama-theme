<?php
/**
 * Archivo principal de comentarios
 */

if (!defined('ABSPATH')) exit;
if (post_password_required()) {
    return;
}
get_template_part('includes/comments/template');
