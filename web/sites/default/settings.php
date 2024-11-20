<?php

/**
 * Load services definition file.
 */
$settings['container_yamls'][] = __DIR__ . '/services.yml';

/**
 * Include the Pantheon-specific settings file.
 *
 * n.b. The settings.pantheon.php file makes some changes
 *      that affect all environments that this site
 *      exists in.  Always include this file, even in
 *      a local development environment, to ensure that
 *      the site settings remain consistent.
 */
include __DIR__ . "/settings.pantheon.php";

$settings['config_sync_directory'] = '../config/default';

// IP Baninator
if ($_SERVER['REMOTE_ADDR'] == '76.255.147.129') {
  header('HTTP/1.0 403 Forbidden');
  exit;
}

/**
 * Skipping permissions hardening will make scaffolding
 * work better, but will also raise a warning when you
 * install Drupal.
 *
 * https://www.drupal.org/project/drupal/issues/3091285
 */
// $settings['skip_permissions_hardening'] = TRUE;

/**
 * If there is a local settings file, then include it
 */
$local_settings = __DIR__ . "/settings.local.php";
if (file_exists($local_settings)) {
  include $local_settings;
}

// IPv4: Single IPs and CIDR.
// See https://en.wikipedia.org/wiki/Classless_Inter-Domain_Routing
$request_ip_blocklist = [
  '192.0.2.38',
  '192.0.3.125',
  '192.0.67.0/30',
  '192.0.78.0/24',
  '141.98.10.150',
  '144.91.88.201',
  '153.106.50.68',
  '156.245.238.130',
  '156.253.88.50',
  '216.244.66.196',
  '34.213.65.175',
  '44.210.200.165',
  '54.81.21.179',
  '65.21.35.181',
  '8.222.220.181',
];

$request_remote_addr = $_SERVER['REMOTE_ADDR'];
// Check if this IP is in blocklist.
if (!$request_ip_forbidden = in_array($request_remote_addr, $request_ip_blocklist)) {
  // Check if this IP is in CIDR block list.
  foreach ($request_ip_blocklist as $_cidr) {
    if (strpos($_cidr, '/') !== FALSE) {
      $_ip = ip2long($request_remote_addr);
      list ($_net, $_mask) = explode('/', $_cidr, 2);
      $_ip_net = ip2long($_net);
      $_ip_mask = ~((1 << (32 - $_mask)) - 1);

      if ($request_ip_forbidden = ($_ip & $_ip_mask) == ($_ip_net & $_ip_mask)) {
        break;
      }
    }
  }
}

if ($request_ip_forbidden) {
  header('HTTP/1.0 403 Forbidden');
  exit;
}

// Automatically generated include for settings managed by ddev.
$ddev_settings = dirname(__FILE__) . '/settings.ddev.php';
if (getenv('IS_DDEV_PROJECT') == 'true' && is_readable($ddev_settings)) {
  require $ddev_settings;
}

// Increase Guzzle request time.
$settings['http_client_config']['timeout'] = 120;

/**
 * EMS Event settings.
 */
$settings['ems_event_client_id'] = 'yfcUXnpvQo-rJfUXNh2Nxw';
$settings['ems_event_secret'] = 'JQHpkSFTvnnlat5KwWeUrz2QHBloL97-hBKnZbF4syo';

$uri = $_SERVER['REQUEST_URI'];

$gourl_to_match = '/go/';
$archieveurl_to_match = '/archive/';
$cgiurl_to_match = '/cgi-bin/';
$libraryurl_to_match = '/library/';
$hhurl_to_match = '/hh/';

if( strpos( $uri, $gourl_to_match ) === 0) {

  $redirect_uri = str_replace( $gourl_to_match , "", $uri );
  if ( ( php_sapi_name() != "cli" ) ) {
    header( 'HTTP/1.0 301 Moved Permanently');
    header( 'Location: https://www.' . $_SERVER[ 'HTTP_HOST' ] . $gourl_to_match . $redirect_uri );

    if (extension_loaded('newrelic')) {
      newrelic_name_transaction("redirect");
    }

    exit();
  }

}

elseif( strpos( $uri, $archieveurl_to_match ) === 0) {

  $redirect_uri = str_replace( $archieveurl_to_match , "", $uri );
  if ( ( php_sapi_name() != "cli" ) ) {
    header( 'HTTP/1.0 301 Moved Permanently');
    header( 'Location: https://www.' . $_SERVER[ 'HTTP_HOST' ] . $archieveurl_to_match . $redirect_uri );

    if (extension_loaded('newrelic')) {
      newrelic_name_transaction("redirect");
    }

    exit();
  }

}

elseif( strpos( $uri, $cgiurl_to_match ) === 0) {

  $redirect_uri = str_replace( $cgiurl_to_match , "", $uri );
  if ( ( php_sapi_name() != "cli" ) ) {
    header( 'HTTP/1.0 301 Moved Permanently');
    header( 'Location: https://www.' . $_SERVER[ 'HTTP_HOST' ] . $cgiurl_to_match . $redirect_uri );

    if (extension_loaded('newrelic')) {
      newrelic_name_transaction("redirect");
    }

    exit();
  }

}

elseif( strpos( $uri, $libraryurl_to_match ) === 0) {

  $redirect_uri = str_replace( $libraryurl_to_match , "", $uri );
  if ( ( php_sapi_name() != "cli" ) ) {
    header( 'HTTP/1.0 301 Moved Permanently');
    header( 'Location: https://www.' . $_SERVER[ 'HTTP_HOST' ] . $libraryurl_to_match . $redirect_uri );

    if (extension_loaded('newrelic')) {
      newrelic_name_transaction("redirect");
    }

    exit();
  }

}

elseif( strpos( $uri, $hhurl_to_match ) === 0) {

  $redirect_uri = str_replace( $hhurl_to_match , "", $uri );
  if ( ( php_sapi_name() != "cli" ) ) {
    header( 'HTTP/1.0 301 Moved Permanently');
    header( 'Location: https://www.' . $_SERVER[ 'HTTP_HOST' ] . $hhurl_to_match . $redirect_uri );

    if (extension_loaded('newrelic')) {
      newrelic_name_transaction("redirect");
    }

    exit();
  }

}