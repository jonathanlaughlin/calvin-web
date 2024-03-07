<?php

namespace Drupal\calvin_migrate\Plugin\migrate\process;

use Drupal\migrate\ProcessPluginBase;
use Drupal\migrate\MigrateExecutableInterface;
use Drupal\migrate\Row;

/**
 * Perform custom value transformations.
 *
 * @MigrateProcessPlugin(
 *   id = "calvin_get_academic_division"
 * )
 *
 * @code
 * bundle:
 *   plugin: calvin_get_academic_division
 *   source: division
 * @endcode
 */
class CalvinGetAcademicDivision extends ProcessPluginBase {

  /**
   * {@inheritdoc}
   */
  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {
    
    if (empty($value)) {
      return null;
    }

    $term = \Drupal::entityTypeManager()
      ->getStorage('taxonomy_term')
      ->loadByProperties([
        'name' => $value,
        'vid' => 'academic_division',
      ]);

    if (!empty($term)) {
      $term = reset($term);
      return $term->id();
    }

    return null;
  }

}
