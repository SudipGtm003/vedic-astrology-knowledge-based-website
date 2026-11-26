@echo off
REM =========================================================================
REM  Vedic Astrology Learn - Database Installer (Windows / XAMPP)
REM
REM  Usage:  double-click install.bat
REM          or run from cmd:  install.bat root  <root-password>
REM
REM  Default MySQL user: root   (XAMPP default has no password)
REM  Optional 4th arg: path to php.exe (used for the search-index rebuild)
REM
REM  This installer DROPS and recreates the database "vedic_astrology_learn".
REM  Safety:
REM    - you must type YES before anything is dropped
REM    - if the database already exists it is backed up first to sql\backup\
REM    - every seed is idempotent (INSERT IGNORE / ON DUPLICATE KEY UPDATE),
REM      so a partial re-run never corrupts the data
REM =========================================================================

setlocal

set MYSQL=
if exist "C:\xampp\mysql\bin\mysql.exe" set MYSQL=C:\xampp\mysql\bin\mysql.exe
if exist "S:\xampp\mysql\bin\mysql.exe" set MYSQL=S:\xampp\mysql\bin\mysql.exe
if "%~3" neq "" set MYSQL=%~3
set USER=%1
set PASS=%2

if "%USER%"=="" set USER=root
if "%PASS%"=="" set PASS=

set DUMP=
if exist "C:\xampp\mysql\bin\mysqldump.exe" set DUMP=C:\xampp\mysql\bin\mysqldump.exe
if exist "S:\xampp\mysql\bin\mysqldump.exe" set DUMP=S:\xampp\mysql\bin\mysqldump.exe

set PHP=
if exist "C:\xampp\php\php.exe" set PHP=C:\xampp\php\php.exe
if exist "S:\xampp\php\php.exe" set PHP=S:\xampp\php\php.exe
if "%~4" neq "" set PHP=%~4

if "%MYSQL%"=="" (
    echo [ERROR] mysql.exe not found. Checked C:\xampp and S:\xampp.
    echo.
    echo         Run:  install.bat root "" "D:\path\to\mysql.exe"
    pause
    exit /b 1
)

echo Using: %MYSQL%
if not "%PHP%"=="" echo Using: %PHP%

echo ============================================================
echo  Vedic Astrology Learn - Importing database
echo ============================================================
echo.
echo  WARNING: the existing database "vedic_astrology_learn"
echo           (if any) will be DROPPED and recreated.
echo.

REM ---- confirmation: protects against an accidental double-click re-run ---
set CONFIRM=
set /p CONFIRM=Type YES to continue:
if /I not "%CONFIRM%"=="YES" (
    echo.
    echo Cancelled. No changes were made.
    exit /b 0
)

REM ---- back up the existing database before dropping it ------------------
set DBCHECK=%TEMP%\vedic_install_dbcheck.txt
if "%PASS%"=="" (
    "%MYSQL%" -u %USER% -N -e "SELECT COUNT(*) FROM information_schema.SCHEMATA WHERE SCHEMA_NAME='vedic_astrology_learn'" > "%DBCHECK%" 2>nul
) else (
    "%MYSQL%" -u %USER% -p%PASS% -N -e "SELECT COUNT(*) FROM information_schema.SCHEMATA WHERE SCHEMA_NAME='vedic_astrology_learn'" > "%DBCHECK%" 2>nul
)
findstr /C:"1" "%DBCHECK%" >nul 2>&1
set FOUND=%errorlevel%
del "%DBCHECK%" >nul 2>&1

if not "%FOUND%"=="0" (
    echo [backup] Database does not exist yet - nothing to back up.
    goto afterbackup
)

if "%DUMP%"=="" (
    echo [ERROR] The database exists but mysqldump.exe was not found.
    echo         Refusing to drop existing data without a backup.
    echo         Locate mysqldump.exe and pass it as the 3rd argument:
    echo             install.bat root "" "D:\path\to\mysql.exe"
    pause
    exit /b 1
)

set TS=backup
for /f %%i in ('powershell -NoProfile -Command "Get-Date -Format yyyyMMdd-HHmmss" 2^>nul') do set TS=%%i
if not exist "%~dp0backup" mkdir "%~dp0backup"

echo [backup] Dumping existing database, please wait ...
if "%PASS%"=="" (
    "%DUMP%" -u %USER% --default-character-set=utf8mb4 vedic_astrology_learn > "%~dp0backup\vedic_astrology_learn-%TS%.sql"
) else (
    "%DUMP%" -u %USER% -p%PASS% --default-character-set=utf8mb4 vedic_astrology_learn > "%~dp0backup\vedic_astrology_learn-%TS%.sql"
)
if errorlevel 1 (
    echo [ERROR] Backup failed - aborting so no data is lost.
    pause
    exit /b 1
)
echo [backup] sql\backup\vedic_astrology_learn-%TS%.sql
:afterbackup

echo.

call :run schema.sql
if errorlevel 1 goto fail
echo [01/16] schema.sql                  OK   (30 tables incl. combo_* knowledge base)

call :run add_otp_columns.sql
if errorlevel 1 goto fail
echo [02/16] add_otp_columns.sql         OK   (password-reset OTP columns)

call :run seed_topics.sql
if errorlevel 1 goto fail
echo [03/16] seed_topics.sql             OK   (12 bhava topics)

call :run seed_grahas.sql
if errorlevel 1 goto fail
echo [04/16] seed_grahas.sql             OK   (9 graha topics)

call :run seed_rashis.sql
if errorlevel 1 goto fail
echo [05/16] seed_rashis.sql             OK   (12 rashi topics)

call :run seed_nakshatras.sql
if errorlevel 1 goto fail
echo [06/16] seed_nakshatras.sql         OK   (27 nakshatra topics)

call :run seed_panchanga.sql
if errorlevel 1 goto fail
echo [07/16] seed_panchanga.sql          OK   (tithi 30 / vara 7 / yoga 27 / karana 11 / panchanga 5)

call :run seed_combo_expanded.sql
if errorlevel 1 goto fail
call :run seed_combo_bhava_a.sql
if errorlevel 1 goto fail
call :run seed_combo_bhava_b.sql
if errorlevel 1 goto fail
call :run seed_combo_bhava_full_a.sql
if errorlevel 1 goto fail
call :run seed_combo_bhava_full_b.sql
if errorlevel 1 goto fail
call :run seed_combo_bhava_full_c.sql
if errorlevel 1 goto fail
call :run seed_combo_rashi.sql
if errorlevel 1 goto fail
call :run seed_combo_rashi_full.sql
if errorlevel 1 goto fail
echo [08/16] combination axis seeds      OK   (graha_bhava 108 / graha_rashi 108)

call :run seed_combo_bhava_rashi_a.sql
if errorlevel 1 goto fail
call :run seed_combo_bhava_rashi_b.sql
if errorlevel 1 goto fail
call :run seed_combo_bhava_rashi_c.sql
if errorlevel 1 goto fail
call :run seed_combo_nakshatra_full.sql
if errorlevel 1 goto fail
call :run seed_combo_graha_graha.sql
if errorlevel 1 goto fail
call :run seed_combo_dasha_a.sql
if errorlevel 1 goto fail
call :run seed_combo_dasha_b.sql
if errorlevel 1 goto fail
echo [09/16] expanded combination data   OK   (bhava_rashi 1296 / nakshatra 243 / graha-graha 81 / dasha 729)

call :run seed_combo_health_spiritual.sql
if errorlevel 1 goto fail
echo [10/16] seed_combo_health_spiritual OK   (health + spiritual indication columns)

call :run seed_courses.sql
if errorlevel 1 goto fail
echo [11/16] seed_courses.sql            OK   (3 courses / 11 lessons)

call :run seed_learn_jyotish_siknuhos.sql
if errorlevel 1 goto fail
echo [12/16] seed_learn_jyotish_siknuhos OK   (+1 course / +10 lessons)

call :run seed_ratna.sql
if errorlevel 1 goto fail
echo [13/16] seed_ratna.sql              OK   (10 ratna topics)

call :run seed_mantras.sql
if errorlevel 1 goto fail
echo [14/16] seed_mantras.sql            OK   (396 mantras)

call :run seed_combo_lookup.sql
if errorlevel 1 goto fail
echo [15/16] seed_combo_lookup.sql       OK   (combo_* knowledge base texts)

REM ---- rebuild the derived search_index table (CLI only) -----------------
if "%PHP%"=="" (
    echo [16/16] search index              WARN php.exe not found - run later:  php sql\rebuild_search_index.php
) else (
    "%PHP%" "%~dp0rebuild_search_index.php"
    if errorlevel 1 (
        echo [16/16] search index              WARN rebuild failed - run later:  php sql\rebuild_search_index.php
    ) else (
        echo [16/16] search index              OK
    )
)

echo.
echo [ .. ] verifying counts

if "%PASS%"=="" (
    "%MYSQL%" -u %USER% --default-character-set=utf8mb4 -e "USE vedic_astrology_learn; SELECT 'categories' AS tbl, COUNT(*) AS n FROM categories UNION ALL SELECT 'topics', COUNT(*) FROM topics UNION ALL SELECT 'topic_content', COUNT(*) FROM topic_content UNION ALL SELECT 'remedies', COUNT(*) FROM topic_remedies UNION ALL SELECT 'graha_bhava', COUNT(*) FROM graha_bhava UNION ALL SELECT 'graha_rashi', COUNT(*) FROM graha_rashi UNION ALL SELECT 'courses', COUNT(*) FROM courses UNION ALL SELECT 'lessons', COUNT(*) FROM lessons UNION ALL SELECT 'mantras', COUNT(*) FROM mantras UNION ALL SELECT 'graha_bhava_rashi', COUNT(*) FROM graha_bhava_rashi UNION ALL SELECT 'graha_nakshatra', COUNT(*) FROM graha_nakshatra UNION ALL SELECT 'graha_graha', COUNT(*) FROM graha_graha UNION ALL SELECT 'dasha_faladesh', COUNT(*) FROM dasha_faladesh UNION ALL SELECT 'combo_bhavas', COUNT(*) FROM combo_bhavas UNION ALL SELECT 'combo_bhavesh_fal', COUNT(*) FROM combo_bhavesh_fal UNION ALL SELECT 'combo_graha_fal', COUNT(*) FROM combo_graha_fal UNION ALL SELECT 'combo_grahas', COUNT(*) FROM combo_grahas UNION ALL SELECT 'combo_group_texts', COUNT(*) FROM combo_group_texts UNION ALL SELECT 'combo_rashis', COUNT(*) FROM combo_rashis UNION ALL SELECT 'combo_relations', COUNT(*) FROM combo_relations UNION ALL SELECT 'combo_texts', COUNT(*) FROM combo_texts UNION ALL SELECT 'search_index', COUNT(*) FROM search_index;"
) else (
    "%MYSQL%" -u %USER% -p%PASS% --default-character-set=utf8mb4 -e "USE vedic_astrology_learn; SELECT 'categories' AS tbl, COUNT(*) AS n FROM categories UNION ALL SELECT 'topics', COUNT(*) FROM topics UNION ALL SELECT 'topic_content', COUNT(*) FROM topic_content UNION ALL SELECT 'remedies', COUNT(*) FROM topic_remedies UNION ALL SELECT 'graha_bhava', COUNT(*) FROM graha_bhava UNION ALL SELECT 'graha_rashi', COUNT(*) FROM graha_rashi UNION ALL SELECT 'courses', COUNT(*) FROM courses UNION ALL SELECT 'lessons', COUNT(*) FROM lessons UNION ALL SELECT 'mantras', COUNT(*) FROM mantras UNION ALL SELECT 'graha_bhava_rashi', COUNT(*) FROM graha_bhava_rashi UNION ALL SELECT 'graha_nakshatra', COUNT(*) FROM graha_nakshatra UNION ALL SELECT 'graha_graha', COUNT(*) FROM graha_graha UNION ALL SELECT 'dasha_faladesh', COUNT(*) FROM dasha_faladesh UNION ALL SELECT 'combo_bhavas', COUNT(*) FROM combo_bhavas UNION ALL SELECT 'combo_bhavesh_fal', COUNT(*) FROM combo_bhavesh_fal UNION ALL SELECT 'combo_graha_fal', COUNT(*) FROM combo_graha_fal UNION ALL SELECT 'combo_grahas', COUNT(*) FROM combo_grahas UNION ALL SELECT 'combo_group_texts', COUNT(*) FROM combo_group_texts UNION ALL SELECT 'combo_rashis', COUNT(*) FROM combo_rashis UNION ALL SELECT 'combo_relations', COUNT(*) FROM combo_relations UNION ALL SELECT 'combo_texts', COUNT(*) FROM combo_texts UNION ALL SELECT 'search_index', COUNT(*) FROM search_index;"
)

echo.
echo Expected: 10 / 150 / 150 / 87 / 108 / 108 / 4 / 21 / 396 / 1296 / 243 / 81 / 729 / 12 / 12 / 104 / 9 / 4 / 12 / 108 / 7 / 787
echo           categories / topics / topic_content / remedies / graha_bhava / graha_rashi /
echo           courses / lessons / mantras / graha_bhava_rashi / graha_nakshatra / graha_graha /
echo           dasha_faladesh / combo_bhavas / combo_bhavesh_fal / combo_graha_fal / combo_grahas /
echo           combo_group_texts / combo_rashis / combo_relations / combo_texts / search_index
echo.
echo NOTE: search_index = 787 on a full rebuild (150 topics + 4 courses +
echo       21 lessons + 216 graha combos + 396 mantras). It shows 0 only if
echo       the php.exe step was skipped; then run:
echo           php sql\rebuild_search_index.php
echo.
echo ============================================================
echo  Setup complete.
echo.
echo  Site      : http://localhost/vedic-astrology/
echo  Admin     : admin@vedic.local  /  admin123
echo.
echo  Change the admin password right after the first login.
echo ============================================================
echo.
pause
exit /b 0

:run
if not exist "%~dp0%~1" (
    echo.
    echo [ERROR] File not found: %~dp0%~1
    exit /b 1
)
if "%PASS%"=="" (
    "%MYSQL%" -u %USER% --default-character-set=utf8mb4 < "%~dp0%~1"
) else (
    "%MYSQL%" -u %USER% -p%PASS% --default-character-set=utf8mb4 < "%~dp0%~1"
)
exit /b %errorlevel%

:fail
echo.
echo [ERROR] Import failed. See message above.
pause
exit /b 1
