<?php

namespace Drupal\calvin_migrate\Plugin\migrate\process;

use Drupal\Core\StreamWrapper\PublicStream;
use Drupal\migrate\ProcessPluginBase;
use Drupal\migrate\MigrateExecutableInterface;
use Drupal\migrate\Row;

/**
 * Perform custom value transformations.
 *
 * @MigrateProcessPlugin(
 *   id = "calvin_fix_media_paths"
 * )
 *
 * @code
 * bundle:
 *   plugin: calvin_fix_media_paths
 *   source: body
 * @endcode
 */
class CalvinFixMediaPaths extends ProcessPluginBase {

  /**
   * {@inheritdoc}
   */
  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {
    if (!empty($value)) {
      // Replace all references to public:// to the actual public path.
      $public_path = '/' . PublicStream::basePath() . '/';
      // Look for href links.
      $value = $this->replaceAttribute($value, $public_path, 'a', 'href');
      // Look for image src.
      $value = $this->replaceAttribute($value, $public_path, 'img', 'src');
    }
    return $value;
  }

  /**
   * Replaces sites/default/files path in href's and src attributes.
   *
   * @param string $value
   *   The string that we will be searching in.
   * @param string $public_path
   *   The replacement path.
   * @param string $element
   *   The element we are looking for.
   * @param string $attribute
   *   The attribute we are looking for.
   *
   * @return string
   *   The replaced string.
   */
  private function replaceAttribute($value, $public_path, $element, $attribute) {
    $domain = $this->configuration['domain'];
    $dom = new \DOMDocument();
    @$dom->loadHTML(mb_convert_encoding($value, 'HTML-ENTITIES', 'UTF-8'));
    $dom->preserveWhiteSpace = false;
    $entities = $dom->getElementsByTagName($element);
    // Loop through element tags.
    if ($entities->count()) {
      foreach ($entities as $entity) {
        // Lookup the attribute.
        $attribute_value = $entity->getAttribute($attribute);
        if (!empty($attribute_value)) {
          if (!empty($domain) && strpos($attribute_value, $domain . '/sites/default/files/') !== FALSE) {
            // See if it is this domain followed by sites/default/files link.
            $parts = explode('/sites/default/files/', $attribute_value);
            $attribute_value = $public_path . $parts[1];
            if ($element == 'img') {
              // Strip any image style.
              $attribute_value = $this->stripImageStyle($attribute_value);
              // Strip querystring.
              $attribute_value = $this->stripQuery($attribute_value);
            }
            $entity->setAttribute($attribute, $attribute_value);
          }
          elseif (strpos($attribute_value, '/sites/default/files/') === 0) {
            // See if it is a sites/default/files link.
            $attribute_value = str_replace('/sites/default/files/', $public_path, $attribute_value);
            if ($element == 'img') {
              // Strip any image style.
              $attribute_value = $this->stripImageStyle($attribute_value);
              // Strip querystring.
              $attribute_value = $this->stripQuery($attribute_value);
            }
            $entity->setAttribute($attribute, $attribute_value);
          }
          elseif (strpos($attribute_value, '/sites/emd.rivco.org/files/') === 0) {
            // See if it is a sites/default/files link.
            $attribute_value = str_replace('/sites/emd.rivco.org/files/', $public_path, $attribute_value);
            if ($element == 'img') {
              // Strip any image style.
              $attribute_value = $this->stripImageStyle($attribute_value);
              // Strip querystring.
              $attribute_value = $this->stripQuery($attribute_value);
            }
            $entity->setAttribute($attribute, $attribute_value);
          }
        }
      }
      $value = $dom->saveHTML();
      $value = preg_replace('/^<!DOCTYPE.+?>/', '', str_replace(['<html>', '</html>', '<body>', '</body>'], ['', '', '', ''], $value));
    }
    return $value;
  }

  /**
   * Strips out any image style paths from the path.
   *
   * @param string $path
   *   The string path that we will be altering.
   *
   * @return string
   *   The replaced string path.
   */
  private function stripImageStyle($path) {
    // Look for path that starts with /styles and ends in /public.
    return preg_replace('/styles\/[\da-zA-Z_-]+\/public\//', '', $path);
  }

  /**
   * Strips out any query strings from the path.
   *
   * @param string $path
   *   The string path that we will be altering.
   *
   * @return string
   *   The replaced string path.
   */
  private function stripQuery($path) {
    // Look for path that starts with /styles and ends in /public.
    return preg_replace('/([?]+).*/', '', $path);
  }

}
