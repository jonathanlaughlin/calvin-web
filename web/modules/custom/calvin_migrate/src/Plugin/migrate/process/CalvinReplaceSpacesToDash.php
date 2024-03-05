<?php

namespace Drupal\calvin_migrate\Plugin\migrate\process;

use Drupal\migrate\ProcessPluginBase;
use Drupal\migrate\MigrateExecutableInterface;
use Drupal\migrate\Row;

/**
 * Perform custom value transformations.
 *
 * @MigrateProcessPlugin(
 *   id = "calvin_replace_spaces_to_dash"
 * )
 *
 * @code
 * bundle:
 *   plugin: calvin_replace_spaces_to_dash
 *   source: codes
 * @endcode
 */
class CalvinReplaceSpacesToDash extends ProcessPluginBase {

  /**
   * {@inheritdoc}
   */
  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {
    if (is_string($value)) {
      return str_replace(' ', '-', strtolower($value));
    }
  }
}
