<?php

namespace Drupal\provus_core\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Datetime\DrupalDateTime;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\Core\Routing\CurrentRouteMatch;
use Drupal\datetime\Plugin\Field\FieldType\DateTimeItemInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Provides a 'Calendar Links' Block.
 *
 * @Block(
 *   id = "calendar_links",
 *   admin_label = @Translation("Calendar Links"),
 *   category = @Translation("Calendar Links"),
 * )
 */
class CalendarLinks extends BlockBase implements ContainerFactoryPluginInterface {

  /**
   * Current Route Match.
   *
   * @var \Drupal\Core\Routing\CurrentRouteMatch
   */
  protected $currentRoute;

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition) {
    return new static(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $container->get('current_route_match')
    );
  }

  /**
   * Constructs a new Navigation objects.
   *
   * @param array $configuration
   *   A configuration array containing information about the plugin instance.
   * @param string $plugin_id
   *   The plugin_id for the plugin instance.
   * @param string $plugin_definition
   *   The plugin implementation definition.
   * @param \Drupal\Core\Routing\CurrentRouteMatch $current_route_match
   *   Current route match service.
   */
  public function __construct(
    array $configuration,
    $plugin_id,
    $plugin_definition,
    CurrentRouteMatch $current_route_match
  ) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
    $this->currentRoute = $current_route_match;
  }

  /**
   * {@inheritdoc}
   */
  public function build() {
    $node = $this->currentRoute->getParameter('node');
    // Bail early if there's no node.
    if (empty($node)) {
      return [];
    }

    // Location.
    $off_campus = $node->field_on_campus_location->value ?? '';
    $location = $node->field_address->getValue() ?? [];
    $location_array = [
      !empty($location[0]['address_line1']) ? $location[0]['address_line1'] : '',
      !empty($location[0]['address_line2']) ? $location[0]['address_line2'] : '',
      !empty($location[0]['address_line3']) ? $location[0]['address_line3'] : '',
      !empty($location[0]['locality']) ? $location[0]['locality'] : '',
      !empty($location[0]['administrative_area']) ? $location[0]['administrative_area'] : '',
      !empty($location[0]['postal_code']) ? $location[0]['postal_code'] : '',
      !empty($location[0]['country_code']) ? $location[0]['country_code'] : '',
    ];
    $location_array = implode(' ', $location_array);
    $address = $off_campus . ' ' . $location_array;

    // Date.
    $date = $node->field_provus_smartdate->getValue() ?? [];

    return [
      '#data' => [
        'title' => $node->title->value ?? '',
        'start_date' => !empty($date[0]['value']) ? $this->constructDate($date[0]['value']) : '',
        'end_date' => !empty($date[0]['end_value']) ? $this->constructDate($date[0]['end_value']) : '',
        'body' => $node->body->value ?? '',
        'location' => $address,
      ],
    ];
  }

  /**
   * Construct DateTime format.
   *
   * @param int $timestamp
   * @return object
   */
  private function constructDate($timestamp) {
    $constructed_date = date('Y-m-d H:i:s', $timestamp);
    $constructed_date = new DrupalDateTime($constructed_date);

    return $constructed_date;
  }

}