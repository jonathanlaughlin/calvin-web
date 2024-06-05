<?php

namespace Drupal\calvin_admin\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Calvin Live Event Settings Form.
 *
 * @package Drupal\calvin_admin\Form
 */
class LiveEventSettings extends ConfigFormBase {

  /** 
   * Config settings.
   *
   * @var string
   */
  const SETTINGS = 'calvin_admin.live_event_settings';

  /** 
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'calvin_admin_live_event';
  }

  /** 
   * {@inheritdoc}
   */
  protected function getEditableConfigNames() {
    return [
      static::SETTINGS,
    ];
  }

  /** 
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state) {
    $config = $this->config(static::SETTINGS);

    $default_message = 'You are in the correct location for today\'s presentation!
    The pre-show will begin at {{ pre_live_start_date_time }}. Presentation will begin at {{ live_start_date_time }}. 
    The video feed will come up on this page. Note: If you visit before {{ pre_live_start_date_time }}, 
    please refresh your browser after {{ pre_live_start_date_time }} to begin the video feed OR 
    close down your browser and follow the link you used to get here 
    (either from your email reminder or from calvin.edu/january) 
    after {{ pre_live_start_date_time }}.
    <br/>
    Looking forward to a great event!';

    if (!empty($config->get('live_event_message'))) {
      $default_message = $config->get('live_event_message')['value'];
    }
  
    $form['live_event_message'] = [
      '#title' => 'Live Event Message',
      '#type' => 'text_format',
      '#default_value' =>  $default_message,
      '#format' => 'basic_html',
      '#description' => t(
        'This message will appear before the live stream event.</br>
        Please use placeholders <strong>{{ pre_live_start_date_time }} </strong>
        and <strong>{{ live_start_date_time }}</strong> to use the event\'s date.'
      ),
    ];
    
    return parent::buildForm($form, $form_state);
  }

  /** 
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    // Retrieve the configuration.
    $settings = $this->config(static::SETTINGS);
    $settings->set('live_event_message', $form_state->getValue('live_event_message'));
    $settings->save();
    parent::submitForm($form, $form_state);
  }
}
