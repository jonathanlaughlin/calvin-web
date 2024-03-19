<?php

namespace Drupal\provus_core\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Entity\EntityTypeManager;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\media\Entity\Media;

/**
 * Provides a 'Body with sidebar menu' block.
 *
 * @Block(
 *   id = "calvin_body_with_sidebar_menu",
 *   admin_label = @Translation("Body with sidebar menu"),
 * )
 */
class BodyWithSidebarMenu extends BlockBase implements ContainerFactoryPluginInterface {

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

    $form['body'] = [
      '#type' => 'text_format',
      '#title' => $this->t('Body'),
      '#value' => !empty($this->configuration['body']) ? $this->configuration['body']['value'] : '',
      '#format' => !empty($this->configuration['body']) ? $this->configuration['body']['format'] : '',
    ];

    $form['content_override'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Override with the node content'),
      '#default_value' => !is_null($this->configuration['content_override']) ? $this->configuration['content_override'] : TRUE,
    ];

    $menu_links = \Drupal::entityTypeManager()->getStorage('menu')->loadByProperties(['locked' => false]);
    $menus = array_map(fn($menu) => $menu->get('label'), $menu_links);
    
    $form['sidebar_menu'] = [
      '#type' => 'select',
      '#title' => $this->t('Sidebar Menu'),
      '#options' => $menus ,
      '#default_value' => !empty($this->configuration['sidebar_menu']) ? $this->configuration['sidebar_menu'] : '',
    ];

    return $form;
  }


  /**
   * {@inheritdoc}
   */
  public function blockSubmit($form, FormStateInterface $form_state) {
    // Save configurations.
    $this->configuration['body'] = $form_state->getValue('body');
    $this->configuration['content_override'] = $form_state->getValue('content_override');
    $this->configuration['sidebar_menu'] = $form_state->getValue('sidebar_menu');
  }

  /**
   * {@inheritdoc}
   */
  public function build() {
    $node = \Drupal::routeMatch()->getParameter('node');
    $sidebar_label = !empty($node) ? $node->getTitle() : '';
    $body = $this->configuration['body'];
    $build_body = [
      '#type' => 'processed_text',
      '#text' => isset($body['value']) ? $body['value'] : '',
      '#format' => isset($body['format']) ? $body['format'] : 'full_html',
    ];
    $sidebar_menu = NULL;

    if ( $this->configuration['content_override'] && !empty($node)) {
      $build_body['#text'] = $node->body->value;
    }

    // Render the sidebar menu.
    $menu_tree_interface = \Drupal::menuTree();
    $menu_parameters = new \Drupal\Core\Menu\MenuTreeParameters();
    $menu_tree = $menu_tree_interface->load('department-menu', $menu_parameters);
    $manipulators = array(
      array(
        'callable' => 'menu.default_tree_manipulators:checkAccess',
      ),
      array(
        'callable' => 'menu.default_tree_manipulators:generateIndexAndSort',
      ),
    );

    $tree = $menu_tree_interface->transform($menu_tree, $manipulators);
    if (!empty($tree)) {
      $sidebar_menu = $menu_tree_interface->build($tree);
    }

    return [
      '#cache' => ['max-age' => 0],
      'body' => $build_body,
      'sidebar_label' => $sidebar_label,
      'sidebar_menu' => $sidebar_menu,
      '#contextual_links' => [
        'block' => [
          'route_parameters' => ['block' => $this->getPluginId()],
        ],
      ],
    ];
  }
}
