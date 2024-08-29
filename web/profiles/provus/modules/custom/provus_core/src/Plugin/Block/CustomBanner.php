<?php

namespace Drupal\provus_core\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Entity\EntityTypeManager;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\Core\Url;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\media\Entity\Media;

/**
 * Provides a 'Custom Banner' block.
 *
 * @Block(
 *   id = "calvin_custom_banner",
 *   admin_label = @Translation("Custom Banner"),
 * )
 */
class CustomBanner extends BlockBase implements ContainerFactoryPluginInterface {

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
   * Creates a Majors and Programs Banner instance.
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
   */
  public function __construct(
    array $configuration,
    $plugin_id,
    $plugin_definition,
    ConfigFactoryInterface $config_factory,
    EntityTypeManager $entity_type_manager
  ) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
    $this->configFactory = $config_factory;
    $this->entityTypeManager = $entity_type_manager;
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
    );
  }

  /**
   * {@inheritdoc}
   */
  public function defaultConfiguration() {
    return [
      'label_display' => FALSE,
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function blockForm($form, FormStateInterface $form_state) {
    $form['eyebrow'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Eyebrow'),
      '#default_value' => !empty($this->configuration['eyebrow']) ? $this->configuration['eyebrow'] : '',
      '#maxlength' => 255,
    ];
    $form['title'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Banner Title'),
      '#default_value' => !empty($this->configuration['title']) ? $this->configuration['title'] : '',
      '#maxlength' => 1024,
    ];
    $form['subtitle'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Banner Subtitle'),
      '#default_value' => !empty($this->configuration['subtitle']) ? $this->configuration['subtitle'] : '',
      '#maxlength' => 1024,
    ];
    $form['links'] = [
      '#type' => 'multivalue',
      '#title' => $this->t('Links'),
      '#default_value' => !empty($this->configuration['links']) ? $this->configuration['links'] : [],
      'url' => [
        '#type' => 'url',
        '#title' => $this->t('URL'),
      ],
      'link_text' => [
        '#type' => 'textfield',
        '#title' => $this->t('Link Text'),
      ],
    ];
    $form['image'] = [
      '#type' => 'media_library',
      '#allowed_bundles' => ['image'],
      '#title' => $this->t('Upload your image'),
      '#default_value' => $this->configuration['image'],
      '#description' => $this->t('Upload or select your image.'),
    ];

    return $form;
  }


  /**
   * {@inheritdoc}
   */
  public function blockSubmit($form, FormStateInterface $form_state) {
    // Save configurations.
    $this->configuration['eyebrow'] = $form_state->getValue('eyebrow');
    $this->configuration['title'] = $form_state->getValue('title');
    $this->configuration['subtitle'] = $form_state->getValue('subtitle');
    $this->configuration['image'] = $form_state->getValue('image');


    $this->configuration['links'] = $form_state->getValue('links');
  }

  /**
   * {@inheritdoc}
   */
  public function build() {
    $media = !empty($this->configuration['image']) ? Media::load($this->configuration['image']) : '';
    $builder = $this->entityTypeManager->getViewBuilder('media');
    $build = !empty($media) ? [$builder->view($media, 'default')] : '';
    
    $links = [];
    if (!empty($this->configuration['links'])) {
      foreach ($this->configuration['links'] as $link) {
        $links[] = [
          '#url' => $link['url'],
          '#title' => $link['link_text'],
        ];
      }
    }
  
    $data = [
      '#data' => [
        'eyebrow' => $this->configuration['eyebrow'] ?? '',
        'title' => $this->configuration['title'],
        'subtitle' => [
          '#markup' => '<p>' . $this->configuration['subtitle'] . '</p>',
        ],
        'image' => $build,
        'links' => $links,
      ],
      '#contextual_links' => [
        'block' => [
          'route_parameters' => ['block' => $this->getPluginId()],
        ],
      ],
    ];

    // Update CTA on Department Node.
    $node = \Drupal::routeMatch()->getParameter('entity');
    if (\Drupal::routeMatch()->getParameter('node')) {
      $node = \Drupal::routeMatch()->getParameter('node');
    }
    elseif (\Drupal::routeMatch()->getParameter('node_preview')) {
      $node = \Drupal::routeMatch()->getParameter('node_preview');
    }

    // Early bail.
    if (empty($node)) {
      return $data;
    }

    if ($node->bundle() != 'department') {
      return $data;
    }
  
    // Reset Links.
    $data['#data']['links'] = [];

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
      $data['#data']['links'][] = $node_cta;
    }
    
    return $data;
  }

}
