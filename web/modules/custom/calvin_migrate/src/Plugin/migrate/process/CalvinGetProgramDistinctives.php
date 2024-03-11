<?php

namespace Drupal\calvin_migrate\Plugin\migrate\process;

use Drupal\migrate\ProcessPluginBase;
use Drupal\migrate\MigrateExecutableInterface;
use Drupal\migrate\Row;

/**
 * Perform custom value transformations.
 *
 * @MigrateProcessPlugin(
 *   id = "calvin_get_program_distinctives"
 * )
 *
 * @code
 * bundle:
 *   plugin: calvin_get_program_distinctives
 *   source: json
 * @endcode
 */
class CalvinGetProgramDistinctives extends ProcessPluginBase {

  /**
   * {@inheritdoc}
   */
  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {
    if (!empty($value)) {
      $json_array = (array) json_decode($value);
      $html = '';
      if (!empty($json_array)) {
        $html .= '<ul>';
        foreach ($json_array as $key => $label) {
          $html .= '<li><p>';
          $html .= '<b>' . $key . '</b>&nbsp;' . $label;
          $html .= '</p></li>';
        }
        $html .= '</ul>';
      }
      $value = $html;
    }

    return $value;
  }

}
