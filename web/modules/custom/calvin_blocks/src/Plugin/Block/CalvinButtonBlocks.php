<?php

namespace Drupal\calvin_blocks\Plugin\Block;

use Drupal\Core\Block\BlockBase;

/**
* Provides an Button block.
*
*
* @Block(
*   id = "calvin_button_block",
*   admin_label = @Translation("Calvin Button Block"),
*   category = @Translation("Programatic Blocks"),
* )
*/
class CalvinButtonBlocks extends BlockBase {

  /**
   * {@inheritdoc}
   */
  public function build() {
    return [
       '#type' => 'provus_button',
    ];
  }
 }