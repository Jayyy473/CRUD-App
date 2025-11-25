<?php
define('DB_SERVER', 'mysql-273006ce-tamcc.k.aivencloud.com');
define('DB_USERNAME', 'avnadmin');
define('DB_PASSWORD', 'AVNS_ttME4P816txlP2F5mVY');
define('DB_NAME', 'CRUD');
 
/* Attempt to connect to MySQL database */
$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
 
// Check connection
if($link === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}
?>

<?php
define('DB_SERVER', 'mysql-273006ce-tamcc.k.aivencloud.com');
define('DB_PORT', 17199);
define('DB_USERNAME', 'avnadmin');
define('DB_PASSWORD', 'AVNS_ttME4P816txlP2F5mVY');
define('DB_NAME', 'CRUD');

// Path to Aiven CA certificate (download this from your Aiven console)
define('DB_SSL_CA', __DIR__ . '/ca.pem');

// Establish connection
$link = mysqli_init();

mysqli_ssl_set($link, NULL, NULL, DB_SSL_CA, NULL, NULL);

if (!mysqli_real_connect(
        $link,
        DB_SERVER,
        DB_USERNAME,
        DB_PASSWORD,
        DB_NAME,
        DB_PORT,
        NULL,
        MYSQLI_CLIENT_SSL
    )) {
    die("ERROR: Could not connect. " . mysqli_connect_error());
}

echo "Connected successfully with SSL!";

?>
