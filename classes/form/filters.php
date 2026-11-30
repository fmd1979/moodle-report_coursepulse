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
namespace report_coursepulse\form;
defined('MOODLE_INTERNAL') || die();
/** GET report filters, no state mutation. */
class filters extends \moodleform {
    /** Define filter elements. */
    public function definition() {
        $mform = $this->_form;
        $mform->addElement('hidden', 'id', $this->_customdata['courseid']);
        $mform->setType('id', PARAM_INT);
        $mform->addElement('hidden', 'group', $this->_customdata['group']);
        $mform->setType('group', PARAM_INT);
        $mform->addElement('date_selector', 'from', get_string('from', 'report_coursepulse'));
        $mform->addElement('date_selector', 'to', get_string('to', 'report_coursepulse'));
        if (empty($this->_customdata['summaryonly'])) {
            $mform->addElement('select', 'risk', get_string('risk', 'report_coursepulse'), $this->_customdata['risks']);
            $mform->addElement('text', 'search', get_string('search', 'report_coursepulse'));
            $mform->setType('search', PARAM_TEXT);
            $mform->addElement('header', 'tableoptions', get_string('tableoptions', 'report_coursepulse'));
            $mform->setExpanded('tableoptions', false);
            foreach (['progressmin', 'progressmax', 'mintime', 'maxtime'] as $key) {
                $mform->addElement('text', $key, get_string($key, 'report_coursepulse'), ['size' => 10]);
                $mform->setType($key, PARAM_TEXT);
            }
            $access = [];
            foreach (['any', 'never', 'recent7', 'older7', 'older14', 'older30'] as $key) {
                $access[$key] = get_string('access_' . $key, 'report_coursepulse');
            }
            $mform->addElement('select', 'access', get_string('filteraccess', 'report_coursepulse'), $access);
            $activity = [];
            foreach (['any', 'events', 'none'] as $key) {
                $activity[$key] = get_string('activity_' . $key, 'report_coursepulse');
            }
            $mform->addElement('select', 'activity', get_string('filteractivity', 'report_coursepulse'), $activity);
            $columns = [];
            foreach (\report_coursepulse\local\selection::COLUMNS as $key) {
                $columns[$key] = get_string($key, 'report_coursepulse');
            }
            $sorts = $columns;
            $sorts['student'] = get_string('sortstudent', 'report_coursepulse');
            $mform->addElement('select', 'sort', get_string('orderby', 'report_coursepulse'), $sorts);
            $mform->addElement('select', 'dir', get_string('sortdirection', 'report_coursepulse'),
                ['asc' => get_string('ascending', 'report_coursepulse'), 'desc' => get_string('descending', 'report_coursepulse')]);
            $mform->addElement('select', 'perpage', get_string('rowsperpage', 'report_coursepulse'),
                [25 => '25', 50 => '50', 100 => '100']);
            unset($columns['student']);
            $mform->addElement('select', 'columns', get_string('visiblecolumns', 'report_coursepulse'), $columns,
                ['multiple' => 'multiple', 'size' => 7]);
            $mform->setType('columns', PARAM_ALPHA);
            $mform->addElement('hidden', 'columnset', 1);
            $mform->setType('columnset', PARAM_BOOL);
            $mform->addElement('static', 'columnhelp', '', get_string('columnhelp', 'report_coursepulse'));

        }
        $mform->addElement('submit', 'submitbutton', get_string('filter'));
        $mform->closeHeaderBefore('submitbutton');
    }
    /** Date validation also runs before any database queries in index.php. */
    public function validation($data, $files) {
        $errors = parent::validation($data, $files);
        if ($data['to'] < $data['from'] || $data['to'] - $data['from'] > 90 * DAYSECS) {
            $errors['to'] = get_string('invaliddates', 'report_coursepulse');
        }
        return $errors + \report_coursepulse\local\selection::errors($data);
    }
}
