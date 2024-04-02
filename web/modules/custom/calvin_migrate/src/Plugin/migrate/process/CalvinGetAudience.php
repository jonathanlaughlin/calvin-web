<?php

namespace Drupal\calvin_migrate\Plugin\migrate\process;

use Drupal\migrate\ProcessPluginBase;
use Drupal\migrate\MigrateExecutableInterface;
use Drupal\migrate\Row;
use Drupal\taxonomy\Entity\Term;

/**
 * Perform custom value transformations.
 *
 * @MigrateProcessPlugin(
 *   id = "calvin_get_audience"
 * )
 *
 * @code
 * bundle:
 *   plugin: calvin_get_audience
 *   source: codes
 * @endcode
 */
class CalvinGetAudience extends ProcessPluginBase {

  /**
   * {@inheritdoc}
   */
  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {
    $audience = [
      'family' => 'Family',
      'generalPublic' => 'General Public',
      'alumni' => 'Alumni',
      'affiliateProfessor' => 'Affiliate Professor',
      'curr_stud' => 'Current Students',
      'emeritus' => 'Emeritus',
      'faculty' => 'Full-time faculty',
      'guestcontrib' => 'Guest Contributor',
      'instructor' => 'Instructor',
      'parents' => 'Parents',
      'staff' => 'Staff',
      'parttimeadjunct' => 'Part-Time/Adjunct',
      'pros_stud' => 'Prospective Students',
      'visitor' => 'Visitor',
      'facultynewspull' => 'FacultyNewsPull',
    ];
    $codes = explode(',', $value);

    $tids = [];
    // Early bail.
    if (empty($codes)) {
      return $tids;
    }
    foreach ($codes as $code) {
      if (!empty($audience[$code])) {
        // Look for term, if none create new one.
        $term = \Drupal::entityTypeManager()
          ->getStorage('taxonomy_term')
          ->loadByProperties([
            'name' => $audience[$code],
            'vid' => 'audience',
          ]);
        if (!empty($term)) {
          $term = reset($term);
        } 
        else {
          // Create a new term object.
          $term = Term::create([
            'name' => $audience[$code],
            'vid' => 'audience',
          ]);
          $term->save();
        }
        $tids[] = $term->id();
      }
    }
    return $tids;
  }
}
