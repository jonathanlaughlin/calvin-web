<?php

namespace Drupal\calvin_ems_event\Controller;

use Drupal\calvin_ems_event\Service\CalvinEmsEventConnector;
use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\RequestStack;

/**
 * Calvin EMS Event Feed endpoint.
 */
class CalvinEmsEventFeed extends ControllerBase {

  /**
   * Calvin EMS Event Connector.
   *
   * @var \Drupal\calvin_ems_event\Service\CalvinEmsEventConnector
   */
  protected $connector;

  /**
   * The current request.
   *
   * @var \Symfony\Component\HttpFoundation\Request
   */
  protected $request;

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static(
        $container->get('calvin_ems_event.connector'),
        $container->get('request_stack')
      );
  }

  /**
   * Constructs a new object.
   *
   * @param \Drupal\calvin_ems_event\Service\CalvinEmsEventConnector $connector
   *   EMS Event Connector service.
   * @param \Symfony\Component\HttpFoundation\RequestStack $request_stack
   *   The request stack object.
   */
  public function __construct(
    CalvinEmsEventConnector $connector,
    RequestStack $request_stack
  ) {
    $this->connector = $connector;
    $this->request = $request_stack->getCurrentRequest();
  }

  /**
   * Feeds page.
   */
  public function feeds() {
    $request_token = $this->connector->requestToken();
    $token = !empty($request_token['clientToken']) ? $request_token['clientToken'] : '';
    $output = !empty($this->connector->request($token)) ? $this->connector->request($token)['results'] : [];

    return new JsonResponse($output);
  }

}
