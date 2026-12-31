<?php

namespace ChurchCRM\model\ChurchCRM;

use ChurchCRM\model\ChurchCRM\Base\VolunteerOccurrenceQuery as BaseVolunteerOccurrenceQuery;
use Propel\Runtime\ActiveQuery\Criteria;

/**
 * Skeleton subclass for performing query and update operations on the 'volunteer_occurrence_vocc' table.
 *
 * Volunteer Management v2 (#9705).
 */
class VolunteerOccurrenceQuery extends BaseVolunteerOccurrenceQuery
{
    /**
     * Occurrences that start on or after the date, or are still running when it begins.
     * The end follows `VolunteerScheduleService::shiftedWindow()`: the event's, moved by the
     * schedule's offset unless the event is all day.
     *
     * @param string $date Y-m-d
     */
    public function filterByNotEndedBefore(string $date): static
    {
        return $this
            ->leftJoinEvent('OngoingEvent')
            ->leftJoinSchedule('OngoingSchedule')
            ->condition('startsFrom', $this->getModelAliasOrName() . '.OccurrenceDate >= ?', $date)
            ->condition(
                'stillRunning',
                'DATE_ADD(OngoingEvent.End, INTERVAL IF('
                    . "TIME(OngoingEvent.Start) = '00:00:00' AND TIME(OngoingEvent.End) = '00:00:00', "
                    . '0, OngoingSchedule.EndOffsetMinutes) MINUTE) > ?',
                $date . ' 00:00:00'
            )
            ->where(['startsFrom', 'stillRunning'], Criteria::LOGICAL_OR);
    }
}
