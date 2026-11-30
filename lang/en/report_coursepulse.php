<?php
// This file is part of Moodle - https://moodle.org/
// Moodle is free software: you can redistribute it and/or modify it under the
// terms of the GNU General Public License as published by the Free Software
// Foundation, either version 3 of the License, or (at your option) any later version.
// Moodle is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY;
// without even the implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
/**
 * CoursePulse course engagement dashboard.
 *
 * @package report_coursepulse
 * @copyright 2026 Franklin David Moya Davila / SiteEcuador
 * @license https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
defined('MOODLE_INTERNAL') || die();
$string['pluginname'] = 'CoursePulse — Course dashboard';
$string['coursepulse:view'] = 'View the course engagement dashboard';
$string['coursepulse:viewips'] = 'View learner connection IP addresses';
$string['coursepulse:export'] = 'Export course engagement data';
$string['privacy:metadata'] = 'CoursePulse reads existing Moodle enrolment, completion, last access and standard log data. It does not persist additional personal data or send data externally.';
$string['sessiongap'] = 'Inactivity threshold (minutes)';
$string['sessiongap_desc'] = 'A gap larger than this threshold starts a new estimated session. Single-event sessions have zero measurable duration.';
$string['warningdays'] = 'Days without course access: warning';
$string['criticaldays'] = 'Days without course access: high risk';
$string['gracedays'] = 'Grace period after enrolment or course start (days)';
$string['from'] = 'Events from';
$string['to'] = 'Events through';
$string['risk'] = 'Follow-up status';
$string['search'] = 'Search learner name';
$string['invaliddates'] = 'Choose a past or current date range of up to 90 days, with the end on or after the start.';
$string['notstudent'] = 'This learner is not in the active, authorised course and group scope.';
$string['risk_active'] = 'Recent course access';
$string['risk_warning'] = 'Needs follow-up';
$string['risk_critical'] = 'High inactivity risk';
$string['risk_never'] = 'No recorded course access';
$string['risk_grace'] = 'Grace period / course outside active dates';
$string['risk_completed'] = 'All tracked activities completed';
$string['methodology'] = 'Time is an estimate from consecutive course events, not verified study time. Inactivity is a follow-up indicator, not confirmed dropout. Progress includes visible activities with completion tracking; completed-but-failed activities count as completed, not passed. Progress and inactivity reflect the current course state; date filters apply only to event/time/IP measurements.';
$string['nocompletion'] = 'No visible activities with completion tracking are available. Progress is unavailable; enable course and activity completion.';
$string['nologs'] = 'The standard log reader is not enabled. Time and connection history are unavailable.';
$string['truncated'] = 'The event limit (100,000) was reached. Time measurements are suppressed to avoid showing incomplete estimates. Reduce the period or open a single learner.';
$string['summary_total'] = 'Active enrolments';
$string['summary_active'] = 'Recent access';
$string['summary_warning'] = 'Needs follow-up';
$string['summary_critical'] = 'High inactivity risk';
$string['summary_never'] = 'No recorded access';
$string['summary_completed'] = 'Tracked activities completed';
$string['meanprogress'] = 'Mean completion progress (entire authorised group): {$a}%';
$string['students'] = 'Learners';
$string['student'] = 'Learner';
$string['progress'] = 'Completion progress';
$string['lastaccess'] = 'Last course access';
$string['estimatedtime'] = 'Estimated time (hh:mm:ss)';
$string['sessions'] = 'Estimated sessions';
$string['averagesession'] = 'Mean session (hh:mm:ss)';
$string['events'] = 'Course events';
$string['section'] = 'Section';
$string['activity'] = 'Activity';
$string['completion'] = 'Completion status';
$string['complete'] = 'Completed';
$string['passed'] = 'Completed, passed';
$string['failed'] = 'Completed, failed';
$string['pending'] = 'Pending';
$string['connections'] = 'Latest 100 course events with connection IP';
$string['ip'] = 'IP address';
$string['origin'] = 'Origin';
$string['back'] = 'Back to dashboard';
$string['ipnotice'] = 'These are event IPs, not necessarily login events. Shared networks, proxies and VPNs can share or change an IP. IPs do not establish a person’s identity.';
$string['notavailable'] = 'Unavailable';
$string['pagemean'] = 'Mean estimated time for learners on this page (including those with no events): {$a}';
$string['pagescope'] = 'Cards and progress chart cover the entire authorised course/group. On-screen event/time statistics and CSV cover the displayed page. Excel exports all filtered learners (maximum 5,000). No events can also mean old logs were deleted; zero duration does not prove zero study time.';
$string['exportpage'] = 'Export this page to CSV';
$string['eventtrend'] = 'Daily course events (learners on this page)';
$string['exportexcel'] = 'Download Excel (.xlsx) — all filtered learners';
$string['excelsummary'] = 'Summary';
$string['excelscope'] = 'Summary scope';
$string['excelscope_desc'] = 'Summary figures cover the entire authorised course/group. The learners sheet includes everyone matching the filters, up to 5,000. Dates filter events/time; completion is current.';
$string['exportedstudents'] = 'Exported learners';
$string['measurement'] = 'Time measurement';
$string['excellimit'] = 'Excel export supports up to 5,000 learners. Select a group or use filters to reduce the selection.';
$string['statuschart'] = 'Course/group follow-up status';
$string['progresschart'] = 'Course/group completion distribution';
$string['short_active'] = 'Recent access';
$string['short_warning'] = 'Follow-up';
$string['short_critical'] = 'High risk';
$string['short_never'] = 'No access';
$string['short_grace'] = 'Grace / outside dates';
$string['short_completed'] = 'Completed';

$string['coursepulse:viewoverview'] = 'View category overview outside courses';
$string['coursepulse:viewstudents'] = 'View individual student data and details';
$string['overview'] = 'CoursePulse: category overview';
$string['overviewscope'] = 'Includes authorised courses in this category and its subcategories. Cards and chart summarise only the current page (up to 25 courses). Counts are course enrolments: a student in two courses counts twice. Courses requiring group selection are excluded from these totals. Time estimates and individual details are available inside each authorised course report.';
$string['choosegroup'] = 'Open report and select an authorised group';
$string['followup'] = 'Enrolments requiring follow-up by course';
$string['noauthorisedcourses'] = 'No authorised courses in this category.';

$string['coursepulse:exportoverview'] = 'Export category summaries to Excel and PDF';
$string['exportoverviewexcel'] = 'Download Excel - complete category';
$string['exportoverviewpdf'] = 'Download PDF - complete report';
$string['exportpdf'] = 'Download PDF - complete report';
$string['exportstudentpdf'] = 'Download student PDF';
$string['generatedat'] = 'Generated at';
$string['exportcourses'] = 'Courses';
$string['courseid'] = 'Course ID';
$string['coursename'] = 'Course name';
$string['exportgroup'] = 'Group';
$string['exportvalue'] = 'Value';
$string['pdfscope'] = 'Cards and status chart summarise the entire authorised course/group. Learner rows and time measurements include all authorised learners matching the filters (up to 5,000). Completion is current; dates apply to event/time measurements. IPs are not exported.';
$string['pdfstudentscope'] = 'Cards and status chart summarise the entire authorised course/group. Individual metrics and activity detail cover only the selected authorised learner. Completion is current; dates apply to event/time measurements. IPs are not exported.';

$string['categoryexportscope'] = 'Includes all authorised courses in this category and its subcategories, without pagination limits. Totals cover all included courses and count course enrolments, not unique students. Courses requiring group selection are listed without measurements and excluded from totals.';
$string['exportcoursecount'] = 'Courses included';
$string['exportlimit'] = 'The selection exceeds 5,000 learners. Filter by group, name or status to export a complete report for a smaller selection; no partial report has been generated.';

$string['tableoptions'] = 'Table filters and organisation';
$string['progressmin'] = 'Minimum progress (%)';
$string['progressmax'] = 'Maximum progress (%)';
$string['mintime'] = 'Minimum estimated time (minutes)';
$string['maxtime'] = 'Maximum estimated time (minutes)';
$string['filteraccess'] = 'Last course access';
$string['access_any'] = 'Any access';
$string['access_never'] = 'Never accessed the course';
$string['access_recent7'] = 'Accessed in the last 7 days';
$string['access_older7'] = 'Last accessed more than 7 days ago';
$string['access_older14'] = 'Last accessed more than 14 days ago';
$string['access_older30'] = 'Last accessed more than 30 days ago';
$string['filteractivity'] = 'Events within the selected dates';
$string['activity_any'] = 'With or without events';
$string['activity_events'] = 'With recorded events';
$string['activity_none'] = 'Without recorded events';
$string['orderby'] = 'Order by';
$string['sortstudent'] = 'Learner: surname and first name';
$string['sortdirection'] = 'Sort direction';
$string['ascending'] = 'Ascending';
$string['descending'] = 'Descending';
$string['rowsperpage'] = 'Rows per page';
$string['visiblecolumns'] = 'Visible columns';
$string['columnhelp'] = 'The learner name is always shown. Use Ctrl or Cmd to select multiple columns.';
$string['sortcolumn'] = 'Sort by {$a}';
$string['resetfilters'] = 'Clear filters';
$string['tablehelp'] = 'Click a column heading to sort the entire result and click again to reverse it. Status is sorted by follow-up priority. Excel and PDF include all filtered results and selected columns; CSV includes the current page.';
$string['matchingstudents'] = 'Learners matching the filters: {$a}';
$string['tableview'] = 'Table filters and ordering';
$string['individualselection'] = 'Selected learner detail; additional table filters do not restrict this detail.';
$string['invalidnumberrange'] = 'Enter a number between 0 and {$a}, or leave the field blank.';
$string['invalidrangeorder'] = 'The maximum must be greater than or equal to the minimum.';
$string['invalidfilters'] = 'Invalid numeric filters. Check the progress and estimated-time ranges.';
$string['measurementselectionunavailable'] = 'Time/event sorting and filtering require complete measurements. Narrow the dates or select a group, and check that the standard log store is enabled. No partial ranking has been applied.';
