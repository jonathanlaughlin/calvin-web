/**
 * @file
 * Global utilities.
 *
 */
(function($, Drupal) {

  'use strict';

  Drupal.behaviors.provus_advance_calendar = {
    attach: function(context, settings) {
      Date.prototype.getWeek = function() {

        // Create a copy of this date object
        var target  = new Date(this.valueOf());

        // ISO week date weeks start on monday, so correct the day number
        var dayNr   = (this.getDay() + 6) % 7;

        // Set the target to the thursday of this week so the
        // target date is in the right year
        target.setDate(target.getDate() - dayNr + 3);

        // ISO 8601 states that week 1 is the week with january 4th in it
        var jan4    = new Date(target.getFullYear(), 0, 1);

        // Number of days between target date and january 4th
        var dayDiff = (target - jan4) / 86400000;

        if(new Date(target.getFullYear(), 0, 1).getDay() < 5) {
          // Calculate week number: Week 1 (january 4th) plus the
          // number of weeks between target date and january 4th
          return 1 + Math.ceil(dayDiff / 7);
        }
        else {  // jan 4th is on the next week (so next week is week 1)
          return Math.ceil(dayDiff / 7);
        }
      };

      function getDateRangeOfWeek(weekNo){
        var d1 = new Date();
        var numOfdaysPastSinceLastMonday = eval(d1.getDay());
        d1.setDate(d1.getDate() - numOfdaysPastSinceLastMonday);
        var weekNoToday = d1.getWeek();
        var weeksInTheFuture = eval( weekNo - weekNoToday );
        d1.setDate(d1.getDate() + eval( 7 * weeksInTheFuture ));
        var rangeIsFrom = eval(d1.getMonth()+1) +"/" + d1.getDate() + "/" + d1.getFullYear();
        d1.setDate(d1.getDate() + 6);
        var rangeIsTo = eval(d1.getMonth()+1) +"/" + d1.getDate() + "/" + d1.getFullYear() ;
        return rangeIsFrom + " to "+rangeIsTo;
    };

    var weekNumber = $('.week-number').text();
    $('.week-number').text('Week of ' + getDateRangeOfWeek(weekNumber)).addClass('show');

    $('.view-display-id-block_3 .calendar-calendar tbody tr td.today').parent('tr').addClass('this-week-highlight');
    }
  }

})(jQuery, Drupal);
