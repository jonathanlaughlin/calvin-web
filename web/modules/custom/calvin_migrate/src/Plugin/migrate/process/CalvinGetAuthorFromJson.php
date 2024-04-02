<?php

namespace Drupal\calvin_migrate\Plugin\migrate\process;

use Drupal\migrate\ProcessPluginBase;
use Drupal\migrate\MigrateExecutableInterface;
use Drupal\migrate\Row;

/**
 * Perform custom value transformations.
 *
 * @MigrateProcessPlugin(
 *   id = "calvin_get_author_from_json"
 * )
 *
 * @code
 * bundle:
 *   plugin: calvin_get_author_from_json
 *   source: title
 * @endcode
 */
class CalvinGetAuthorFromJson extends ProcessPluginBase {

  /**
   * {@inheritdoc}
   */
  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {

    if (!empty($value)) {
      // Decode if json.
      if (json_decode($value, TRUE)) {
        // If json was placed, get all author.
        $json = json_decode($value, TRUE);
        if (!empty($json)) {
          // Implode it by comma.
          $value = implode(",",array_values($json));
        } else {
          $value = "";
        }
      }
    }
    return $value;
  }
}
