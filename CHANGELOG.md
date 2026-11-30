# Changelog

## 0.5.0-beta — 2026-11-30

- Sort the complete filtered learner population by any table column before pagination, including numeric elapsed times and follow-up priority. Stable name/ID ties and unknown progress/access values last.
- Add progress/access/event/time filters, selectable visible columns, 25/50/100-row pages and filter reset. Preserve selection in header, pager, group and export links.
- Share selection/order/columns across the screen, complete-course XLSX/PDF and page CSV; preserve typed spreadsheet values and PDF column widths.
- Read cohort logs only for metric sorting/filtering, with portable user-ID chunks and one shared event cap. Block incomplete rankings; retain filter controls so the user can refine dates/groups.
- Add regression tests for off-page sorting, event/time filters, group boundaries, unavailable measurements, sortable headers, form rendering and selected export columns.


## 0.4.2-beta — 2026-10-15 UTC

- Extend compatibility verification through Moodle 5.3 LTS, including PHP 8.3 and 8.4, MySQL 8.4 and PostgreSQL 17. Retain Moodle 5.0–5.2 regression coverage.
- Select the namespaced navigation API when available, with a fallback for Moodle 5.0.
- Preserve chart heading contrast in dark themes; add native chart-renderer/dataset and navigation permission tests.
- Update server requirements and manual installation instructions for Moodle 5.3.


## 0.4.1-beta — 2026-10-14

- Category Excel/PDF exports now include all authorised courses and subcategories, regardless of the visible page; totals and scope labels cover the complete category selection.
- Course PDFs now include every filtered authorised learner (up to 5,000), matching course Excel scope. Oversized selections fail explicitly instead of silently exporting a page.
- Keep screen pagination and permission/group/hidden-course rules. Add regression coverage with 27 courses across a category and subcategory.


## 0.4.0-beta — 2026-10-14

- Native XLSX and PDF downloads for the authorised category page, with independent `exportoverview` capability and inherited prohibition checks.
- Native Moodle TCPDF export for course pages and individual student activity details, preserving dates, group and learner filters; summaries remain course/group scoped.
- Print-friendly landscape A4 layout, repeated table headings, Unicode text, page numbering and native vector status chart. No external service or IP export.
- Shared category snapshot keeps screen, totals and downloaded course rows consistent. Summary-only roles can export summaries but no individual learner data.
- Added typed category XLSX, PDF escaping/pagination and category export permission regression tests.


## 0.3.0-beta — 2026-10-06

- External category overview with authorised subcategory courses, paginated comparisons and follow-up chart.
- Report-only category roles no longer need course enrolment or course content access.
- Separate overview/student permissions; summary-only roles cannot retrieve individual rows or export them.
- Respect course prohibitions, hidden courses and separate groups; document analyst setup and menu entry.
- Add four category-role regression tests and install required en_AU locale in CI.


## 0.2.0-beta — 2026-10-06

Native XLSX export of all filtered learners (maximum 5,000) with summary and learner sheets, numeric percentages and elapsed-time formats. Group and export permissions remain enforced. Added coloured status doughnut, full-scope completion bands and responsive side-by-side chart cards; daily participation uses blue bars and shorter date labels. Fixed PHP max_input_vars in CI.

## 0.1.0-beta — 2026-10-06

Initial read-only dashboard: group-aware learner roster, current completion percentage, activity detail, inactivity/grace indicators, estimated event-based session time, separate IP permission, CSV page export and English/Spanish strings.

No confirmed dropout records, deadline-based risk, browser activity tracking, global course-category dashboard or automated alerts in this release.
