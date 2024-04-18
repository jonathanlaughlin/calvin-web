<?php

namespace Drupal\calvin_blocks\Plugin\Block;

use Drupal\Core\Block\BlockBase;

/**
* Provides an TOC block.
*
*
* @Block(
*   id = "calvin_toc_blocks",
*   admin_label = @Translation("Calvin Table of Contents Block"),
*   category = @Translation("Programatic Blocks"),
* )
*/
class CalvinTableOfContents extends BlockBase {

 /**
  * {@inheritdoc}
  */
  public function build() {
    $build = [
      '#markup' => '<div id="toc-component"><h2>Table of Contents</h2></div>',
    ];
    // Attach the library to the block.
    $build['#attached']['library'][] = 'provus_calvin/table-of-contents';
    return $build;
  }
}
