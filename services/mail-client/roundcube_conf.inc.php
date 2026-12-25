<?php
// ServerPi Services - Roundcube configuration

$config["use_https"] = true;

// Managesieve
$config["managesieve_host"] = "tls://" . getenv("MAIL_HOST") . ":4190";

// Security
$config["enable_installer"] = false;
$config["ip_check"]         = true;
$config["session_lifetime"] = 30;
$config["log_logins"]       = true;
