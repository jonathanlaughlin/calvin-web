<?php

namespace Drupal\calvin_migrate\Plugin\migrate\process;

use Drupal\migrate\ProcessPluginBase;
use Drupal\migrate\MigrateExecutableInterface;
use Drupal\migrate\Row;

/**
 * Perform custom value transformations.
 *
 * @MigrateProcessPlugin(
 *   id = "calvin_get_department"
 * )
 *
 * @code
 * bundle:
 *   plugin: calvin_get_department
 *   source: codes
 * @endcode
 */
class CalvinGetDepartment extends ProcessPluginBase {

  /**
   * {@inheritdoc}
   */
  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {
    $nids = [];
    if (!empty($value)) {
      $values = explode(',', $value);
      // Get department node based on field_code.
      foreach ($values as $code) {
        $node = \Drupal::entityTypeManager()->getStorage('node')->loadByProperties(['field_code' => $code]);
        $node = reset($node);
        $nids[] = !empty($node) ? $node->id() : '';
      }
    }

    return $nids;
  }

}
