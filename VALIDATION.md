# Validation — 0.5.0-beta

Date: 2026-11-30.

- Added regression coverage for whole-population numeric sorting, unknown progress, metric filters, page-scoped event trends after cohort measurement, group boundaries, refusal of partial rankings, table headers/form rendering and selected XLSX/PDF columns.
- GitHub Actions run 46535775639, plugin commit 057fab30602d55e93957349d97dc5fe74aa018d8: all ten jobs passed, each with 29 tests and 133 assertions, plus PHP syntax and Moodle plugin validation.
- Verified Moodle 5.0–5.3 with PHP 8.3 and MySQL 8.4/PostgreSQL, plus Moodle 5.3 with PHP 8.4; PostgreSQL 17 on Moodle 5.3 and 16 on older branches.
- Actual Moodle GET-form submission and URL/header roundtrips preserve sort, selected columns, decimal bounds and page size. Tests check surname/ID ties, null progress, off-page duration sorting, filtered totals, group boundaries, page-scoped trends and native typed XLSX/PDF output.
- Three notices are reported in XLSX tests (two existed previously); there are no failed assertions or errors. Investigate notices before a stable release.
- Browser verification on the deployment's actual theme and large-course performance checks remain pending.

## Previous validation

# Moodle 5.3 LTS verification — 0.4.2-beta

Date: 2026-10-15 UTC (2026-10-14 Ecuador).

## Executed successfully

- Official Moodle 5.3 stable branch inspected: 344c92d5bb70f37306829d7739e2710305a39c3e, version 5.3+ (Build: 20261013).
- GitHub Actions run 38683564192 for plugin commit 1a799b9e011519204467cdad5cb16052ae2311f0: all ten jobs passed, each with 22 tests and 95 assertions, plus PHP lint and Moodle plugin validation.
- Moodle 5.0, 5.1 and 5.2 with PHP 8.3, MySQL 8.4 and PostgreSQL 16 (six combinations).
- Moodle 5.3+ (Build: 20261013) with PHP 8.3.35 and 8.4.26, MySQL 8.4.11 and PostgreSQL 17.11 (four combinations).
- Tests cover permissions and role/category/group boundaries, complete-category and complete-course exports, completion, log/session calculations, typed XLSX output, native PDF output/pagination, native chart containers/serialized datasets and navigation entries.
- Navigation uses the namespaced core class when available, retaining the legacy fallback for older Moodle. Chart headings explicitly inherit the container colour to retain contrast in dark themes.
- Plugin support declaration extended to Moodle 5.0–5.3.

## Remaining checks

- Two pre-existing Excel-test notices remain; no failed assertions or errors. Investigate those notices before a stable release.
- Real-browser download/visual checks using the deployment's actual theme, including Moodle 5.3 experimental dark mode, remain pending.
- Load benchmarks and Marketplace review/coding-standard assessment remain pending. These automated results are not Marketplace certification.

## Previous validation

# Validation record — 0.4.1-beta

Date: 2026-10-14.

- New regression checks complete category export with 27 courses, including a descendant course and full enrolment totals, independent of requested page. Sibling and hidden courses stay excluded.
- Category XLSX metadata reports exported course count instead of a screen page number. Existing PDF pagination tests remain applicable to longer reports.
- Added complete course export regression with 27 learners, name filtering and individual selection; both course PDF and XLSX share this export roster.
- GitHub Actions run 38623717512 for commit a682579a355bbb21a293d0fbd68e3f3d071a092b: all four Moodle 5.0/5.1 × MySQL 8.4/PostgreSQL 16 jobs passed. Each ran 20 tests and 84 assertions, PHP syntax checks and Moodle plugin validation.
- Two pre-existing Excel-test notices remain documented in the previous validation record. No failed assertions or errors.
- Category exports have no pagination cutoff; course learner exports retain an explicit 5,000-learner bound, with a clear error rather than a partial file. Browser checks and large-category performance benchmarks remain pending.

## Previous release validation

# Validation record — 0.4.0-beta

Date: 2026-10-14.

- All 19 PHP files pass PHP 8.3.6 syntax checks.
- Added category XLSX numeric percentage/unavailable-cell checks, PDF output and pagination/Unicode/HTML-escaping checks, and independent category export permission/prohibition tests.
- GitHub Actions run 38614498793, commit 58fc9dbcf11b9e247ed2bf357672268c4c42043e: all four jobs passed (Moodle 5.0/5.1 × MySQL 8.4/PostgreSQL 16). Each ran 18 tests and 75 assertions, plus PHP syntax and Moodle plugin validation.
- Native Moodle 5.0 TCPDF exercised locally with PHP 8.3.6: course and category PDFs generated, all six sample pages rendered and visually inspected. Unicode names, repeated table headings, page numbering, final rows and elapsed duration over 24 hours verified by PDF text extraction.
- PHPUnit reports two notices in Excel tests (one notice existed before this release). The runner does not print details; investigate before a stable release. No failed assertions or errors.
- Browser button/download checks in the deployed theme, upgrade role configuration and load benchmarks remain pending. No stable or Marketplace certification implied.

## Previous release validation

# Validation record — 0.3.0-beta

Date: 2026-10-06.

- Four new PHPUnit tests cover category/subcategory scope, sibling rejection, hidden-course exclusion, course prohibitions, pagination, report-only access without enrolment or course content capability, independent student access, and separate-group summary suppression.
- Previous 0.2 CI installation, PHP lint and Moodle validation passed; PHPUnit stopped before tests because runner locale en_AU.UTF-8 was missing. This release adds locale generation.
- All 17 PHP files pass PHP 8.3.6 syntax checks; ZIP integrity checked.
- GitHub Actions run 37538146089 for commit 43aad609414f686e162f6112d8a019e5066e7c1c: all four jobs passed (Moodle 5.0/5.1 × MySQL 8.4/PostgreSQL 16). Each job ran 13 tests with 56 assertions, plus syntax and Moodle plugin validation.
- PHPUnit reports one notice in the pre-existing XLSX regression test. The runner does not print its detail; investigate before stable release. No failed assertions or errors.
- Actual Moodle-theme browser checks, upgrade-role behaviour and large-category performance remain pending. No stable or Marketplace certification implied.

## Previous release validation

# Validation record — 0.2.0-beta

Date: 2026-10-06.

- All 14 PHP files pass PHP 8.3 syntax checks.
- XLSX export checked against Moodle 5.0 native Excel wrapper and its bundled PhpSpreadsheet: two sheets, text-only formula-like names, numeric percentage and formatting, numeric duration over 24 hours, elapsed format, XLSX save/reopen and blank truncated measurements (8 checks passed).
- Added regression coverage in tests/excel_test.php and completion-band assertion in report_test.php for CI.
- Native chart object serialization checked for coloured doughnut, horizontal integer-count bars and integer-count daily bars.
- Browser visual verification in the actual theme and the new complete CI run remain pending.

## Previous release validation

# Validation record — 0.1.0-beta

Date: 2026-10-06.

## Executed successfully

- PHP syntax validation for all 12 PHP files.
- Actual plugin installation during Moodle PHPUnit environment setup.
- Moodle 5.0.11, core commit `744cc0c19013e7be831dca24fafd6501d7eb8348`.
- PHP 8.3.6, MySQL Community Server 8.4.11, PHPUnit 11.5.55.
- Plugin PHPUnit suite: **8 tests, 30 assertions, all passed**, 3.879 seconds, 79 MB.
- Tests cover session gaps/duplicates, inactivity thresholds/grace, CSV formula escaping, separate-group scoping including learner detail, student access denial, completion including failed states, suspended enrolment exclusion, log course/origin/impersonation filtering, IP permission and missing-completion semantics.

## Pending before a stable release/listing

- Real browser smoke test, including date-selector submission, CSV download and accessibility, on a staging installation.
- Moodle 5.1 / PHP 8.3+ and PostgreSQL compatibility runs. CI matrix is supplied; these combinations are designed targets, not executed evidence.
- Moodle coding-standard checks and Marketplace validation/reviewer assessment.
- Large-course load measurements on the intended hosting and real log volumes.
- Actual synthetic-data screenshots and provider/source/support listing URLs.

No production server was modified. No Marketplace submission, approval or certification has been performed. The source repository is https://github.com/fmd1979/moodle-report_coursepulse.
