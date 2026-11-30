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
namespace report_coursepulse;
defined('MOODLE_INTERNAL') || die();
use report_coursepulse\local\selection;
use report_coursepulse\local\report;
/** Cohort-wide sorting/filtering and column-consistent exports. */
final class selection_test extends \advanced_testcase {
    /** Numeric durations, stable ties and missing completion must sort correctly. */
    public function test_numeric_sort_and_unknown_progress(): void {
        $rows = [];
        foreach ([[1, 'One', 10], [2, 'Two', null], [3, 'Three', 90]] as [$id, $name, $progress]) {
            $rows[$id] = (object)['id' => $id, 'firstname' => $name, 'lastname' => 'Sample',
                'progress' => $progress, 'risk' => 'active', 'lastaccess' => 0];
        }
        $m = [1 => ['seconds' => 90000, 'sessions' => 2, 'events' => 3],
            2 => ['seconds' => 3600, 'sessions' => 1, 'events' => 2],
            3 => ['seconds' => 600, 'sessions' => 1, 'events' => 2]];
        (new selection(['sort' => 'estimatedtime', 'dir' => 'desc']))->sort($rows, $m);
        $this->assertSame([1, 2, 3], array_keys($rows));
        (new selection(['sort' => 'progress', 'dir' => 'asc']))->sort($rows);
        $this->assertSame([1, 3, 2], array_keys($rows));
        (new selection(['sort' => 'progress', 'dir' => 'desc']))->sort($rows);
        $this->assertSame([3, 1, 2], array_keys($rows));
        $filter = new selection(['progressmin' => '0']);
        $this->assertFalse($filter->matches($rows[2], time()));
        $this->assertTrue($filter->matches($rows[1], time()));
        $this->assertNotEmpty(selection::errors(['progressmin' => '90', 'progressmax' => '10']));
        $this->assertNotEmpty(selection::errors(['mintime' => '-1']));
        $small = new selection(['mintime' => '0,000001']);
        $this->assertSame('0.000001', (new selection($small->params))->params['mintime']);
    }
    /** Sorting is applied before pagination and metrics refer to the complete filtered cohort. */
    public function test_cohort_sorting_and_metric_filters(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();
        set_config('enabled_stores', 'logstore_standard', 'tool_log');
        get_log_manager(true);
        $g = $this->getDataGenerator();
        $course = $g->create_course();
        $ids = [];
        $since = time() - 10000;
        $context = \context_course::instance($course->id);
        for ($i = 0; $i < 27; $i++) {
            $user = $g->create_user(['firstname' => 'Learner' . sprintf('%02d', $i), 'lastname' => 'Sample']);
            $g->enrol_user($user->id, $course->id, 'student');
            $ids[] = (int)$user->id;
            if ($i === 26) {
                foreach ([$since + 60, $since + 660] as $time) {
                    $DB->insert_record('logstore_standard_log', (object)[
                        'eventname' => '\\core\\event\\course_viewed', 'component' => 'core', 'action' => 'viewed',
                        'target' => 'course', 'crud' => 'r', 'edulevel' => 2, 'contextid' => $context->id,
                        'contextlevel' => CONTEXT_COURSE, 'contextinstanceid' => $course->id, 'userid' => $user->id,
                        'courseid' => $course->id, 'anonymous' => 0, 'timecreated' => $time, 'origin' => 'web',
                        'ip' => '192.0.2.10', 'realuserid' => null,
                    ]);
                }
            }
        }
        $r = new report($course, 0);
        $s = new selection(['sort' => 'estimatedtime', 'dir' => 'desc']);
        $data = $r->listing('', '', 0, $s, $since, time());
        $this->assertSame($ids[26], array_key_first($data['roster']['rows']));
        $this->assertCount(25, $data['roster']['rows']);
        $this->assertSame(27, $data['roster']['matched']);
        $this->assertSame(2, array_sum($data['engagement']['daily']));
        $page2 = $r->listing('', '', 1, $s, $since, time());
        $this->assertCount(2, $page2['roster']['rows']);
        $this->assertSame(0, array_sum($page2['engagement']['daily']));
        $all = $r->listing('', '', 2, $s, $since, time(), true);
        $this->assertCount(27, $all['roster']['rows']);
        $filter = new selection(['mintime' => '5', 'activity' => 'events']);
        $filtered = $r->listing('', '', 0, $filter, $since, time());
        $this->assertSame([$ids[26]], array_keys($filtered['roster']['rows']));
        $this->assertSame(27, $filtered['roster']['summary']['total']);
        $none = $r->listing('', '', 0, new selection(['activity' => 'none']), $since, time());
        $this->assertSame(26, $none['roster']['matched']);
        get_log_manager()->dispose();
    }
    /** Incomplete measurements must not silently produce a partial global ranking. */
    public function test_unavailable_metric_ranking_is_rejected(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $g = $this->getDataGenerator();
        $course = $g->create_course();
        $user = $g->create_user();
        $g->enrol_user($user->id, $course->id, 'student');
        $r = new class($course, 0) extends report {
            public function engagement(array $ids, int $since, int $until, bool $dailybyuser = false): array {
                return ['users' => [], 'truncated' => true, 'daily' => []];
            }
        };
        $this->expectException(\moodle_exception::class);
        $r->listing('', '', 0, new selection(['sort' => 'events']), 0, time());
    }
    /** A separate-group boundary cannot be bypassed by sorting or additional table filters. */
    public function test_separate_group_listing_scope(): void {
        global $DB, $CFG;
        $this->resetAfterTest();
        require_once($CFG->dirroot . '/group/lib.php');
        $g = $this->getDataGenerator();
        $course = $g->create_course(['groupmode' => SEPARATEGROUPS, 'groupmodeforce' => 1]);
        $teacher = $g->create_user();
        $a = $g->create_user();
        $b = $g->create_user();
        $g->enrol_user($teacher->id, $course->id, 'editingteacher');
        $g->enrol_user($a->id, $course->id, 'student');
        $g->enrol_user($b->id, $course->id, 'student');
        $group = $g->create_group(['courseid' => $course->id]);
        groups_add_member($group->id, $teacher->id);
        groups_add_member($group->id, $a->id);
        $role = $DB->get_field('role', 'id', ['shortname' => 'editingteacher']);
        assign_capability('moodle/site:accessallgroups', CAP_PROHIBIT, $role, \context_course::instance($course->id)->id);
        $this->setUser($teacher);
        $data = (new report($course, $group->id))->listing('', '', 0, new selection(['sort' => 'lastaccess']), 0, time());
        $this->assertSame([(int)$a->id], array_keys($data['roster']['rows']));
    }
    /** Sort links retain filters and reset pagination; native headers expose the current order. */
    public function test_sort_headers_and_filter_form(): void {
        global $CFG, $PAGE;
        $this->resetAfterTest();
        $this->setAdminUser();
        $PAGE->set_context(\context_system::instance());
        require_once($CFG->libdir . '/formslib.php');
        $s = new selection(['sort' => 'events', 'dir' => 'desc']);
        $table = new \html_table();
        $table->head = [$s->header('events', new \moodle_url('/report/coursepulse/index.php', ['id' => 2, 'search' => 'Ana', 'columns' => ['student', 'events'], 'columnset' => 1]))];
        $html = \html_writer::table($table);
        $this->assertStringContainsString('aria-sort="descending"', $html);
        $this->assertStringContainsString('search=Ana', $html);
        $this->assertStringContainsString('dir=asc', $html);
        $this->assertStringContainsString('columns%5B1%5D=events', $html);
        $form = new \report_coursepulse\form\filters(new \moodle_url('/report/coursepulse/index.php'),
            ['courseid' => 2, 'group' => 0, 'risks' => ['' => 'All'], 'summaryonly' => false], 'get');
        $form->set_data((object)['columns' => ['progress', 'events'], 'perpage' => 50]);
        $html = $form->render();
        $this->assertStringContainsString('name="columns[]"', $html);
        $this->assertStringContainsString('name="progressmin"', $html);
        $this->assertStringContainsString('name="submitbutton"', $html);
    }
    /** Actual Moodle form submission keeps the requested filters, columns and paging size. */
    public function test_filter_form_submission_roundtrip(): void {
        global $CFG, $PAGE;
        $this->resetAfterTest();
        $this->setAdminUser();
        $PAGE->set_context(\context_system::instance());
        require_once($CFG->libdir . '/formslib.php');
        $today = getdate();
        $date = ['day' => $today['mday'], 'month' => $today['mon'], 'year' => $today['year']];
        \report_coursepulse\form\filters::mock_submit(['id' => 2, 'group' => 0, 'from' => $date, 'to' => $date,
            'risk' => '', 'search' => 'Ana', 'progressmin' => '10.5', 'progressmax' => '', 'mintime' => '2',
            'maxtime' => '', 'sort' => 'events', 'dir' => 'desc', 'activity' => 'events', 'access' => 'any',
            'perpage' => 50, 'columns' => ['progress', 'events'], 'columnset' => 1], [], 'get');
        $form = new \report_coursepulse\form\filters(new \moodle_url('/report/coursepulse/index.php'),
            ['courseid' => 2, 'group' => 0, 'risks' => ['' => 'All'], 'summaryonly' => false], 'get');
        $data = $form->get_data();
        $this->assertNotFalse($data);
        $selection = new selection(get_object_vars($data));
        $this->assertSame(['student', 'progress', 'events'], $selection->params['columns']);
        $this->assertSame('10.5', $selection->params['progressmin']);
        $this->assertSame('events', $selection->params['sort']);
        $this->assertSame(50, $selection->params['perpage']);
    }
    /** Selected columns retain typed values and ordering in Excel and valid PDF output. */
    public function test_selected_export_columns(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $rows = [7 => (object)['id' => 7, 'firstname' => '=SUM(1,1)', 'lastname' => 'Example',
            'progress' => 99.5, 'lastaccess' => 0, 'risk' => 'active']];
        $roster = ['summary' => array_fill_keys(['total', 'active', 'warning', 'critical', 'never', 'completed'], 1), 'rows' => $rows];
        $m = ['users' => [7 => ['seconds' => 90000, 'sessions' => 2, 'events' => 4]], 'truncated' => false];
        $course = (object)['id' => 2, 'fullname' => 'Synthetic course'];
        $filters = ['from' => 0, 'to' => time(), 'risk' => 'All', 'search' => '',
            'columns' => ['student', 'estimatedtime', 'events'], 'tableview' => 'Events descending'];
        $book = \report_coursepulse\local\excel::build($course, $roster, $m, $filters);
        $property = new \ReflectionProperty(\MoodleExcelWorkbook::class, 'objspreadsheet');
        $sheet = $property->getValue($book)->getSheet(1);
        $this->assertSame('C', $sheet->getHighestColumn());
        $this->assertSame('s', $sheet->getCell('A2')->getDataType());
        $this->assertEqualsWithDelta(90000 / DAYSECS, $sheet->getCell('B2')->getValue(), .00001);
        $this->assertSame('[h]:mm:ss', $sheet->getStyle('B2')->getNumberFormat()->getFormatCode());
        $this->assertEquals(4, $sheet->getCell('C2')->getValue());
        $pdf = \report_coursepulse\local\pdf_export::course($course, $roster, $m, $filters);
        $this->assertStringStartsWith('%PDF-', $pdf->Output('', 'S'));
    }
}
