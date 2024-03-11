<?php

namespace Drupal\calvin_migrate\Plugin\migrate\process;

use Drupal\migrate\ProcessPluginBase;
use Drupal\migrate\MigrateExecutableInterface;
use Drupal\migrate\Row;

/**
 * Perform custom value transformations.
 *
 * @MigrateProcessPlugin(
 *   id = "calvin_get_person_by_id"
 * )
 *
 * @code
 * bundle:
 *   plugin: calvin_get_person_by_id
 *   source: id
 * @endcode
 */
class CalvinGetPersonById extends ProcessPluginBase {

  /**
   * {@inheritdoc}
   */
  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {
    if (!empty($value)) {
      $node = \Drupal::entityTypeManager()
        ->getStorage('node')
        ->loadByProperties([
          'field_id' => $value,
          'type' => 'provus_person',
        ]);

      if (!empty($node)) {
        $node = reset($node);
        return $node->id();
      }
    }

    return null;
  }
}
