<?php

namespace Drupal\calvin_migrate\Plugin\migrate\process;

use Drupal\migrate\ProcessPluginBase;
use Drupal\migrate\MigrateExecutableInterface;
use Drupal\migrate\Row;

/**
 * Process all body's images.
 *
 * @MigrateProcessPlugin(
 *   id = "calvin_body_images_process"
 * )
 *
 * @code
 * bundle:
 *   plugin: calvin_body_images_process
 *   source: body
 * @endcode
 */
class CalvinBodyImagesProcess extends ProcessPluginBase {

  /**
   * {@inheritdoc}
   */
  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {
    if (!empty($value)) {
      $pattern = '/<img.*?src=["\'](.*?)["\'].*?>/i';
      preg_match_all($pattern, $value, $matches);

      // Loop through matched images
      foreach ($matches[0] as $index => $imgTag) {
        $currentSrc = $matches[1][$index];
        // Check if the src is relative
        if (strpos($currentSrc, 'http') !== 0) {
          $src = 'https://www.calvin.edu' . $currentSrc;
          $fileName = basename($src);
          $imageTarget = 'public://images/' . $fileName;
          $imageData = file_get_contents($src);
          if ($imageData !== FALSE) {
            $imageObject = \Drupal::service('file.repository')
              ->writeData($imageData, $imageTarget, TRUE);

            // Check if success.
            if (!empty($imageObject)) {
              $newSrc = \Drupal::service('file_url_generator')
                ->generateAbsoluteString($imageObject->getFileUri());
              // Replace src with the new one.
              $value = str_replace($currentSrc, $newSrc, $value);
            }
          }
        }
      }
    }
    return $value;
  }

}
