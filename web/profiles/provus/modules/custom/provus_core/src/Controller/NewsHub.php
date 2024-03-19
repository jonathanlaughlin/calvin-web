<?php

namespace Drupal\provus_core\Controller;

use Drupal\Core\Controller\ControllerBase;

/**
 * News hub homepage.
 */
class NewsHub extends ControllerBase {

  /**
   * Returns the News hub homepage.
   */
  public function page() {
    $output = [];
    // Featured News.
    $output[] = views_embed_view('provus_news', 'featured_news');
    // Most Read.
    $output[] = views_embed_view('provus_news', 'most_read');
    // Recent News.
    $output[] = views_embed_view('provus_news', 'recent_news');

    return $output;
  }

}
