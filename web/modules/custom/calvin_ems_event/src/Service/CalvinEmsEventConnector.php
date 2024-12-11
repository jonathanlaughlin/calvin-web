<?php

namespace Drupal\calvin_ems_event\Service;

use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Datetime\DrupalDateTime;
use Drupal\Core\Entity\EntityTypeManager;
use Drupal\Core\Site\Settings;
use Drupal\datetime\Plugin\Field\FieldType\DateTimeItemInterface;
use Drupal\node\Entity\Node;
use GuzzleHttp\Client;
use Psr\Log\LoggerInterface;

/**
 * Provides EMS Event Connector.
 *
 * @package Drupal\calvin_ems_event\Service\CalvinEmsEventConnector
 */
class CalvinEmsEventConnector {

  /**
   * Config Factory.
   *
   * @var \Drupal\Core\Config\ConfigFactoryInterface
   */
  protected $configSettings;

  /**
   * Settings.
   *
   * @var \Drupal\Core\Site\Settings
   */
  protected $settings;

  /**
   * Guzzle HTTP client.
   *
   * @var \GuzzleHttp\Client
   */
  protected $httpClient;

  /**
   * Logger.
   *
   * @var \Drupal\Core\Logger\LoggerChannelInterface
   */
  protected $logger;

  /**
   * Entity Type Manager.
   *
   * @var \Drupal\Core\Entity\EntityTypeManager
   */
  protected $entityTypeManager;

  /**
   * Constructs class variables.
   *
   * @param \Drupal\Core\Config\ConfigFactoryInterface $config_service
   *   Config Factory.
   * @param \Drupal\Core\Site\Settings $settings
   *   Settings.
   * @param \GuzzleHttp\Client $http_client
   *   Guzzle HTTP Client.
   * @param \Psr\Log\LoggerInterface $logger
   *   Drupal Logger Factory.
   * @param \Drupal\Core\Entity\EntityTypeManager $entityTypeManager
   *   The entity type manager service.
   */
  public function __construct(
    ConfigFactoryInterface $config_service,
    Settings $settings,
    Client $http_client,
    LoggerInterface $logger,
    EntityTypeManager $entityTypeManager
  ) {
    $this->configSettings = $config_service;
    $this->settings = $settings;
    $this->httpClient = $http_client;
    $this->logger = $logger;
    $this->entityTypeManager = $entityTypeManager;
  }

  /**
   * Requests Token from EMS Event API.
   */
  public function requestToken() {
    $uri = 'https://calvin.emscloudservice.com/platform/api/v1/clientauthentication';

    // Request parameters.
    $params = [
      'clientID' => !empty($this->settings->get('ems_event_client_id')) ? $this->settings->get('ems_event_client_id') : '',
      'secret' => !empty($this->settings->get('ems_event_secret')) ? $this->settings->get('ems_event_secret') : '',
    ];

    // Build Endpoint parameters.
    $headers = [
      'headers' => [
        'Accept' => 'application/json',
        'Content-type' => 'application/json',
      ],
      'body' => json_encode($params)
    ];

    // Make request.
    $data = [];
    try {
      $client = $this->httpClient->request('POST', $uri, $headers);
      // Get data.
      if ($client->getStatusCode() == 200) {
        $data = $client->getBody()->getContents();
        $data = json_decode($data, TRUE);
      }
    }
    catch (\Throwable $e) {
      $this->logger->error($e->getMessage());
    }

    return $data ?? [];
  }

  /**
   * Requests events from EMS Event API.
   *
   * @param string $token
   *   Requested token from authentication.
   */
  public function request($token) {
    if (empty($token)) {
      return [];
    }

    // Build minReserveStartTime.
    $date = new DrupalDateTime();
    $date->setTimezone(new \DateTimeZone(DateTimeItemInterface::STORAGE_TIMEZONE));
    $today = $date->format(DateTimeItemInterface::DATETIME_STORAGE_FORMAT) . 'Z';

    // Build URI.
    $uri = 'https://calvin.emscloudservice.com/platform/api/v1/bookings?udf=Booking%20Calendar:Yes&includeComponentRooms=false&minReserveStartTime=' . $today . '&pageSize=400';

    // Build Endpoint parameters.
    $headers = [
      'headers' => [
        'Accept' => 'application/json',
        'Content-type' => 'application/json',
        'x-ems-api-token' => $token ?? ''
      ],
    ];

    // Make request.
    $data = [];
    try {
      $client = $this->httpClient->request('GET', $uri, $headers);
      // Get data.
      if ($client->getStatusCode() == 200) {
        $data = $client->getBody()->getContents();
        $data = json_decode($data, TRUE);
      }
    }
    catch (\Throwable $e) {
      $this->logger->error($e->getMessage());
    }

    return $data ?? [];
  }

  /**
   * Add/update events based on request.
   *
   * @param array $events
   *   Array of events.
   */
  public function createEvents($events) {
    if (empty($events)) {
      return [];
    }
    // Loop through events.
    foreach ($events as $event) {
      // Check if node is existing.
      $node = $this->entityTypeManager
        ->getStorage('node')
        ->loadByProperties([
          //'title' => $event['eventName'],
          'field_identifier' => $event['id'],
          'type' => 'provus_event',
        ]);

      // Create new node if not existing.
      $node_process = '';
      if (empty($node)) {
        $node = Node::create(['type' => 'provus_event']);
        $node_process = 'Created';
      }
      else {
        $node = reset($node);
        $node_process = 'Updated';
      }
      // Event Type.
      $tid = '';
      $ems_type_id = $event['eventTypeId'] ?? '';
      // Event type mapping.
      $event_type = 'Other campus events';
      if (($ems_type_id == 4) || ($ems_type_id == 9) || ($ems_type_id == 10) || ($ems_type_id == 20) || ($ems_type_id == 25)) {
        $event_type = 'Arts & Entertainment';
      }
      elseif (($ems_type_id == 1) || ($ems_type_id == 8) || ($ems_type_id == 39) || ($ems_type_id == 40) || ($ems_type_id == 41)) {
        $event_type = 'Academic Calendar';
      }
      elseif ($ems_type_id == 5) {
        $event_type = 'Conferences';
      }
      elseif ($ems_type_id == 37) {
        $event_type = 'Faith & Worship';
      }
      elseif (($ems_type_id == 7) ||($ems_type_id == 12) || ($ems_type_id == 13) || ($ems_type_id == 23)) {
        $event_type = 'Lectures & Seminars';
      }
      elseif (($ems_type_id == 11) || ($ems_type_id == 27)) {
        $event_type = 'Sports';
      }
      // Load term name.
      if (!empty($event_type)) {
        $term = $this->entityTypeManager
          ->getStorage('taxonomy_term')
          ->loadByProperties([
            'name' => $event_type,
            'vid' => 'event_type',
          ]);
        if (!empty($term)) {
          $term = reset($term);
          $tid = $term->id();
        }
      }

      // Location.
      $location = !empty($event['room']['description']) ? $event['room']['description'] : '';

      // Construct fields.
      $node->set('title', $event['eventName']);
      $node->set('field_identifier', $event['id']);
      $node->set('field_event_type', $tid);
      $node->field_provus_smartdate->value = strtotime($event['eventStartTime']);
      $node->field_provus_smartdate->end_value = strtotime($event['eventEndTime']);
      $node->set('field_on_campus_location', $location);
      $node->set('moderation_state', 'published');
      $node->setPublished();
      $node->setChangedTime(date('U'));
      $node->save();

      // Log entry.
      $this->logger->info($node_process . ' Event: ' . $event['eventName']);
    }
  }

}
