<?php

namespace Drupal\calvin_migrate\Plugin\migrate\process;

use Drupal\migrate\ProcessPluginBase;
use Drupal\migrate\MigrateExecutableInterface;
use Drupal\migrate\Row;

/**
 * Perform custom value transformations.
 *
 * @MigrateProcessPlugin(
 *   id = "calvin_get_geolocation"
 * )
 *
 * @code
 * bundle:
 *   plugin: calvin_get_geolocation
 *   source: iframe_embed
 *   type: lat/lng
 * @endcode
 */
class CalvinGetGeolocation extends ProcessPluginBase {

  /**
   * {@inheritdoc}
   */
  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {
    $src = 0;
    if (!empty($value)) {
      $src = !empty(explode("src", $value)[1]) ? explode("src", $value)[1] : [];
      if (!empty($src)) {
        if ($this->configuration['type'] == 'lat') {
          $src = !empty($src) ? explode("!3d", $src)[1] : [];
          $src = !empty(explode("!2m", $src)[0]) ? explode("!2m", $src)[0] : $src;
          $src = !empty(explode("!3m", $src)[0]) ? explode("!3m", $src)[0] : $src;
        }
        if ($this->configuration['type'] == 'lng') {
          $src = !empty($src) ? explode("!2d", $src)[1] : [];
          $src = !empty(explode("!3d", $src)[0]) ? explode("!3d", $src)[0] : 0;
        }
      }
    }

    return $src;
  }

}
