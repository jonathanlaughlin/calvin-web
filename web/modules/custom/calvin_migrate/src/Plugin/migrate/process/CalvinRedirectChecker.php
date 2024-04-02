<?php

namespace Drupal\calvin_migrate\Plugin\migrate\process;

use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\migrate\ProcessPluginBase;
use Drupal\migrate\MigrateExecutableInterface;
use Drupal\migrate\MigrateSkipRowException;
use Drupal\migrate\Row;
use GuzzleHttp\Client;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Perform custom value transformations.
 *
 * @MigrateProcessPlugin(
 *   id = "calvin_redirect_checker"
 * )
 *
 * @code
 * bundle:
 *   plugin: calvin_redirect_checker
 *   source: file
 * @endcode
 */
class CalvinRedirectChecker extends ProcessPluginBase implements ContainerFactoryPluginInterface {

  /**
   * Guzzle HTTP client.
   *
   * @var \GuzzleHttp\Client
   */
  protected $httpClient;

  /**
   * Constructs a file_copy process plugin.
   *
   * @param array $configuration
   *   The plugin configuration.
   * @param string $plugin_id
   *   The plugin ID.
   * @param array $plugin_definition
   *   The plugin definition.
   * @param \GuzzleHttp\Client $http_client
   *   Guzzle HTTP Client.
   */
  public function __construct(array $configuration, $plugin_id, array $plugin_definition, Client $http_client) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
    $this->httpClient = $http_client;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition) {
    return new static(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $container->get('http_client')
    );
  }

  /**
   * {@inheritdoc}
   */
  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {
    if (!$this->isNotRedirected($value)) {
      $file_array = explode('/', $value);
      if ($file_array[2] == 'calvin.edu') {
        $file_array[2] = 'calvin-dev.dotcms.cloud';
      }
      elseif ($file_array[2] == 'calvin-dev.dotcms.cloud') {
        $file_array[2] = 'calvin.edu';
      }
      $new_file = implode('/', $file_array);

      if ($this->isNotRedirected($new_file)) {
        return $new_file;
      }
    }

    return $value;
  }

  /**
   * Function to validate redirect response.
   */
  private function isNotRedirected($url) {
    try {
      $client = $this->httpClient->request('GET', $url);
      $header = !empty($client->getHeader('Content-Type')) ? $client->getHeader('Content-Type')[0] : '';

      if ($client->getStatusCode() == 200 && !is_int(strpos($header, 'text'))) {
        return TRUE;
      }
    }
    catch (\Throwable $e) {
      throw new MigrateSkipRowException("File '{$url}' 404 not found.");
    }

    return FALSE;
  }

}
