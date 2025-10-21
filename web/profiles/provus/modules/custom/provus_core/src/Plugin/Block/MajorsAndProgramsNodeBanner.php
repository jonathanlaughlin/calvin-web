<?php

namespace Drupal\provus_core\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Entity\EntityTypeManager;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\Core\Url;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\RequestStack;

/**
 * Provides a 'Majors and Programs Node Banner' block.
 *
 * @Block(
 *   id = "calvin_majors_and_programs_node_banner",
 *   admin_label = @Translation("Majors and Programs Node Banner"),
 * )
 */
class MajorsAndProgramsNodeBanner extends BlockBase implements ContainerFactoryPluginInterface {

  /**
   * Stores the configuration factory.
   *
   * @var \Drupal\Core\Config\ConfigFactoryInterface
   */
  protected $configFactory;

  /**
   * Entity Type Manager.
   *
   * @var \Drupal\Core\Entity\EntityTypeManager
   */
  protected $entityTypeManager;

  /**
   * The current request.
   *
   * @var \Symfony\Component\HttpFoundation\RequestStack
   */
  protected $request;

  /**
   * Creates a Majors and Programs Node Banner instance.
   *
   * @param array $configuration
   *   A configuration array containing information about the plugin instance.
   * @param string $plugin_id
   *   The plugin_id for the plugin instance.
   * @param mixed $plugin_definition
   *   The plugin implementation definition.
   * @param \Drupal\Core\Config\ConfigFactoryInterface $config_factory
   *   The factory for configuration objects.
   * @param \Drupal\Core\Entity\EntityTypeManager $entity_type_manager
   *   The entity type manager service.
   * @param \Symfony\Component\HttpFoundation\RequestStack $request_stack
   *   The request stack object.
   */
  public function __construct(
    array $configuration,
    $plugin_id,
    $plugin_definition,
    ConfigFactoryInterface $config_factory,
    EntityTypeManager $entity_type_manager,
    RequestStack $request_stack
  ) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
    $this->configFactory = $config_factory;
    $this->entityTypeManager = $entity_type_manager;
    $this->request = $request_stack->getCurrentRequest();
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition) {
    return new static(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $container->get('config.factory'),
      $container->get('entity_type.manager'),
      $container->get('request_stack')
    );
  }

  public function build() {
    // Get the entity or node object of the current page if available.
    $node = \Drupal::routeMatch()->getParameter('entity');
    if (\Drupal::routeMatch()->getParameter('node')) {
      $node = \Drupal::routeMatch()->getParameter('node');
    }
    elseif (\Drupal::routeMatch()->getParameter('node_preview')) {
      $node = \Drupal::routeMatch()->getParameter('node_preview');
    }

    if (empty($node)) {
      return [];
    }

    // Eyebrow.
    $eyebrow = '';
    if (!empty($node->field_school->target_id)) {
      $school_id = $node->field_school->target_id;
      $school = $this->entityTypeManager->getStorage('node')->load($school_id);
      $eyebrow = $school->getTitle();
    }

    // Image.
    $banner = '';
    if (!empty($node->field_banner_image->entity)) {
      $media = $node->field_banner_image->entity;
      $builder = $this->entityTypeManager->getViewBuilder('media');
      $banner = [$builder->view($media, 'default')];
    }

    // Program.
    $program = '';
    if (!empty($node->field_level_of_study->target_id)) {
      $level_of_study_id = $node->field_level_of_study->target_id;
      $level_of_study = $this->entityTypeManager->getStorage('taxonomy_term')->load($level_of_study_id);
      $program = (string) $this->t('@level Program', ['@level' => $level_of_study->name->value]);
    }

    // Location. AKA Delivery mode.
    $locations = [];
    $locations_string = '';
    if (!empty($node->field_delivery_mode)) {
        foreach ($node->field_delivery_mode as $item) {
            if (!empty($item->target_id)) {
                $delivery_mode = $this->entityTypeManager->getStorage('taxonomy_term')->load($item->target_id);
                if ($delivery_mode) {
                    $locations[] = $delivery_mode->name->value;
                    //$locations_string .= $delivery_mode->name->value . ',';
                }
            }
        }
    }
    $location = implode(', ', $locations);

    // Links.
    $links = [];

     // Override links here.
    $drupal_fields = [
      'field_provus_banner_cta1_ovr',
      'field_provus_banner_cta2_ovr',
      'field_provus_banner_cta3_ovr'
    ];

    foreach ($drupal_fields as $field) {
      $node_cta['#url'] = '';
      $node_cta['#title'] = '';

      if ($node->hasField($field) && 
      !$node->get($field)->isEmpty()) {
        if (Url::fromUri($node->get($field)->uri)->toString() != '') {
          $node_cta['#url'] = Url::fromUri($node->get($field)->uri)->toString();
        }
        if ($node->get($field)->title != '') {
          $node_cta['#title'] = $node->get($field)->title;
        }
      }
      $links[] = $node_cta;
    }

    return [
      '#data' => [
        'eyebrow' => $eyebrow,
        'title' => !empty($node) ? $node->getTitle() : '',
        'image' => $banner,
        'program' => $program,
        'location' => $location,
        'links' => $links,
      ],
      '#contextual_links' => [
        'block' => [
          'route_parameters' => ['block' => $this->getPluginId()],
        ],
      ],
    ];
  }
}
