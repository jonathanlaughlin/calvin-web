<?php

namespace Drupal\calvin_blocks\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\node\NodeInterface;

/**
 * Provides Social Links block.
 *
 * @Block(
 *   id = "calvin_student_org_social_links",
 *   admin_label = @Translation("Calvin Student Organization Social Links"),
 *   category = @Translation("Calvin Student Organization Social Links"),
 * )
 */
class CalvinStudentOrgSocialLinks extends BlockBase {

  /**
   * {@inheritdoc}
   */
  public function build() {
    $node = \Drupal::routeMatch()->getParameter('node');
    // Early bail if not node.
    if (!($node && $node instanceof NodeInterface)) {
      return [];
    }

    $socials = [];

    if ($node->hasField('field_facebook_link')) {
      $socials['facebook'] = $node->get('field_facebook_link')->uri;
    }
    if ($node->hasField('field_twitter_link')) {
      $socials['twitter'] = $node->get('field_twitter_link')->uri;
    }
    if ($node->hasField('field_instagram_link')) {
      $socials['instagram'] = $node->get('field_instagram_link')->uri;
    }
    if ($node->hasField('field_youtube_channel')) {
      $socials['youtube'] = $node->get('field_youtube_channel')->uri;
    }
    if ($node->hasField('field_website')) {
      $socials['website'] = $node->get('field_website')->uri;
    }

    return [
      '#theme' => 'calvin_social_links',
      '#data' => [
        'socials' => $socials,
      ],
      '#contextual_links' => [
        'block' => [
          'route_parameters' => ['block' => $this->getPluginId()],
        ],
      ],
    ];
  }
}
