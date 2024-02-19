<?php

namespace Drupal\calvin_migrate\Plugin\migrate\process;

use Drupal\Core\Database\Database;
use Drupal\migrate\ProcessPluginBase;
use Drupal\migrate\MigrateExecutableInterface;
use Drupal\migrate\Row;

/**
 * Gets the media id from the drupal-entity inside a string.
 *
 * @MigrateProcessPlugin(
 *   id = "calvin_get_media_from_string"
 * )
 *
 * @code
 * bundle:
 *   plugin: calvin_get_media_from_string
 *   source: body
 *   db_key: migrate
 * @endcode
 */
class CalvinGetMediaFromString extends ProcessPluginBase {

  /**
   * {@inheritdoc}
   */
  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {
    $db_key = $this->configuration['db_key'];
    if (!empty($value) && !empty($db_key)) {
      // Find all media embeds in string.
      $dom = new \DOMDocument();
      @$dom->loadHTML($value);
      $dom->preserveWhiteSpace = false;
      $entities = $dom->getElementsByTagName('drupal-entity');
      // Loop through images.
      foreach ($entities as $entity) {
        // Lookup the type.
        $type = $entity->getAttribute('data-entity-type');
        if ($type == 'media') {
          $uuid = $entity->getAttribute('data-entity-uuid');
          if ($uuid) {
            // Connect to the migrate db and lookup media by uuid.
            $db = Database::getConnection('default', $db_key);
            $mid = $db->select('media', 'm')
              ->condition('m.uuid', $uuid)
              ->fields('m', ['mid'])
              ->execute()
              ->fetchField();
            if ($mid) {
              return $mid;
            }
          }
        }
      }
    }
    return NULL;
  }

}
