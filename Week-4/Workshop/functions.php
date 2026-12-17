<?php
function getCoursesByLevel($courses, $level)
{
    $matchingCourses = [];

    foreach ($courses as $course) {
        if ($course["category"]["Level"] === $level) {
            $matchingCourses[] = $course;
        }
    }

    return $matchingCourses;
}
function getCourseSummaries($courses)
{
    $summaries = [];

    foreach ($courses as $course) {
        $title = $course["title"];
        $level = $course["category"]["Level"];
        $length = $course["category"]["Length"];

        $summaries[] = $title . " - " . $level . " - " . $length;
    }

    return $summaries;
}


function getTotalWeeks($courses)
{
    $totalWeeks = 0;

    foreach ($courses as $course) {
        // The Length value looks like "6 weeks", so extract its number.
        $weeks = (int) $course["category"]["Length"];
        $totalWeeks += $weeks;
    }

    return $totalWeeks;
}

function formatDuration($weeks)
{
    if ($weeks === 1) {
        return $weeks . " week";
    }

    return $weeks . " weeks";
}

?>