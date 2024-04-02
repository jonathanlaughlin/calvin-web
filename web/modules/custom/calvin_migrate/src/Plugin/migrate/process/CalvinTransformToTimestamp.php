<?php

namespace Drupal\calvin_migrate\Plugin\migrate\process;

use Drupal\Component\Datetime\DateTimePlus;
use Drupal\migrate\ProcessPluginBase;
use Drupal\migrate\MigrateExecutableInterface;
use Drupal\migrate\Row;

/**
 * Perform custom value transformations. Transform Date Format to Timestamp.
 *
 * @MigrateProcessPlugin(
 *   id = "calvin_transform_to_timestamp"
 * )
 *
 * @code
 * bundle:
 *   plugin: calvin_transform_to_timestamp
 *   source: date
 *   from_format: 'n/j/Y G:i:s'
 *   to_format: 'Y-m-d\TH:i:s'
 *   from_timezone: 'GMT'
 *   to_timezone: 'GMT'
 * @endcode
 */
class CalvinTransformToTimestamp extends ProcessPluginBase {

  /**
   * {@inheritdoc}
   */
  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {

    if (empty($value) && $value !== '0' && $value !== 0) {
      return '';
    }

    // Validate the configuration.
    if (empty($this->configuration['from_format'])) {
      throw new MigrateException('Format date plugin is missing from_format configuration.');
    }
    if (empty($this->configuration['to_format'])) {
      throw new MigrateException('Format date plugin is missing to_format configuration.');
    }

    $fromFormat = $this->configuration['from_format'];
    $toFormat = $this->configuration['to_format'];
    $system_timezone = date_default_timezone_get();
    $default_timezone = !empty($system_timezone) ? $system_timezone : 'UTC';
    $from_timezone = $this->configuration['from_timezone'] ?? $default_timezone;
    $to_timezone = $this->configuration['to_timezone'] ?? $default_timezone;

    try {
      $transformed = DateTimePlus::createFromFormat($fromFormat, $value, $from_timezone)
        ->format($toFormat, [
        'timezone' => $to_timezone,
      ]);

      if ($toFormat == 'U') {
        $transformed = $transformed + 14400; // +4 hours.
      }
      else {
        $timestamp = DateTimePlus::createFromFormat($fromFormat, $value, $from_timezone)
          ->format('U', [
          'timezone' => $to_timezone,
        ]);
        $timestamp = $timestamp + 14400; // +4 hours.
        $transformed = DateTimePlus::createFromFormat('U', $timestamp, $from_timezone)
          ->format($toFormat, [
          'timezone' => $to_timezone,
        ]);
      }
    } catch (\InvalidArgumentException $e) {
      throw new MigrateException(sprintf("Format date plugin could not transform '%s' using the format '%s'. Error: %s", $value, $fromFormat, $e
        ->getMessage()), $e
        ->getCode(), $e);
    } catch (\UnexpectedValueException $e) {
      throw new MigrateException(sprintf("Format date plugin could not transform '%s' using the format '%s'. Error: %s", $value, $fromFormat, $e
        ->getMessage()), $e
        ->getCode(), $e);
    }

    return $transformed;
  }

}
