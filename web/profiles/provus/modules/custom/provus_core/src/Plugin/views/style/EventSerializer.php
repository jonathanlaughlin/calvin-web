<?php

namespace Drupal\provus_core\Plugin\views\style;

use Drupal\rest\Plugin\views\style\Serializer;

/**
 * Event Serializer.
 *
 * @ingroup views_style_plugins
 *
 * @ViewsStyle(
 *   id = "event_serializer",
 *   title = @Translation("Event serializer"),
 *   help = @Translation("Serializes views row data using the Serializer
 *   component."), display_types = {"data"}
 * )
 */
class EventSerializer extends Serializer {

  /**
   * {@inheritdoc}
   */
  public function render() {
    $results = $this->view->result;
    $new_results = [];
    $index = count($results);

    // Loop through results.
    foreach ($results as $result) {
      // Get start/end date.
      $field_start_date = $result->node__field_provus_smartdate_field_provus_smartdate_value ?? '';
      $field_end_date = $result->node__field_provus_smartdate_field_provus_smartdate_end_valu ?? '';
      $start_date = !empty($field_start_date) ? date('m-d-Y', $field_start_date) : '';
      $end_date = !empty($field_end_date) ? date('m-d-Y', $field_end_date) : '';
      // If start/end date not equal, create new results.
      if ($start_date != $end_date) {
        // Set current result's dates as equal.
        $result->node__field_provus_smartdate_field_provus_smartdate_end_valu = $field_start_date;
        // While start date isn't equal to end date, iterate.
        $i = 1;
        while ($start_date != $end_date) {
          $new_date = strtotime('+' . $i . ' day', $field_start_date);
          $start_date = date('m-d-Y', $new_date);
          // Set new results.
          $new_result = new $result();
          $new_result->index = $index;
          $new_result->_entity = $result->_entity;
          $new_result->node__field_provus_smartdate_field_provus_smartdate_value = $new_date;
          $new_result->node__field_provus_smartdate_field_provus_smartdate_end_valu = $new_date;
          $new_result->nid = $result->nid;
          $new_results[$index] = $new_result;
          $i++;
          $index++;
        }
      }
    }
    // Set finalized data by merging results and new results.
    $new_results = array_merge($results, $new_results);
    $this->view->result = $new_results;
    $this->view->total_rows = count($new_results);
    $this->view->element['#cache']['contexts'][] = 'url.query_args:steamid';
    // Render rows.
    $rows = [];
    foreach ($this->view->result as $row_index => $row) {
      $this->view->row_index = $row_index;
      $rows[] = $this->view->rowPlugin->render($row);
    }
    // Format.
    if ((empty($this->view->live_preview))) {
      $content_type = $this->displayHandler->getContentType();
    }
    else {
      $content_type = !empty($this->options['formats']) ? reset($this->options['formats']) : 'json';
    }

    return $this->serializer->serialize($rows, $content_type, ['views_style_plugin' => $this]);
  }
}
