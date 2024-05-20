<?php

namespace Drupal\calvin_blocks\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\node\NodeInterface;

/**
* Provides the ACALOG Integration.
*
*
* @Block(
*   id = "calvin_acalog_integration",
*   admin_label = @Translation("Calvin ACALOG Integration"),
*   category = @Translation("Programatic Blocks"),
* )
*/
class CalvinAcalog extends BlockBase {

  /**
    * {@inheritdoc}
    */
  public function build() {
    $node = \Drupal::routeMatch()->getParameter('node');
    // Early bail if not node.
    if (!($node && $node instanceof NodeInterface)) {
      return [];
    }
    // Set catalog code value.
    $code = '';
    if ($node->hasField('field_catalog_code_api') && !$node->get('field_catalog_code_api')->isEmpty()) {
      $codes = [];
      foreach ($node->get('field_catalog_code_api') as $api_code) {
        if (empty($api_code->value)) {
          continue;
        }
        $codes[] = $api_code->value;
      }
    }
    // Return data.
    return [
      '#theme' => 'calvin_acalog_integration',
      '#data' => [
        'codes' => $codes,
      ],
      '#contextual_links' => [
        'block' => [
          'route_parameters' => ['block' => $this->getPluginId()],
        ],
      ],
    ];
  }
}
