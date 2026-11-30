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
require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/formslib.php');
require_once($CFG->libdir . '/csvlib.class.php');
require_once($CFG->dirroot . '/group/lib.php');

$id = optional_param('id', 0, PARAM_INT);
if (!$id) {
    redirect(new moodle_url('/report/coursepulse/overview.php'));
}
$course = get_course($id);
// Report-only category roles need no course enrolment or course content access.
require_login();
if (isguestuser()) {
    throw new moodle_exception('noguest');
}
$context = context_course::instance($id);
require_capability('report/coursepulse:view', $context);
if (!$course->visible) {
    require_capability('moodle/course:viewhiddencourses', $context);
}
$group = groups_get_course_group($course, true);
$page = max(0, optional_param('page', 0, PARAM_INT));
$userid = max(0, optional_param('userid', 0, PARAM_INT));
$viewstudents = has_capability('report/coursepulse:viewstudents', $context);
if ($userid) {
    require_capability('report/coursepulse:viewstudents', $context);
}
$risk = optional_param('risk', '', PARAM_ALPHA);
$search = trim(optional_param('search', '', PARAM_TEXT));
$export = optional_param('export', false, PARAM_BOOL);
$exportformat = optional_param('format', 'csv', PARAM_ALPHA);
if (!in_array($exportformat, ['csv', 'xlsx', 'pdf'], true)) {
    throw new moodle_exception('invalidparameter');
}
if ($export) {
    require_capability('report/coursepulse:export', $context);
    if ($exportformat !== 'pdf') {
        require_capability('report/coursepulse:viewstudents', $context);
    }
    require_sesskey();
    \core_php_time_limit::raise(300);
}
$today = usergetmidnight(time());
$from = isset($_GET['from']) && is_array($_GET['from']) ? $today - 29 * DAYSECS :
    optional_param('from', $today - 29 * DAYSECS, PARAM_INT);
$to = isset($_GET['to']) && is_array($_GET['to']) ? $today : optional_param('to', $today, PARAM_INT);
$risks = ['' => get_string('all')];
foreach (['active', 'warning', 'critical', 'never', 'grace', 'completed'] as $key) {
    $risks[$key] = get_string('risk_' . $key, 'report_coursepulse');
}
if (!$viewstudents || !array_key_exists($risk, $risks)) {
    $risk = '';
}
if (!$viewstudents) {
    $search = '';
}
$rawselection = [];
if ($viewstudents) {
    foreach (['sort' => 'student', 'dir' => 'asc', 'access' => 'any', 'activity' => 'any'] as $key => $default) {
        $rawselection[$key] = optional_param($key, $default, PARAM_ALPHANUMEXT);
    }
    foreach (['progressmin', 'progressmax', 'mintime', 'maxtime'] as $key) {
        $rawselection[$key] = optional_param($key, '', PARAM_TEXT);
    }
    $rawselection['perpage'] = optional_param('perpage', 25, PARAM_INT);
    $rawselection['columns'] = optional_param_array('columns', optional_param('columnset', false, PARAM_BOOL) ? [] :
        \report_coursepulse\local\selection::COLUMNS, PARAM_ALPHA);
}
$params = ['id' => $id, 'group' => $group, 'from' => $from, 'to' => $to, 'risk' => $risk, 'search' => $search];
$url = new moodle_url('/report/coursepulse/index.php', $params);
$PAGE->set_url($url);
$PAGE->set_course($course);
$PAGE->set_context($context);
$PAGE->set_pagelayout('report');
$PAGE->set_title(get_string('pluginname', 'report_coursepulse'));
$PAGE->set_heading(format_string($course->fullname));
$report = new \report_coursepulse\local\report($course, (int)$group);
$form = new \report_coursepulse\form\filters(new moodle_url('/report/coursepulse/index.php'),
    ['courseid' => $id, 'group' => $group, 'risks' => $risks, 'summaryonly' => !$viewstudents], 'get');
if ($data = $form->get_data()) {
    $from = (int)$data->from;
    $to = (int)$data->to;
    $risk = $viewstudents ? $data->risk : '';
    $search = $viewstudents ? trim($data->search) : '';
    $rawselection = $viewstudents ? get_object_vars($data) : [];
    if ($viewstudents) {
        $rawselection['columns'] = $data->columns ?? [];
    }
    $page = 0;
} else if ($form->is_submitted()) {
    // Invalid submissions display field errors, without applying invalid numeric filters.
    $rawselection = [];
}
$selection = new \report_coursepulse\local\selection($rawselection);
$params = ['id' => $id, 'group' => $group, 'from' => $from, 'to' => $to, 'risk' => $risk, 'search' => $search] +
    ($viewstudents ? $selection->params : []);
$url = new moodle_url('/report/coursepulse/index.php', $params);
$PAGE->set_url($url);
if ($from < 0 || $to < $from || $to - $from > 90 * DAYSECS || $to > $today) {
    throw new moodle_exception('invaliddates', 'report_coursepulse');
}
$formparams = $params;
$formparams['columns'] = array_values(array_diff($selection->params['columns'], ['student']));
$form->set_data((object)$formparams);
$until = min(time() + 1, $to + DAYSECS);
$size = $selection->params['perpage'];
$allforexport = $export && $viewstudents && in_array($exportformat, ['xlsx', 'pdf'], true);
$selectionerror = false;
if ($viewstudents) {
    try {
        $listing = $report->listing($risk, $search, $page, $selection, $from, $until, $allforexport, $userid);
        $roster = $listing['roster'];
        $engagement = $listing['engagement'];
    } catch (moodle_exception $e) {
        if ($export || $e->errorcode !== 'measurementselectionunavailable') {
            throw $e;
        }
        $selectionerror = true;
        $roster = $report->roster('', '', 0, 0);
        $engagement = $report->engagement([], $from, $until);
    }
} else {
    $roster = $report->roster('', '', 0, 0);
    $engagement = $report->engagement([], $from, $until);
}
if ($userid && !isset($roster['rows'][$userid])) {
    throw new moodle_exception('notstudent', 'report_coursepulse');
}
$columns = $selection->params['columns'];
$tableview = $userid ? get_string('individualselection', 'report_coursepulse') : $selection->describe();
$formatduration = static function($seconds) {
    return sprintf('%02d:%02d:%02d', intdiv((int)$seconds, 3600), intdiv((int)$seconds % 3600, 60), (int)$seconds % 60);
};
if ($export && $exportformat === 'pdf') {
    $activities = [];
    if ($userid) {
        $completion = new completion_info($course);
        foreach ($report->modules as $cm) {
            $state = $completion->get_data($cm, false, $userid)->completionstate;
            $key = match ((int)$state) {
                COMPLETION_COMPLETE => 'complete', COMPLETION_COMPLETE_PASS => 'passed',
                COMPLETION_COMPLETE_FAIL => 'failed', default => 'pending',
            };
            $activities[] = [get_section_name($course, $cm->sectionnum),
                format_string($cm->name, true, ['context' => context_module::instance($cm->id)]),
                get_string($key, 'report_coursepulse')];
        }
    }
    $filters = ['from' => $from, 'to' => $to, 'risk' => $risks[$risk], 'search' => $search,
        'page' => $page, 'userid' => $userid, 'columns' => $columns, 'tableview' => $tableview,
        'group' => $group ? groups_get_group_name($group) : get_string('all')];
    \report_coursepulse\local\pdf_export::course($course, $roster, $engagement, $filters, $activities, $viewstudents)->Output(
        'coursepulse_' . $id . ($userid ? '_student_' . $userid : '_complete') . '.pdf', 'D');
    exit;
}
if ($export && $exportformat === 'xlsx') {
    $book = \report_coursepulse\local\excel::build($course, $roster, $engagement,
        ['from' => $from, 'to' => $to, 'risk' => $risks[$risk], 'search' => $search,
            'columns' => $columns, 'tableview' => $tableview]);
    $book->close();
    exit;
}
if ($export) {
    $csv = new csv_export_writer();
    $csv->set_filename('coursepulse_' . $id . '_page_' . ($page + 1));
    $csv->add_data(array_map(static fn($key) => get_string($key, 'report_coursepulse'), $columns));
    foreach ($roster['rows'] as $row) {
        $csv->add_data(array_map(static fn($key) => \report_coursepulse\local\metrics::csvcell(
            \report_coursepulse\local\selection::display($key, $row, $engagement)), $columns));
    }
    $csv->download_file();
    exit;
}
echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('pluginname', 'report_coursepulse'));
if (has_capability('report/coursepulse:viewoverview', context_coursecat::instance($course->category))) {
    echo html_writer::link(new moodle_url('/report/coursepulse/overview.php', ['categoryid' => $course->category]),
        get_string('overview', 'report_coursepulse'), ['class' => 'btn btn-secondary mb-3']);
}
if (!$selectionerror && has_capability('report/coursepulse:export', $context)) {
    $pdfurl = new moodle_url('/report/coursepulse/index.php', $params +
        ['page' => $page, 'userid' => $userid, 'export' => 1, 'format' => 'pdf', 'sesskey' => sesskey()]);
    echo html_writer::div(html_writer::link($pdfurl,
        get_string($userid ? 'exportstudentpdf' : 'exportpdf', 'report_coursepulse'),
        ['class' => 'btn btn-secondary']), 'coursepulse-downloads mb-3');
}
echo $OUTPUT->notification(get_string('methodology', 'report_coursepulse'), 'info');
groups_print_course_menu($course, new moodle_url('/report/coursepulse/index.php', array_diff_key($params, ['group' => true])));
$form->display();
if ($selectionerror) {
    echo $OUTPUT->notification(get_string('measurementselectionunavailable', 'report_coursepulse'), 'warning');
}
echo html_writer::link(new moodle_url('/report/coursepulse/index.php', ['id' => $id, 'group' => $group]),
    get_string('resetfilters', 'report_coursepulse'), ['class' => 'btn btn-outline-secondary mb-3']);
if ($viewstudents) {
    echo html_writer::tag('p', get_string('tablehelp', 'report_coursepulse'), ['class' => 'text-muted']);
}
if (!$report->modules) {
    echo $OUTPUT->notification(get_string('nocompletion', 'report_coursepulse'), 'warning');
}
if (!empty($engagement['unavailable'])) {
    echo $OUTPUT->notification(get_string('nologs', 'report_coursepulse'), 'warning');
}
if ($engagement['truncated']) {
    echo $OUTPUT->notification(get_string('truncated', 'report_coursepulse'), 'warning');
}
$s = $roster['summary'];
echo html_writer::start_div('coursepulse-cards');
foreach (['total', 'active', 'warning', 'critical', 'never', 'completed'] as $key) {
    echo html_writer::div(html_writer::tag('strong', (string)$s[$key]) .
        html_writer::tag('span', get_string('summary_' . $key, 'report_coursepulse')), 'coursepulse-card');
}
echo html_writer::end_div();
if ($report->modules && $s['total']) {
    echo html_writer::tag('p', get_string('meanprogress', 'report_coursepulse', round($s['progresssum'] / $s['total'], 1)));
}
if (!$userid && $s['total']) {
    echo html_writer::start_div('coursepulse-charts');
    echo html_writer::start_div('coursepulse-chart');
    echo $OUTPUT->heading(get_string('statuschart', 'report_coursepulse'), 3);
    $keys = ['active', 'warning', 'critical', 'never', 'grace', 'completed'];
    $chart = new \core\chart_pie();
    $chart->set_doughnut(true);
    $series = new \core\chart_series(get_string('students', 'report_coursepulse'),
        array_map(static fn($key) => $s[$key], $keys));
    $series->set_colors(['#2563eb', '#eab308', '#dc2626', '#64748b', '#a78bfa', '#16a34a']);
    $chart->add_series($series);
    $chart->set_labels(array_map(static fn($key) => get_string('short_' . $key, 'report_coursepulse'), $keys));
    $chart->set_legend_options(['position' => 'bottom']);
    echo $OUTPUT->render($chart);
    echo html_writer::end_div();
    if ($report->modules) {
        echo html_writer::start_div('coursepulse-chart');
        echo $OUTPUT->heading(get_string('progresschart', 'report_coursepulse'), 3);
        $progresschart = new \core\chart_bar();
        $progresschart->set_horizontal(true);
        $series = new \core\chart_series(get_string('students', 'report_coursepulse'), $s['bands']);
        $series->set_colors(['#94a3b8', '#60a5fa', '#3b82f6', '#2563eb', '#16a34a']);
        $progresschart->add_series($series);
        $progresschart->set_labels(['0–24.9%', '25–49.9%', '50–74.9%', '75–99.9%', '100%']);
        $progresschart->set_legend_options(['display' => false]);
        $axis = $progresschart->get_xaxis(0, true);
        $axis->set_min(0);
        $axis->set_stepsize(max(1, (int)ceil(max($s['bands']) / 5)));
        echo $OUTPUT->render($progresschart);
        echo html_writer::end_div();
    }
    echo html_writer::end_div();
}
if ($viewstudents && $roster['rows'] && empty($engagement['unavailable']) && !$engagement['truncated']) {
    echo $OUTPUT->heading(get_string('eventtrend', 'report_coursepulse'), 3);
    $labels = [];
    $counts = [];
    for ($day = $from; $day <= $to; $day += DAYSECS) {
        $key = userdate($day, '%Y-%m-%d');
        $labels[] = userdate($day, '%d/%m');
        $counts[] = $engagement['daily'][$key] ?? 0;
    }
    $trend = new \core\chart_bar();
    $series = new \core\chart_series(get_string('events', 'report_coursepulse'), $counts);
    $series->set_color('#2563eb');
    $trend->add_series($series);
    $trend->set_legend_options(['display' => false]);
    $axis = $trend->get_yaxis(0, true);
    $axis->set_min(0);
    $axis->set_stepsize(max(1, (int)ceil(max($counts) / 5)));
    $trend->set_labels($labels);
    echo html_writer::div($OUTPUT->render($trend), 'coursepulse-trend');
}
if ($userid) {
    $learner = $roster['rows'][$userid];
    echo $OUTPUT->heading(fullname($learner), 3);
    echo html_writer::link($url, get_string('back', 'report_coursepulse'));
    $completion = new completion_info($course);
    $activitytable = new html_table();
    $activitytable->head = [get_string('section', 'report_coursepulse'), get_string('activity', 'report_coursepulse'),
        get_string('completion', 'report_coursepulse')];
    foreach ($report->modules as $cm) {
        $state = $completion->get_data($cm, false, $userid)->completionstate;
        $key = match ((int)$state) {
            COMPLETION_COMPLETE => 'complete', COMPLETION_COMPLETE_PASS => 'passed',
            COMPLETION_COMPLETE_FAIL => 'failed', default => 'pending',
        };
        $activitytable->data[] = [s(get_section_name($course, $cm->sectionnum)),
            format_string($cm->name, true, ['context' => context_module::instance($cm->id)]),
            get_string($key, 'report_coursepulse')];
    }
    echo html_writer::table($activitytable);
    if (has_capability('report/coursepulse:viewips', $context) && empty($engagement['unavailable'])) {
        echo $OUTPUT->heading(get_string('connections', 'report_coursepulse'), 3);
        echo html_writer::tag('p', get_string('ipnotice', 'report_coursepulse'));
        $iptable = new html_table();
        $iptable->head = [get_string('date'), get_string('ip', 'report_coursepulse'), get_string('origin', 'report_coursepulse')];
        foreach ($report->connections($userid, $from, $until) as $event) {
            $iptable->data[] = [userdate($event->timecreated), s($event->ip ?? ''), s($event->origin)];
        }
        echo html_writer::table($iptable);
    }
}
if ($viewstudents && !$selectionerror) {
    $table = new html_table();
    $table->head = array_map(fn($key) => $selection->header($key, $url), $columns);
    foreach ($roster['rows'] as $row) {
        $detail = new moodle_url('/report/coursepulse/index.php', $params + ['userid' => $row->id]);
        $cells = [];
        foreach ($columns as $key) {
            $text = \report_coursepulse\local\selection::display($key, $row, $engagement);
            $cells[] = match ($key) {
                'student' => html_writer::link($detail, s($text)),
                'progress' => $row->progress === null ? s($text) :
                    html_writer::tag('progress', '', ['max' => 100, 'value' => $row->progress,
                        'aria-label' => get_string('progress', 'report_coursepulse')]) . ' ' . s($text),
                'risk' => html_writer::span(s($text), 'coursepulse-risk coursepulse-' . $row->risk),
                default => s($text),
            };
        }
        $table->data[] = $cells;
    }
    echo html_writer::tag('p', get_string('matchingstudents', 'report_coursepulse', $roster['matched']));
    echo html_writer::div(html_writer::table($table), 'table-responsive');
    $measured = array_values($engagement['users']);
    if ($measured && !$engagement['truncated']) {
        $mean = array_sum(array_column($measured, 'seconds')) / count($measured);
        echo html_writer::tag('p', get_string('pagemean', 'report_coursepulse', $formatduration($mean)));
    }
    if (!$userid) {
        echo $OUTPUT->paging_bar($roster['matched'], $page, $size, $url);
    }
    echo html_writer::tag('p', get_string('pagescope', 'report_coursepulse'));
    if (has_capability('report/coursepulse:export', $context)) {
        echo html_writer::start_div('coursepulse-downloads');
        $excelurl = new moodle_url('/report/coursepulse/index.php', $params +
            ['userid' => $userid, 'export' => 1, 'format' => 'xlsx', 'sesskey' => sesskey()]);
        echo html_writer::link($excelurl, get_string('exportexcel', 'report_coursepulse'), ['class' => 'btn btn-primary']);
        echo html_writer::link($pdfurl, get_string($userid ? 'exportstudentpdf' : 'exportpdf', 'report_coursepulse'),
            ['class' => 'btn btn-secondary']);
        $exporturl = new moodle_url('/report/coursepulse/index.php', $params +
            ['page' => $page, 'userid' => $userid, 'export' => 1, 'sesskey' => sesskey()]);
        echo html_writer::link($exporturl, get_string('exportpage', 'report_coursepulse'), ['class' => 'btn btn-secondary']);
        echo html_writer::end_div();
    }
}
echo $OUTPUT->footer();
