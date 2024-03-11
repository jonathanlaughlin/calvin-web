<?php

namespace Drupal\calvin_migrate\Plugin\migrate\process;

use Drupal\migrate\ProcessPluginBase;
use Drupal\migrate\MigrateExecutableInterface;
use Drupal\migrate\Row;

/**
 * Perform custom value transformations.
 *
 * @MigrateProcessPlugin(
 *   id = "calvin_get_identifier_reference"
 * )
 *
 * @code
 * bundle:
 *   plugin: calvin_get_identifier_reference
 *   source: identifier
 * @endcode
 */
class CalvinGetIdentifierReference extends ProcessPluginBase {

  /**
   * {@inheritdoc}
   */
  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {
    $nids = [];
    if (!empty($value)) {
      $values = explode(',', $value);
      // Get node based on field_identifier.
      foreach ($values as $identifier) {
        $node = \Drupal::entityTypeManager()->getStorage('node')->loadByProperties(['field_identifier' => $identifier]);
        $node = reset($node);
        if (!empty($node)) {
          $nids[] = $node->id();
        }
      }
    }

    return $nids;
  }

}
