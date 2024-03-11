<?php

namespace Drupal\calvin_migrate\Plugin\migrate\process;

use Drupal\migrate\ProcessPluginBase;
use Drupal\migrate\MigrateExecutableInterface;
use Drupal\migrate\Row;

/**
 * Perform custom value transformations.
 *
 * @MigrateProcessPlugin(
 *   id = "calvin_strip_tags"
 * )
 *
 * @code
 * bundle:
 *   plugin: calvin_strip_tags
 *   source: description
 * @endcode
 */
class CalvinStripTags extends ProcessPluginBase {

  /**
   * {@inheritdoc}
   */
  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {
    // Check if the value is a string before converting to lowercase.
    if (is_string($value)) {
      return strip_tags($value);
    }

    return $value;
  }

}
