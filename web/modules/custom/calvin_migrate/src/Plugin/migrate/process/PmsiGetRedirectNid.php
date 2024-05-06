<?php

namespace Drupal\calvin_migrate\Plugin\migrate\process;

use Drupal\Component\Utility\UrlHelper;
use Drupal\migrate\ProcessPluginBase;
use Drupal\migrate\MigrateExecutableInterface;
use Drupal\migrate\Row;
use Drupal\media_entity\Entity\Media;
use Drupal\redirect\Entity\Redirect;

/**
 * Perform custom value transformations.
 *
 * @MigrateProcessPlugin(
 *   id = "pmsi_get_redirect_nid"
 * )
 *
 * @code
 * bundle:
 *   plugin: pmsi_get_redirect_nid
 *   source:
 *     - urlaliasnm
 *     - urltargetnm
 * @endcode
 */
class PmsiGetRedirectNid extends ProcessPluginBase {

  /**
   * {@inheritdoc}
   */
  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {
    $result = [];
    if (!empty($value)) {
      $alias = trim($value[0]," \/");
      $target = trim($value[1]," \/");
      // Lookup redirect by alias.
      if ($redirect_result = $this->lookupRedirect($alias)) {
        $result['target'] = $redirect_result;
        $result['path'] = $this->formatPath($target);
        $result['query'] = $this->getQueryParts($target);
      }
      else {
        // Lookup redirect by target.
        if ($redirect_result = $this->lookupRedirect($target)) {
          $result['target'] = $redirect_result;
          $result['path'] = $this->formatPath($alias);
          $result['query'] = $this->getQueryParts($alias);
        }
      }
    }
    return $result;
  }

  /**
   * Lookup existing redirects by a source path.
   */
  private function lookupRedirect($value) {
    $parsed_url = UrlHelper::parse(trim($value));
    $path = isset($parsed_url['path']) ? $parsed_url['path'] : NULL;
    $query = isset($parsed_url['query']) ? $parsed_url['query'] : NULL;
    $hash = Redirect::generateHash($path, $query, 'und');
    $results = \Drupal::entityTypeManager()
      ->getStorage('redirect')
      ->loadByProperties(['hash' => $hash]);
    if (!empty($results)) {
      $redirect = array_shift($results);
      $redirect_redirect = $redirect->getRedirect();
      if (!empty($redirect_redirect['uri'])) {
        return $redirect_redirect['uri'];
      }
    }
    return FALSE;
  }

  /**
   * Get query parts of url.
   */
  private function getQueryParts($url) {
    if (strpos($url, '?') !== FALSE) {
      $query = substr($url, strpos($url, '?') + 1);
      parse_str($query, $query_parts);
      return $query_parts;
    }
    return [];
  }

  /**
   * Format url path to remove query parts.
   */
  private function formatPath($url) {
    if (strpos($url, '?') !== FALSE) {
      $url = substr($url, 0, strpos($url, '?'));
    }
    return $url;
  }

}
