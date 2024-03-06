<?php

namespace Drupal\calvin_migrate\Plugin\migrate\process;

use Drupal\migrate\ProcessPluginBase;
use Drupal\migrate\MigrateExecutableInterface;
use Drupal\migrate\Row;

/**
 * Perform custom value transformations.
 *
 * @MigrateProcessPlugin(
 *   id = "calvin_get_office_hours"
 * )
 *
 * @code
 * bundle:
 *   plugin: calvin_get_office_hours
 *   source: json_string
 * @endcode
 */
class CalvinGetOfficeHours extends ProcessPluginBase {

  /**
   * {@inheritdoc}
   */
  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {
    if (!empty($value)) {
      $decode = json_decode($value);
      $implode = urldecode(http_build_query((array) $decode,'',', '));
      $office_hours = str_replace('=', ' : ', $implode);
      return !empty($office_hours) ? $office_hours : $value;
    }

    return $value;
  }

}
