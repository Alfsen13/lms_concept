<?php
// Temporary helper to ensure directory exists
$adminDir = dirname(__FILE__) . '/resources/views/admin';
if (!is_dir($adminDir)) {
    mkdir($adminDir, 0755, true);
}
