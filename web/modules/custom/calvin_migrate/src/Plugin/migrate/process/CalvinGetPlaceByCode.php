<?php

namespace Drupal\calvin_migrate\Plugin\migrate\process;

use Drupal\migrate\ProcessPluginBase;
use Drupal\migrate\MigrateExecutableInterface;
use Drupal\migrate\Row;

/**
 * Perform custom value transformations.
 *
 * @MigrateProcessPlugin(
 *   id = "calvin_get_place_by_code"
 * )
 *
 * @code
 * bundle:
 *   plugin: calvin_get_place_by_code
 *   source: code
 * @endcode
 */
class CalvinGetPlaceByCode extends ProcessPluginBase {

  /**
   * {@inheritdoc}
   */
  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {
    $nid = '';
    if (!empty($value)) {
      $node = \Drupal::entityTypeManager()
        ->getStorage('node')
        ->loadByProperties([
          'field_code' => $value,
          'type' => 'place',
        ]);
      if (!empty($node)) {
        $node = reset($node);
        $nid = $node->id();
      }
    }
    return $nid;
  }
}
