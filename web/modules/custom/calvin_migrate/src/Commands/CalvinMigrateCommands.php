<?php

namespace Drupal\calvin_migrate\Commands;

use Drush\Commands\DrushCommands;
use Drupal\node\Entity\Node;
use Drupal\redirect\Entity\Redirect;

class CalvinMigrateCommands extends DrushCommands {

  /**
   * Deletes all spark contents.
   *
   * @command calvin_migrate:delete-spark-contents
   * @aliases dnpn
   * @usage calvin_migrate:delete-spark-contents
   *   Deletes all spark content.
   */
  public function deleteSparkContents() {
    // Get News Type spark id.
    $term_query = \Drupal::entityQuery('taxonomy_term')
      ->accessCheck(TRUE)
      ->condition('vid', 'news_type')
      ->condition('name', 'Spark');
    $result = $term_query->execute();
    
    if (empty($result)) {
      $this->logger()->notice('No taxonomy spark found.');
      return;
    }

    // Query to get all provus_news nodes with source_type 'spark'.
    $query = \Drupal::entityQuery('node')
      ->condition('type', 'provus_news')
      ->condition('field_news_type', reset($result))
      ->accessCheck(TRUE);  // Enable access checking
    $nids = $query->execute();

    if (empty($nids)) {
      $this->logger()->notice('No provus_news nodes with source_type spark found.');
      return;
    }

    // Load and delete the nodes.
    $nodes = Node::loadMultiple($nids);
    foreach ($nodes as $node) {
      $node->delete();
    }

    $this->logger()->notice('Deleted ' . count($nids) . ' provus_news nodes with source_type spark.');
  }

  /**
   * Update Publications redirects.
   *
   * @command calvin_migrate:update-redirect-publications
   * @aliases urp
   * @usage calvin_migrate:update-redirect-publications
   *   Update Publications redirects.
   */
  public function updateRedirectsPublications() {
    $nids = $this->getNewStories('Publication');

    $counter = 0;
    foreach($nids as $nid) {

      $url_title = $this->getUrlTitle($nid);
      if (!empty($url_title)) {
        $redirect = \Drupal::entityTypeManager()
          ->getStorage('redirect')
          ->loadByProperties([
            'redirect_source' => 'directory/publications/' . $url_title
          ]);
        
        // Create redirect if empty.
        if (empty($redirect)) {
          Redirect::create([
            'redirect_source' => 'directory/publications/' . $url_title,
            'redirect_redirect' => 'entity:node/' . $nid,
            'status_code' => '301',
          ])->save();
          $this->logger()->notice('Created redirect node: ' . $nid);

          $counter++;
        }
      }
    }

    $this->logger()->notice('Total Redirect created ' . $counter);
  }

  /**
   * Update Article redirects.
   *
   * @command calvin_migrate:update-redirect-articles
   * @aliases ura
   * @usage calvin_migrate:update-redirect-articles
   *   Update Article redirects.
   */
  public function updateRedirectsArticles() {

    $nids = $this->getNewStories('Article');

    $counter = 0;
    foreach($nids as $nid) {
      $url_title = $this->getUrlTitle($nid);
        if (!empty($url_title)) {
        $node = Node::load($nid);

        $publish_date_arr = explode('-', $node->field_provus_publish_date->value);
        $year = $publish_date_arr[0];
        $month = $publish_date_arr[1];
        $day = $publish_date_arr[2];
        $source = 'publication/article/' . $year . '/' . $month . '/' . $day . '/' . $url_title;
 
        $redirect = \Drupal::entityTypeManager()
          ->getStorage('redirect')
          ->loadByProperties([
            'redirect_source' => $source
          ]);
        
        // Create redirect if empty.
        if (empty($redirect)) {
          Redirect::create([
            'redirect_source' => $source ,
            'redirect_redirect' => 'entity:node/' . $nid,
            'status_code' => '301',
          ])->save();
          $this->logger()->notice('Created redirect node: ' . $nid);
          $counter++;
        }
      }
    }

    $this->logger()->notice('Total Redirect created ' . $counter);
  }

  /**
   * Update Spark redirects.
   *
   * @command calvin_migrate:update-redirect-sparks
   * @aliases urs
   * @usage calvin_migrate:update-redirect-sparks
   *   Update Spark redirects.
   */
  public function updateRedirectsSparks() {

    $nids = $this->getNewStories('Spark');

    $counter = 0;
    foreach($nids as $nid) {
      $old_alias = \Drupal::service('path_alias.manager')->getAliasByPath('/node/' . $nid);
      $alias_arr = explode("/", $old_alias);
      if (!empty($alias_arr)) {
        $url_title = end($alias_arr);
        $node = Node::load($nid);

        $publish_date_arr = explode('-', $node->field_provus_publish_date->value);
        $year = $publish_date_arr[0];
        $month = $publish_date_arr[1];
        $day = $publish_date_arr[2];
        $source = 'publication/spark/' . $year . '/' . $month . '/' . $day . '/' . $url_title;
 
        $redirect = \Drupal::entityTypeManager()
          ->getStorage('redirect')
          ->loadByProperties([
            'redirect_source' => $source
          ]);
        
        // Create redirect if empty.
        if (empty($redirect)) {
          Redirect::create([
            'redirect_source' => $source ,
            'redirect_redirect' => 'entity:node/' . $nid,
            'status_code' => '301',
          ])->save();
          $this->logger()->notice('Created redirect node: ' . $nid);
          $counter++;
        }
      }
    }

    $this->logger()->notice('Total Redirect created ' . $counter);
  }

  private function getNewStories($newsType) {
    // Get News Type Article id.
    $term_query = \Drupal::entityQuery('taxonomy_term')
      ->accessCheck(TRUE)
      ->condition('vid', 'news_type')
      ->condition('name', $newsType);
    $result = $term_query->execute();
    
    if (empty($result)) {
      $this->logger()->notice('No taxonomy ' . $newsType . ' found.');
      return;
    }

    // Query to get all provus_news nodes with source_type 'spark'.
    $query = \Drupal::entityQuery('node')
      ->condition('type', 'provus_news')
      ->condition('field_news_type', reset($result))
      ->accessCheck(TRUE);  // Enable access checking
    
    return $query->execute();
  }

  private function getUrlTitle($nid) {
    $redirects = \Drupal::entityTypeManager()
      ->getStorage('redirect')
      ->loadByProperties([
        'redirect_redirect' => 'internal:/node/' . $nid
      ]);
    $url_title = "";
    if (!empty($redirects)) {
      foreach ($redirects as $redirect) {
        if (str_contains($redirect->redirect_source->path, 'news/archive')) {
          $source = explode("/", $redirect->redirect_source->path);
          $url_title = end($source);
          break;
        }
      }
    }

    return $url_title;
  }
}
