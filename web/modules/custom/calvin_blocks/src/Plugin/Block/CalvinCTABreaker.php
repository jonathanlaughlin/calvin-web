<?php

namespace Drupal\calvin_blocks\Plugin\Block;

use Drupal\Core\Block\BlockBase;

/**
* Provides an CTA Breaker block.
*
*
* @Block(
*   id = "calvin_cta_breaker",
*   admin_label = @Translation("Calvin CTA Breaker"),
*   category = @Translation("Programatic Blocks"),
* )
*/
class CalvinCTABreaker extends BlockBase {

  /**
   * {@inheritdoc}
   */
  public function build() {
    $node = \Drupal::routeMatch()->getParameter('node');
    $application_link = [];
    if (!empty($node) && $node->bundle() === 'off_campus_programs') {
      $application_link = [
        'url' => $node->field_application_link->uri,
        'title' => $node->field_application_link->title
      ];
    }
    return [
      'application_link' => $application_link
    ];
  }
 }
