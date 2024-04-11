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
      '#markup' => '
        <h2>' . $this->t('View As:') . '</h2>
        <div class="field field--name-field-provus-links field--type-link field--label-hidden field__items">
          <div class="field__item">
            <a href="/events/day" title="Day" class="btn btn-primary">
              <i class="fa fa-bars"></i>
              ' . $this->t('Day') . '
            </a>
          </div>
          <div class="field__item">
            <a href="/events/week" title="Week" class="btn btn-primary">
              <i class="fa fa-list"></i>
              ' . $this->t('Week') . '
            </a>
          </div>
          <div class="field__item">
            <a href="/events/month" title="Month" class="btn btn-primary">
              <i class="fa fa-calendar"></i>
              ' . $this->t('Month') . '
            </a>
          </div>
        </div>
      ',
    ];
  }
}