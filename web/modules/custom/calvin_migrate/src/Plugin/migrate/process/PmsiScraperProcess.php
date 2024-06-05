<?php

namespace Drupal\calvin_migrate\Plugin\migrate\process;

use Drupal\migrate\ProcessPluginBase;
use Drupal\migrate\MigrateExecutableInterface;
use Drupal\migrate\Row;
use Drupal\media_entity\Entity\Media;
use Drupal\Core\StreamWrapper\PublicStream;

/**
 * Perform custom value transformations.
 *
 * @MigrateProcessPlugin(
 *   id = "pmsi_scraper_process"
 * )
 *
 * To do custom value transformations use the following:
 *
 * @code
 * field_text:
 *   plugin: pmsi_scraper_process
 *   source: text
 * @endcode
 */
class PmsiScraperProcess extends ProcessPluginBase {

  /**
   * {@inheritdoc}
   */
  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {
    $item = json_decode(file_get_contents($value));
    if ($destination_property == 'type') {
      switch ($item->type) {
        case 'page':
          $type = 'provus_page';
          break;
        case 'news':
          $type = 'provus_news';
          break;
        case 'department':
          $type = 'provus_department';
          break;
        case 'landing':
          $type = 'provus_landing_page';
          break;
        case 'service':
          $type = 'provus_service';
          break;
        case 'location':
          $type = 'provus_location';
          break;
        case 'faq':
          $type = 'provus_faq_page';
          break;
        default:
          $type = 'provus_page';
          break;
      }
      return $type;
    }
    elseif ($destination_property == 'title') {
      return $item->title;
    }
    elseif ($destination_property == 'body/value') {
      $body = $item->body;
      // Replace all references to public:// to the actual public path.
      $public_path = '/' . PublicStream::basePath() . '/';
      return str_replace('public://', $public_path, $body);
    }
    elseif ($destination_property == 'field_date' && !empty($item->date)) {
      return $item->date;
    }
    elseif ($destination_property == 'redirect' && !empty($item->url)) {
      if (substr($item->url, 0, 1) == '/') {
        $url = substr($item->url, 1);
        if (strpos($url, '?') !== FALSE) {
          $url = substr($url, 0, strpos($url, '?'));
        }
        return $url;
      }
      else {
        return $item->url;
      }
    }
    elseif ($destination_property == 'redirect_source/query') {
      if (strpos($item->url, '?') !== FALSE) {
        $query = substr($item->url, strpos($item->url, '?') + 1);
        parse_str($query, $query_parts);
        return $query_parts;
      }
      else {
        return [];
      }
    }
    elseif ($destination_property == 'url' && !empty($item->url)) {
      return $item->url;
    }
    elseif ($destination_property == 'created' || $destination_property == 'changed') {
      return (!empty($item->date)) ? strtotime($item->date) : time();
    }
    elseif ($destination_property == 'nid') {
      return $item->nid;
    }
    elseif ($destination_property == 'langcode') {
      return $item->langcode;
    }
    elseif ($destination_property == 'path/alias') {
      // If url contains this pattern, return updated url.
      if (str_contains($item->url,'academics/departments-programs/')) {
        return str_replace('academics/departments-programs/','major-programs/', $item->url);
      }
      return $item->url;
    }
    else {
      return '';
    }
  }

}
