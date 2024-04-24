<?php

namespace Drupal\calvin_blocks\Plugin\Block;

use Drupal\Core\Block\BlockBase;

/**
* Provides the Related Sparks block.
*
*
* @Block(
*   id = "calvin_related_sparks",
*   admin_label = @Translation("Calvin Related Sparks"),
*   category = @Translation("Programatic Blocks"),
* )
*/
class CalvinRelatedSparks extends BlockBase {

  /**
    * {@inheritdoc}
    */
  public function build() {
    $term = \Drupal::entityTypeManager()
    ->getStorage('taxonomy_term')
    ->loadByProperties([
      'name' => 'spark',
      'vid' => 'news_type',
    ]);

    $sparks = [];
    $current_id = null;
    $issue_id = null;

    // Get the entity or node object of the current page if available.
    $node = \Drupal::routeMatch()->getParameter('entity');
    if (\Drupal::routeMatch()->getParameter('node')) {
      $node = \Drupal::routeMatch()->getParameter('node');
    }
    elseif (\Drupal::routeMatch()->getParameter('node_preview')) {
      $node = \Drupal::routeMatch()->getParameter('node_preview');
    }

    if (!empty($term)) {
      if ($node) {
        if ($node->bundle() === 'provus_news') {
          $current_id = $node->id();
          $issue_id = $node->field_related_issue->target_id;
        }

        if ($node->bundle() === 'provus_page') {
          // Latest issue.
          $issue_id = $this->getLatestIssue();
        }
      }

      $term = reset($term);
      // Query publications associated with the current user.
      $query = \Drupal::entityQuery('node')
        ->condition('type', 'provus_news')
        ->condition('field_news_type', $term->id())
        ->sort('field_provus_publish_date', 'DESC')
        ->accessCheck(TRUE);

      if (!empty($current_id)) {
        // Exclude active node.
        $query->condition('nid', $current_id, '!=');
      }

      if (!empty($issue_id)) {
        // Exclude active node.
        $query->condition('field_related_issue', $issue_id);
      }

      $nids = $query->execute();
      if (!empty($nids)) {
        $nodes = \Drupal::entityTypeManager()
          ->getStorage('node')->loadMultiple($nids);
        $i = 0;
        foreach ($nodes as $node) {
          $view_mode = 'provus_card_news';
          if ($i === 0) {
            $view_mode = 'card_news_first';
          }
          $sparks[] = \Drupal::entityTypeManager()
            ->getViewBuilder('node')
            ->view($node, $view_mode);
          $i++;
        }
      }
    }

    return [
      'sparks' => $sparks,
      '#cache' => [
        'contexts' => ['url', 'url.path'],
      ],
      '#contextual_links' => [
        'block' => [
          'route_parameters' => ['block' => $this->getPluginId()],
        ],
      ],
    ];
  }

  private function getLatestIssue() {
    $query = \Drupal::entityQuery('node')
      ->condition('type', 'issue')
      ->sort('created', 'DESC')
      ->sort('field_provus_publish_date', 'DESC')
      ->range(0, 1)
      ->accessCheck(TRUE);

    $nids = $query->execute();

    return !empty($nids) ? reset($nids) : null;
  }
}
