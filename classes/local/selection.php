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
/** Validated table selection shared by screen, pagination and exports. */
class selection {
    /** @var array canonical column order */
    const COLUMNS = ['student', 'progress', 'lastaccess', 'risk', 'estimatedtime', 'sessions', 'averagesession', 'events'];
    /** @var array log-derived columns */
    const MEASUREMENTS = ['estimatedtime', 'sessions', 'averagesession', 'events'];
    /** @var array validated URL/form state */
    public $params;
    /** Validate all inputs, never use request values as SQL fragments or column names. */
    public function __construct(array $params = []) {
        $defaults = ['sort' => 'student', 'dir' => 'asc', 'perpage' => 25, 'progressmin' => '', 'progressmax' => '',
            'access' => 'any', 'activity' => 'any', 'mintime' => '', 'maxtime' => '', 'columns' => self::COLUMNS];
        $params = array_intersect_key($params, $defaults) + $defaults;
        if (!in_array($params['sort'], self::COLUMNS, true)) {
            $params['sort'] = 'student';
        }
        $params['dir'] = $params['dir'] === 'desc' ? 'desc' : 'asc';
        $params['perpage'] = in_array((int)$params['perpage'], [25, 50, 100], true) ? (int)$params['perpage'] : 25;
        $params['access'] = in_array($params['access'], ['any', 'never', 'recent7', 'older7', 'older14', 'older30'], true) ?
            $params['access'] : 'any';
        $params['activity'] = in_array($params['activity'], ['any', 'events', 'none'], true) ? $params['activity'] : 'any';
        if (self::errors($params)) {
            throw new \moodle_exception('invalidfilters', 'report_coursepulse');
        }
        foreach (['progressmin', 'progressmax', 'mintime', 'maxtime'] as $key) {
            $params[$key] = trim((string)$params[$key]) === '' ? '' : (string)(float)str_replace(',', '.', $params[$key]);
        }
        $params['columns'] = self::columns($params['columns']);
        $params['columnset'] = 1;
        $this->params = $params;
    }
    /** Name is always present; optional columns retain their canonical order. */
    public static function columns(?array $columns = null): array {
        return array_values(array_intersect(self::COLUMNS, array_merge(['student'], $columns ?? self::COLUMNS)));
    }
    /** Numeric bounds validation is also used by the Moodle filter form. */
    public static function errors(array $data): array {
        $errors = [];
        foreach (['progressmin' => 100, 'progressmax' => 100, 'mintime' => 129600, 'maxtime' => 129600] as $key => $max) {
            $value = trim((string)($data[$key] ?? ''));
            if ($value === '') {
                continue;
            }
            $value = str_replace(',', '.', $value);
            if (!preg_match('/^\d+(?:\.\d+)?$/D', $value) || (float)$value > $max) {
                $errors[$key] = get_string('invalidnumberrange', 'report_coursepulse', $max);
            }
        }
        foreach ([['progressmin', 'progressmax'], ['mintime', 'maxtime']] as [$min, $max]) {
            if (!isset($errors[$min]) && !isset($errors[$max]) && trim((string)($data[$min] ?? '')) !== '' &&
                    trim((string)($data[$max] ?? '')) !== '' && (float)str_replace(',', '.', (string)$data[$min]) >
                    (float)str_replace(',', '.', (string)$data[$max])) {
                $errors[$max] = get_string('invalidrangeorder', 'report_coursepulse');
            }
        }
        return $errors;
    }
    /** Cohort measurements are required only for a metric sort or metric filters. */
    public function needs_measurements(): bool {
        return in_array($this->params['sort'], self::MEASUREMENTS, true) ||
            $this->params['activity'] !== 'any' || $this->params['mintime'] !== '' || $this->params['maxtime'] !== '';
    }
    /** Cheap filters run before reading any cohort logs. Missing progress is not zero progress. */
    public function matches(\stdClass $row, int $now): bool {
        foreach (['progressmin' => -1, 'progressmax' => 1] as $key => $direction) {
            if ($this->params[$key] !== '' && ($row->progress === null ||
                    $direction * $row->progress > $direction * (float)$this->params[$key])) {
                return false;
            }
        }
        $access = $this->params['access'];
        if ($access === 'never') {
            return !$row->lastaccess;
        }
        if ($access === 'recent7') {
            return $row->lastaccess && $row->lastaccess >= $now - 7 * DAYSECS;
        }
        if (str_starts_with($access, 'older')) {
            return $row->lastaccess && $row->lastaccess < $now - (int)substr($access, 5) * DAYSECS;
        }
        return true;
    }
    /** Event presence and duration always refer to the selected date window. */
    public function matches_measurements(array $m): bool {
        return !($this->params['activity'] === 'events' && !$m['events']) &&
            !($this->params['activity'] === 'none' && $m['events']) &&
            ($this->params['mintime'] === '' || $m['seconds'] >= 60 * (float)$this->params['mintime']) &&
            ($this->params['maxtime'] === '' || $m['seconds'] <= 60 * (float)$this->params['maxtime']);
    }
    /** Raw sortable/typed value; never sort a formatted duration or translated date. */
    public static function value(string $key, \stdClass $row, ?array $m = null) {
        return match ($key) {
            'student' => fullname($row), 'progress' => $row->progress, 'lastaccess' => $row->lastaccess ?: null,
            'risk' => $row->risk, 'estimatedtime' => $m['seconds'] ?? null, 'sessions' => $m['sessions'] ?? null,
            'events' => $m['events'] ?? null,
            'averagesession' => $m ? ($m['sessions'] ? $m['seconds'] / $m['sessions'] : 0) : null,
            default => null,
        };
    }
    /** Sort the complete filtered selection before any page is sliced; null values stay last. */
    public function sort(array &$rows, array $measurements = []): void {
        $key = $this->params['sort'];
        $direction = $this->params['dir'] === 'desc' ? -1 : 1;
        $collator = class_exists('Collator') ? \Collator::create(current_language()) : null;
        $cmptext = static fn($a, $b) => $collator ? $collator->compare($a, $b) : strnatcasecmp($a, $b);
        $cmpname = static function($a, $b) use ($cmptext) {
            return $cmptext($a->lastname, $b->lastname) ?: $cmptext($a->firstname, $b->firstname) ?: $a->id <=> $b->id;
        };
        $priorities = ['completed' => 0, 'active' => 1, 'grace' => 2, 'warning' => 3, 'never' => 4, 'critical' => 5];
        uasort($rows, static function($a, $b) use ($key, $direction, $measurements, $cmpname, $priorities) {
            if ($key === 'student') {
                return $direction * $cmpname($a, $b);
            }
            $av = self::value($key, $a, $measurements[$a->id] ?? null);
            $bv = self::value($key, $b, $measurements[$b->id] ?? null);
            if ($av === null || $bv === null) {
                return $av === $bv ? $cmpname($a, $b) : ($av === null ? 1 : -1);
            }
            if ($key === 'risk') {
                $av = $priorities[$av];
                $bv = $priorities[$bv];
            }
            return $direction * ($av <=> $bv) ?: $cmpname($a, $b);
        });
    }
    /** Human-readable values for HTML, CSV and PDF; callers escape when appropriate. */
    public static function display(string $key, \stdClass $row, array $engagement): string {
        $valid = empty($engagement['truncated']) && empty($engagement['unavailable']);
        $m = $valid ? ($engagement['users'][$row->id] ?? null) : null;
        $value = self::value($key, $row, $m);
        if ($key === 'lastaccess' && $value === null) {
            return get_string('never');
        }
        if ($value === null) {
            return get_string('notavailable', 'report_coursepulse');
        }
        if ($key === 'risk') {
            return get_string('risk_' . $value, 'report_coursepulse');
        }
        if ($key === 'progress') {
            return $value . '%';
        }
        if ($key === 'lastaccess') {
            return userdate((int)$value);
        }
        if (in_array($key, ['estimatedtime', 'averagesession'], true)) {
            $value = (int)$value;
            return sprintf('%02d:%02d:%02d', intdiv($value, 3600), intdiv($value % 3600, 60), $value % 60);
        }
        return (string)$value;
    }
    /** Accessible clickable table header. Numeric columns start with highest values first. */
    public function header(string $key, \moodle_url $base): \html_table_cell {
        $active = $this->params['sort'] === $key;
        $dir = $active ? ($this->params['dir'] === 'asc' ? 'desc' : 'asc') : ($key === 'student' ? 'asc' : 'desc');
        $url = new \moodle_url($base);
        $url->params(['sort' => $key, 'dir' => $dir, 'page' => 0]);
        $label = get_string($key, 'report_coursepulse');
        $arrow = $active ? \html_writer::span($this->params['dir'] === 'asc' ? ' ↑' : ' ↓', '', ['aria-hidden' => 'true']) : '';
        $cell = new \html_table_cell(\html_writer::link($url, s($label) . $arrow,
            ['title' => get_string('sortcolumn', 'report_coursepulse', $label)]));
        $cell->header = true;
        $cell->attributes['class'] = 'coursepulse-sort';
        $cell->attributes['scope'] = 'col';
        $cell->attributes['aria-sort'] = $active ? ($this->params['dir'] === 'asc' ? 'ascending' : 'descending') : 'none';
        return $cell;
    }
    /** Export metadata records table filters and ordering. */
    public function describe(): string {
        $parts = [get_string('orderby', 'report_coursepulse') . ': ' . get_string($this->params['sort'], 'report_coursepulse') .
            ' (' . get_string($this->params['dir'] === 'asc' ? 'ascending' : 'descending', 'report_coursepulse') . ')'];
        foreach (['progressmin', 'progressmax', 'mintime', 'maxtime'] as $key) {
            if ($this->params[$key] !== '') {
                $parts[] = get_string($key, 'report_coursepulse') . ': ' . $this->params[$key];
            }
        }
        foreach (['access', 'activity'] as $key) {
            if ($this->params[$key] !== 'any') {
                $parts[] = get_string('filter' . $key, 'report_coursepulse') . ': ' .
                    get_string($key . '_' . $this->params[$key], 'report_coursepulse');
            }
        }
        return implode('; ', $parts);
    }
}
