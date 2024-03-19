<?php

namespace Drupal\calvin_blocks\Plugin\Block;

use Drupal\Core\Block\BlockBase;

/**
* Provides an HR block.
*
*
* @Block(
*   id = "calvin_divider_blocks",
*   admin_label = @Translation("Calvin Divider Block"),
*   category = @Translation("Programatic Blocks"),
* )
*/
class CalvinDividerBlocks extends BlockBase {

 /**
  * {@inheritdoc}
  */
 public function build() {
   return [
      '#markup' => '<hr>',
   ];
 }
}