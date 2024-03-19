<?php

namespace Drupal\calvin_migrate\Plugin\migrate\process;

use Drupal\migrate\ProcessPluginBase;
use Drupal\migrate\MigrateExecutableInterface;
use Drupal\migrate\Row;

/**
 * Perform custom value transformations.
 *
 * @MigrateProcessPlugin(
 *   id = "calvin_date_formatter"
 * )
 *
 * @code
 * bundle:
 *   plugin: calvin_date_formatter
 *   source: codes
 * @endcode
 */
class CalvinDateFormatter extends ProcessPluginBase {

  /**
   * {@inheritdoc}
   */
  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {
    $timestamp = strtotime($value);
    
    // Check if strtotime was successful
    if ($timestamp !== false) {
        return date('Y-m-d', $timestamp);
    }

    return $value;
  }

}
