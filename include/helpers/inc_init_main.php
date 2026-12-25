<?php
# This is the database name
$dbname='care2x';

# Database user name, default is root or httpd for mysql, or postgres for postgresql
$dbusername='root';

# Database user password, default is empty char
$dbpassword='root';

# Database host name, default = localhost
$dbhost='localhost';

# Legacy chaining keys ($key, $key_2level, $key_login): no longer
# used since Stage 6 removed the HCEMD5 chain cookies. The values
# are kept only so existing configuration files keep loading; the
# bootstrap still rotates shipped sample values on configured
# systems. Do not use them for anything new.
# First key (legacy, unused)
$key='13721709165944';

# Second key used for accessing modules
$key_2level='39509126206620';

# 3rd key for encrypting cookie information
$key_login='4673346159350';

# Main host address or domain
$main_domain='localhost';

# Host address for images
$fotoserver_ip='localhost';

# Transfer protocol. Use https if this runs on SSL server
$httprotocol='http';

# Set this to your database type. For details refer to ADODB manual or goto http://php.weblogs.com/ADODB/
$dbtype='mysql';

# Set this to your timezone.
$timezone = 'Europe/Rome';
?>
