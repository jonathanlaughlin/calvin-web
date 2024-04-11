<?php

namespace Drupal\calvin_blocks\Plugin\Block;

use Drupal\Core\Block\BlockBase;

/**
* Provides the Calendar Buttons block.
*
*
* @Block(
*   id = "calvin_calendar_buttons",
*   admin_label = @Translation("Calvin Calendar Buttons"),
*   category = @Translation("Programatic Blocks"),
* )
*/
class CalvinCalendarButtons extends BlockBase {

  /**
    * {@inheritdoc}
    */
  public function build() {
    return [
      '#theme' => 'calvin_calendar_buttons',
      '#contextual_links' => [
        'block' => [
          'route_parameters' => ['block' => $this->getPluginId()],
        ],
      ],
    ];
  }
}