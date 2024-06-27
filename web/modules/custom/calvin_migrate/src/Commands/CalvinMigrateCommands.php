<?php

namespace Drupal\calvin_migrate\Commands;

use Drush\Commands\DrushCommands;
use Drupal\node\Entity\Node;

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
}
