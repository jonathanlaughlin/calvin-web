<?php

namespace Drupal\calvin_migrate\Plugin\migrate\process;

use Drupal\migrate\ProcessPluginBase;
use Drupal\migrate\MigrateExecutableInterface;
use Drupal\migrate\Row;

/**
 * Perform custom value transformations.
 *
 * @MigrateProcessPlugin(
 *   id = "calvin_str_to_lower"
 * )
 *
 * @code
 * bundle:
 *   plugin: calvin_str_to_lower
 *   source: codes
 * @endcode
 */
class CalvinStringToLower extends ProcessPluginBase {

  /**
   * {@inheritdoc}
   */
  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {
    // Check if the value is a string before converting to lowercase.
    if (is_string($value)) {
      return strtolower($value);
    }

    return $value;
  }

}
