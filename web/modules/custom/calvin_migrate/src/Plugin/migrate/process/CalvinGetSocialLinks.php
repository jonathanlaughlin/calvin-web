<?php

namespace Drupal\calvin_migrate\Plugin\migrate\process;

use Drupal\migrate\ProcessPluginBase;
use Drupal\migrate\MigrateExecutableInterface;
use Drupal\migrate\Row;

/**
 * Perform custom value transformations.
 *
 * @MigrateProcessPlugin(
 *   id = "calvin_get_social_links"
 * )
 *
 * @code
 * bundle:
 *   plugin: calvin_get_social_links
 *   source: social_media_links
 *   social_media: type
 * @endcode
 */
class CalvinGetSocialLinks extends ProcessPluginBase {

  /**
   * {@inheritdoc}
   */
  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {
    $social_media = $this->configuration['social_media'] ?? '';
    if (!empty($value) && !empty($social_media)) {
      $values = json_decode($value);
      return !empty($values->$social_media) ? htmlspecialchars_decode($values->$social_media) : '';
    }

    return $value;
  }

}
