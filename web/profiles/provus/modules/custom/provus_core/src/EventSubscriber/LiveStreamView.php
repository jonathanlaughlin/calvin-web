<?php

namespace Drupal\provus_core\EventSubscriber;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpKernel\Event\RequestEvent;

/**
 * Live Stream View.
 */
class LiveStreamView implements EventSubscriberInterface {

  /**
   * Entity Type Manager.
   *
   * @var \Drupal\Core\Entity\EntityTypeManagerInterface
   */
  protected $entityTypeManager;

  /**
   * The current request.
   *
   * @var \Symfony\Component\HttpFoundation\Request
   */
  protected $request;

  /**
   * Constructs a new object.
   *
   * @param \Drupal\Core\Entity\EntityTypeManagerInterface $entity_type_manager
   *   The entity type manager service.
   * @param \Symfony\Component\HttpFoundation\RequestStack $request_stack
   *   The request stack object.
   */
  public function __construct(
    EntityTypeManagerInterface $entity_type_manager,
    RequestStack $request_stack
  ) {
    $this->entityTypeManager = $entity_type_manager;
    $this->request = $request_stack->getCurrentRequest();
  }


  /**
   * {@inheritdoc}
   */
  public static function getSubscribedEvents() {
    return [
      'kernel.request' => [
        ['processLiveStream']
      ],
    ];
  }

  /**
   * Process publication status of Live Stream based on Event time.
   *
   * @param \Symfony\Component\HttpKernel\Event\RequestEvent $event
   */
  public function processLiveStream(RequestEvent $event) {
    $node = $this->request->attributes->get('node');
    // Bail early if not node, nor Live Stream.
    if (empty($node)) {
      return FALSE;
    }
    if ($node->gettype() !== 'live_streams') {
      return FALSE;
    }
    // Get referenced event.
    $event_nid = $node->field_event->target_id ?? '';
    $event_node = \Drupal::entityTypeManager()
      ->getStorage('node')
      ->load($event_nid);
    // Event start time.
    $start_time = $event_node->field_provus_smartdate->value ?? '';
    // Compare start time with time now.
    if (date('U') > $start_time) {
      // Save node as unpublished.
      $node->set('moderation_state', 'draft');
      $node->setUnpublished();
      $node->save();
    }
    // Compare start time with time now, -20 minutes.
    elseif (date('U') >= ($start_time - 1200)) {
      // Save node as published.
      $node->set('moderation_state', 'published');
      $node->setPublished();
      $node->save();
    }
  }

}
