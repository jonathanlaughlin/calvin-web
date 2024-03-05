<?php

namespace Drupal\calvin_migrate\Plugin\migrate\process;

use Drupal\migrate\ProcessPluginBase;
use Drupal\migrate\MigrateExecutableInterface;
use Drupal\migrate\Row;
use Drupal\media_entity\Entity\Media;

/**
 * Perform custom value transformations.
 *
 * @MigrateProcessPlugin(
 *   id = "calvin_get_programs_type"
 * )
 *
 * @code
 * bundle:
 *   plugin: calvin_get_programs_type
 *   source: fid
 * @endcode
 */
class CalvinGetProgramsType extends ProcessPluginBase {

  /**
   * {@inheritdoc}
   */
  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {
    
    if (empty($value)) {
      return $value;
    }

    $term = \Drupal::entityTypeManager()
      ->getStorage('taxonomy_term')
      ->loadByProperties(['name' => $value]);

    if (!empty($term)) {
      $term = reset($term);
      return $term->id();
    }

    return $value;
  }

}
