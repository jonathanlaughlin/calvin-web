<?php

namespace Drupal\calvin_migrate\Plugin\migrate\process;

use Drupal\migrate\ProcessPluginBase;
use Drupal\migrate\MigrateExecutableInterface;
use Drupal\migrate\Row;

/**
 * Strips out any drupal-entity media elements inside a string.
 *
 * @MigrateProcessPlugin(
 *   id = "calvin_strip_media_from_string"
 * )
 *
 * @code
 * bundle:
 *   plugin: calvin_strip_media_from_string
 *   source: body
 * @endcode
 */
class CalvinStripMediaFromString extends ProcessPluginBase {

  /**
   * {@inheritdoc}
   */
  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {
    if (!empty($value['value'])) {
      // Find all media embeds in string.
      $dom = new \DOMDocument();
      @$dom->loadHTML(mb_convert_encoding($value['value'], 'HTML-ENTITIES', 'UTF-8'));
      $dom->preserveWhiteSpace = false;
      $entities = $dom->getElementsByTagName('drupal-entity');
      // Loop through images.
      foreach ($entities as $entity) {
        // Lookup the type.
        $type = $entity->getAttribute('data-entity-type');
        if ($type == 'media') {
          $entity->parentNode->removeChild($entity);
        }
      }
      $value['value'] = $dom->saveHTML();
      $value['value'] = preg_replace('/^<!DOCTYPE.+?>/', '', str_replace( array('<html>', '</html>', '<body>', '</body>'), array('', '', '', ''), $value['value']));
    }
    return $value;
  }

}
