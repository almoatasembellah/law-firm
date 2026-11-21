<?php
/**
 * Site settings.
 *
 * ON CPANEL: create a MySQL database + user (cPanel → "MySQL Database Wizard"),
 * then put the database name, user and password below.
 *
 * For local development, create app/config.local.php returning an array with
 * only the keys you want to override (it is not uploaded to the server).
 */

$config = [
    // ---- Database (EDIT THESE ON CPANEL) ----------------------------------
    'db_host' => 'localhost',
    'db_name' => 'CPANELUSER_mahfouz',
    'db_user' => 'CPANELUSER_mahfouz',
    'db_pass' => 'CHANGE_ME',

    // ---- Email -------------------------------------------------------------
    // Where new contact requests are sent.
    'mail_to'        => 'info@almahfouzlawfirm.com',
    // Sender for all site email. Must be a mailbox on the site's own domain.
    'mail_from'      => 'info@almahfouzlawfirm.com',
    'mail_from_name' => 'Al Mahfouz Law Firm',

    // Public address of the site, used for links inside emails.
    'site_url' => 'https://almahfouzlawfirm.com',

    // Show PHP errors in the browser (keep false on the live site).
    'debug' => false,
];

$local = __DIR__ . '/config.local.php';
if (is_file($local)) {
    $config = array_merge($config, require $local);
}

return $config;
