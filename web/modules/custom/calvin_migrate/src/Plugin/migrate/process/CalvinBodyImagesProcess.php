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
 * Process all body's images.
 *
 * @MigrateProcessPlugin(
 *   id = "calvin_body_images_process"
 * )
 *
 * @code
 * bundle:
 *   plugin: calvin_body_images_process
 *   source: body
 * @endcode
 */
class CalvinBodyImagesProcess extends ProcessPluginBase implements ContainerFactoryPluginInterface {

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
    if (!empty($value)) {
      $pattern = '/<img.*?src=["\'](.*?)["\'].*?>/i';
      preg_match_all($pattern, $value, $matches);

      // Loop through matched images
      foreach ($matches[0] as $index => $imgTag) {
        $currentSrc = $matches[1][$index];
        // Check if the src is relative
        if (strpos($currentSrc, 'http') !== 0) {
          $src = 'https://calvin.edu' . $currentSrc;
          $fileName = basename($src);
          // Check file exists.
          $i = 1;
          do {
            $saveToPath = ($i == 1) ? 'public://images/' . $fileName : 'public://images/' . $fileName . $i;
            $i++;
          } while (file_exists($saveToPath));

          try {
            $response = $this->httpClient->request('GET', $src, ['sink' => $saveToPath]);
            // Check if the request was successful
            if ($response->getStatusCode() === 200) {
              $newSrc = \Drupal::service('file_url_generator')
                ->generateAbsoluteString($saveToPath);
              // Replace src with the new one.
              $value = str_replace($currentSrc, $newSrc, $value);
            }
            else {
              throw new MigrateSkipRowException("Failed to download the file. Unexpected status code: " . $response->getStatusCode());
            }
          } catch (\Exception $e) {
            throw new MigrateSkipRowException("Failed to download the file. " . $e->getMessage());
          }
        }
      }
    }
    return mb_convert_encoding($value, 'UTF-8', 'UTF-8');
  }

}
