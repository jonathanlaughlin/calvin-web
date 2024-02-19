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
 *   id = "calvin_scraper_process"
 * )
 *
 * To do custom value transformations use the following:
 *
 * @code
 * field_text:
 *   plugin: calvin_scraper_process
 *   source: text
 * @endcode
 */
class CalvinScraperProcess extends ProcessPluginBase {

  /**
   * {@inheritdoc}
   */
  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {
    $path = $row->getSourceProperty('path');
    $item = json_decode(file_get_contents($path));
    if ($destination_property == 'type') {
      // @todo: Add the selected content type to map properly. ex cc-policies etc.
      return $item->type;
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
    elseif ($destination_property == 'field_subsite' && !empty($item->subsite)) {
      return $item->subsite;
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
    else {
      return '';
    }
  }

}
