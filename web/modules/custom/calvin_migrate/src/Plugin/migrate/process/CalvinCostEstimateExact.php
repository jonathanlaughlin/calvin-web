<?php

namespace Drupal\calvin_migrate\Plugin\migrate\process;

use Drupal\migrate\ProcessPluginBase;
use Drupal\migrate\MigrateExecutableInterface;
use Drupal\migrate\Row;

/**
 * Perform custom value transformations.
 *
 * @MigrateProcessPlugin(
 *   id = "calvin_cost_estimate_exact"
 * )
 *
 * @code
 * bundle:
 *   plugin: calvin_cost_estimate_exact
 *   source: cost_estimate_exact
 * @endcode
 */
class CalvinCostEstimateExact extends ProcessPluginBase {

  /**
   * {@inheritdoc}
   */
  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {
    if (strtolower($value) === 'exact') {
      return true;
    } else {
      return false;
    }
  }
}
