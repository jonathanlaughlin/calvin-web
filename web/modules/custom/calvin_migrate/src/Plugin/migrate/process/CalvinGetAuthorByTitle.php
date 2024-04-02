<?php

namespace Drupal\calvin_migrate\Plugin\migrate\process;

use Drupal\migrate\ProcessPluginBase;
use Drupal\migrate\MigrateExecutableInterface;
use Drupal\migrate\Row;

/**
 * Perform custom value transformations.
 *
 * @MigrateProcessPlugin(
 *   id = "calvin_get_author_by_title"
 * )
 *
 * @code
 * bundle:
 *   plugin: calvin_get_author_by_title
 *   source: title
 * @endcode
 */
class CalvinGetAuthorByTitle extends ProcessPluginBase {

  /**
   * {@inheritdoc}
   */
  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {
    $nid = null;
    if (!empty($value)) {
      // Decode if json.
      if (json_decode($value, TRUE)) {
        // If json was placed, get the first author.
        $json = json_decode($value, TRUE);
        $value = reset($json);
      }
      $node = \Drupal::entityTypeManager()
        ->getStorage('node')
        ->loadByProperties([
          'title' => $value,
          'type' => 'provus_person',
        ]);

      if (!empty($node)) {
        $node = reset($node);
        return $node->id();
      }
    }

    // Look for last name if nothing exists.
    if (!$nid) {
      $name = explode(" ", $value);
      $node = \Drupal::entityTypeManager()
      ->getStorage('node')
      ->loadByProperties([
        'field_name.family' => end($name),
        'type' => 'provus_person',
      ]);

      if (!empty($node)) {
        $node = reset($node);
        return $node->id();
      }
    }

    return $nid;
  }
}
