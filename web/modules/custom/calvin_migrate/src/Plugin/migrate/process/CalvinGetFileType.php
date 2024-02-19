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
 *   id = "calvin_getfiletype"
 * )
 *
 * @code
 * bundle:
 *   plugin: calvin_getfiletype
 *   source: fid
 * @endcode
 */
class CalvinGetFileType extends ProcessPluginBase {

  /**
   * {@inheritdoc}
   */
  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {
    $type = 'document';
    if (!empty($value)) {
      // Lookup file by the fid.
      $file = \Drupal::entityTypeManager()->getStorage('file')->load($value);
      // Get the mimetype.
      $mimetype = $file->getMimeType();
      $type = (substr($mimetype, 0, 5) == 'image') ? 'image' : 'document';
    }
    return $type;
  }

}
