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
namespace report_coursepulse\local;
defined('MOODLE_INTERNAL') || die();
/** Native XLSX export; explicit string writes prevent spreadsheet formula injection. */
class excel {
    /** Build a workbook; caller must enforce view/export capability, group scope and sesskey. */
    public static function build(\stdClass $course, array $roster, array $engagement, array $filters): \MoodleExcelWorkbook {
        global $CFG;
        require_once($CFG->libdir . '/excellib.class.php');
        $book = new \MoodleExcelWorkbook('coursepulse_' . $course->id);
        $heading = $book->add_format(['bold' => 1, 'fg_color' => '#17365D', 'color' => '#FFFFFF', 'text_wrap' => 1]);
        // Moodle's wrapper accepts a fixed legacy format list. Extend it for native XLSX formats.
        $percent = new class extends \MoodleExcelFormat {
            /** Accept an XLSX number-format pattern for this workbook. */
            public function set_num_format($numformat) {
                $this->format['numberFormat']['formatCode'] = $numformat;
            }
        };
        $percent->set_num_format('0.0%');
        $duration = clone $percent;
        $duration->set_num_format('[h]:mm:ss');
        $wrap = $book->add_format(['text_wrap' => 1, 'v_align' => 'top']);
        $summary = $book->add_worksheet(get_string('excelsummary', 'report_coursepulse'));
        $summary->set_column(0, 0, 36);
        $summary->set_column(1, 1, 90);
        $summary->write_string(0, 0, get_string('pluginname', 'report_coursepulse'), $heading);
        $summary->write_string(0, 1, format_string($course->fullname), $heading);
        $i = 1;
        foreach (['from', 'to', 'risk', 'search'] as $key) {
            $summary->write_string($i, 0, get_string($key, 'report_coursepulse'));
            $value = $filters[$key] ?? '';
            if ($key === 'from' || $key === 'to') {
                $value = userdate((int)$value, '%Y-%m-%d');
            }
            $summary->write_string($i++, 1, (string)$value);
        }
        if (!empty($filters['tableview'])) {
            $summary->write_string($i, 0, get_string('tableview', 'report_coursepulse'));
            $summary->write_string($i, 1, $filters['tableview'], $wrap);
            $summary->set_row($i++, max(60, 15 * (int)ceil(\core_text::strlen($filters['tableview']) / 70)));
        }
        $summary->write_string($i, 0, get_string('excelscope', 'report_coursepulse'));
        $summary->write_string($i, 1, get_string('excelscope_desc', 'report_coursepulse'), $wrap);
        $summary->set_row($i++, 72);
        foreach (['total', 'active', 'warning', 'critical', 'never', 'completed'] as $key) {
            $summary->write_string($i, 0, get_string('summary_' . $key, 'report_coursepulse'));
            $summary->write_number($i++, 1, $roster['summary'][$key]);
        }
        $summary->write_string($i, 0, get_string('exportedstudents', 'report_coursepulse'));
        $summary->write_number($i++, 1, count($roster['rows']));
        $summary->write_string($i, 0, get_string('measurement', 'report_coursepulse'));
        $status = !empty($engagement['unavailable']) ? 'nologs' :
            (!empty($engagement['truncated']) ? 'truncated' : 'methodology');
        $summary->write_string($i, 1, get_string($status, 'report_coursepulse'), $wrap);
        $summary->set_row($i, 90);
        $sheet = $book->add_worksheet(get_string('students', 'report_coursepulse'));
        $keys = selection::columns($filters['columns'] ?? null);
        $widths = ['student' => 40, 'progress' => 18, 'lastaccess' => 34, 'risk' => 34];
        foreach ($keys as $col => $key) {
            $sheet->write_string(0, $col, get_string($key, 'report_coursepulse'), $heading);
            $sheet->set_column($col, $col, $widths[$key] ?? 22);
        }
        $sheet->set_row(0, 36);
        $line = 1;
        foreach ($roster['rows'] as $row) {
            $m = $engagement['users'][$row->id] ?? null;
            $valid = $m && empty($engagement['unavailable']) && empty($engagement['truncated']);
            foreach ($keys as $col => $key) {
                $value = selection::value($key, $row, $valid ? $m : null);
                if ($value === null && $key !== 'lastaccess') {
                    continue;
                }
                if ($key === 'progress') {
                    $sheet->write_number($line, $col, $value / 100, $percent);
                } else if (in_array($key, ['estimatedtime', 'averagesession'], true)) {
                    $sheet->write_number($line, $col, $value / DAYSECS, $duration);
                } else if (in_array($key, ['sessions', 'events'], true)) {
                    $sheet->write_number($line, $col, $value);
                } else {
                    $sheet->write_string($line, $col, selection::display($key, $row, $engagement));
                }
            }
            $line++;
        }
        return $book;
    }
    /** XLSX category snapshot; complete exports include all authorised courses. */
    public static function build_overview(\stdClass $category, array $data, int $page): \MoodleExcelWorkbook {
        global $CFG;
        require_once($CFG->libdir . '/excellib.class.php');
        $all = !empty($data['allcourses']);
        $book = new \MoodleExcelWorkbook('coursepulse_category_' . $category->id . ($all ? '' : '_page_' . ($page + 1)));
        $heading = $book->add_format(['bold' => 1, 'fg_color' => '#17365D', 'color' => '#FFFFFF', 'text_wrap' => 1]);
        $wrap = $book->add_format(['text_wrap' => 1]);
        $percent = new class extends \MoodleExcelFormat {
            /** Use native XLSX numeric percentage formatting. */
            public function set_num_format($numformat) {
                $this->format['numberFormat']['formatCode'] = $numformat;
            }
        };
        $percent->set_num_format('0.0%');
        $summary = $book->add_worksheet(get_string('excelsummary', 'report_coursepulse'));
        $summary->set_column(0, 0, 38);
        $summary->set_column(1, 1, 100);
        $summary->write_string(0, 0, get_string('overview', 'report_coursepulse'), $heading);
        $summary->write_string(0, 1, pdf_export::text(format_string($category->name)), $heading);
        $summary->write_string(1, 0, $all ? get_string('exportcoursecount', 'report_coursepulse') : get_string('page'));
        $summary->write_number(1, 1, $all ? count($data['rows']) : $page + 1);
        $summary->write_string(2, 0, get_string('generatedat', 'report_coursepulse'));
        $summary->write_string(2, 1, userdate(time()));
        $summary->write_string(3, 0, get_string('excelscope', 'report_coursepulse'));
        $summary->write_string(3, 1, get_string($all ? 'categoryexportscope' : 'overviewscope', 'report_coursepulse'), $wrap);
        $summary->set_row(3, 100);
        $line = 4;
        foreach ($data['totals'] as $key => $value) {
            $summary->write_string($line, 0, get_string('summary_' . $key, 'report_coursepulse'));
            $summary->write_number($line++, 1, $value);
        }
        $sheet = $book->add_worksheet(get_string('exportcourses', 'report_coursepulse'));
        $keys = ['courseid', 'coursename', 'summary_total', 'progress', 'summary_warning',
            'summary_critical', 'summary_never', 'summary_completed', 'measurement'];
        foreach ($keys as $col => $key) {
            $sheet->write_string(0, $col, get_string($key, 'report_coursepulse'), $heading);
        }
        $sheet->set_row(0, 42);
        $sheet->set_column(0, 0, 12);
        $sheet->set_column(1, 1, 65);
        $sheet->set_column(2, 7, 22);
        $sheet->set_column(8, 8, 60);
        $line = 1;
        foreach ($data['rows'] as $entry) {
            $sheet->write_number($line, 0, $entry['course']->id);
            $sheet->write_string($line, 1, pdf_export::text(format_string($entry['course']->fullname)), $wrap);
            $s = $entry['summary'];
            if ($s !== null) {
                foreach ([2 => 'total', 4 => 'warning', 5 => 'critical', 6 => 'never', 7 => 'completed'] as $col => $key) {
                    $sheet->write_number($line, $col, $s[$key]);
                }
                if ($entry['progress'] !== null) {
                    $sheet->write_number($line, 3, $entry['progress'] / 100, $percent);
                }
                $sheet->write_string($line, 8, $entry['progress'] === null ?
                    get_string('nocompletion', 'report_coursepulse') : '', $wrap);
            } else {
                $sheet->write_string($line, 8, get_string('choosegroup', 'report_coursepulse'), $wrap);
            }
            $sheet->set_row($line++, 38);
        }
        return $book;
    }

}
