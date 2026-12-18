# Testing strategy

## Reliability and accuracy

Run the PHP data tests from the project directory:

```powershell
C:\xampp\php\php.exe tests\run.php
```

They verify missing-table and invalid-stat failures, empty results, full roster
retrieval, PPG ordering, numeric values, and the APG/RPG/3PA leaders.

## UI and screenshot checks

With XAMPP Apache and MySQL running and `database.local.php` configured, open
`http://localhost/Finals%20DWI%202/index.php`. Check that every player card
shows the name and four stats, search for a player, sort by each stat, search
for a name with no match, and clear the search. Repeat at a narrow/mobile
viewport. Capture screenshots or a short video of the roster and at least one
search/sort result.

For a disposable UI test without changing MySQL, run:

```powershell
Set-Location 'C:\xampp\htdocs\Finals DWI 2'
New-Item -ItemType Directory -Force C:\xampp\tmp | Out-Null
C:\xampp\php\php.exe tests\create_ui_fixture.php C:\xampp\tmp\mavericks-ui.sqlite
$env:NBA_DB_DSN = 'sqlite:C:\xampp\tmp\mavericks-ui.sqlite'
C:\xampp\php\php.exe -S 127.0.0.1:8000 -t .
```

Open `http://127.0.0.1:8000/index.php` and perform the same UI checks. The
fixture uses clearly labeled test players and is not real Mavericks data.
Delete only `C:\xampp\tmp\mavericks-ui.sqlite` when finished, then clear the
environment variable with `Remove-Item Env:NBA_DB_DSN`.
