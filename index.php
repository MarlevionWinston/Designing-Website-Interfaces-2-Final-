<?php
// Keep the featured teams and their regular-season per-game averages together as the page's data source.
// Each team has five starters; the stat keys below are reused by the table and jQuery leaderboard.
$teams = [
    [
        'id' => 'celtics',
        'era' => '1995–96',
        'season' => '1995-96 regular season',
        'team' => 'Boston Celtics',
        'short' => 'BOS',
        'record' => '33–49',
        'color' => '#007a4d',
        'starters' => [
            ['pos' => 'PG', 'name' => 'David Wesley', 'pts' => 16.8, 'reb' => 2.6, 'ast' => 7.3, 'stl' => 1.8, 'blk' => 0.1],
            ['pos' => 'SG', 'name' => 'Dee Brown', 'pts' => 15.6, 'reb' => 3.2, 'ast' => 4.2, 'stl' => 1.4, 'blk' => 0.2],
            ['pos' => 'SF', 'name' => 'Rick Fox', 'pts' => 14.0, 'reb' => 5.2, 'ast' => 3.8, 'stl' => 1.2, 'blk' => 0.4],
            ['pos' => 'PF', 'name' => 'Eric Williams', 'pts' => 9.0, 'reb' => 3.5, 'ast' => 1.3, 'stl' => 0.8, 'blk' => 0.4],
            ['pos' => 'C', 'name' => 'Dino Rađa', 'pts' => 19.7, 'reb' => 9.8, 'ast' => 1.6, 'stl' => 0.9, 'blk' => 0.7],
        ],
    ],
    [
        'id' => 'bulls',
        'era' => '1995–96',
        'season' => '1995-96 regular season',
        'team' => 'Chicago Bulls',
        'short' => 'CHI',
        'record' => '72–10',
        'color' => '#c8102e',
        'starters' => [
            ['pos' => 'PG', 'name' => 'Ron Harper', 'pts' => 7.4, 'reb' => 2.7, 'ast' => 2.6, 'stl' => 1.3, 'blk' => 0.4],
            ['pos' => 'SG', 'name' => 'Michael Jordan', 'pts' => 30.4, 'reb' => 6.6, 'ast' => 4.3, 'stl' => 2.2, 'blk' => 0.5],
            ['pos' => 'SF', 'name' => 'Scottie Pippen', 'pts' => 19.4, 'reb' => 6.4, 'ast' => 5.9, 'stl' => 1.7, 'blk' => 0.7],
            ['pos' => 'PF', 'name' => 'Dennis Rodman', 'pts' => 5.5, 'reb' => 14.9, 'ast' => 2.5, 'stl' => 0.6, 'blk' => 0.4],
            ['pos' => 'C', 'name' => 'Luc Longley', 'pts' => 9.1, 'reb' => 5.1, 'ast' => 1.9, 'stl' => 0.4, 'blk' => 0.8],
        ],
    ],
    [
        'id' => 'lakers',
        'era' => '2000–01',
        'season' => '2000-01 regular season',
        'team' => 'Los Angeles Lakers',
        'short' => 'LAL',
        'record' => '56–26',
        'color' => '#552583',
        'starters' => [
            ['pos' => 'PG', 'name' => 'Derek Fisher', 'pts' => 11.5, 'reb' => 3.0, 'ast' => 4.4, 'stl' => 1.2, 'blk' => 0.1],
            ['pos' => 'SG', 'name' => 'Kobe Bryant', 'pts' => 28.5, 'reb' => 5.9, 'ast' => 5.0, 'stl' => 1.7, 'blk' => 0.6],
            ['pos' => 'SF', 'name' => 'Glen Rice', 'pts' => 12.0, 'reb' => 3.4, 'ast' => 1.6, 'stl' => 0.4, 'blk' => 0.1],
            ['pos' => 'PF', 'name' => 'Horace Grant', 'pts' => 8.5, 'reb' => 7.1, 'ast' => 1.6, 'stl' => 0.7, 'blk' => 0.8],
            ['pos' => 'C', 'name' => 'Shaquille O’Neal', 'pts' => 28.7, 'reb' => 12.7, 'ast' => 3.7, 'stl' => 0.6, 'blk' => 2.8],
        ],
    ],
    [
        'id' => 'warriors',
        'era' => '2015–16',
        'season' => '2015-16 regular season',
        'team' => 'Golden State Warriors',
        'short' => 'GSW',
        'record' => '73–9',
        'color' => '#1d428a',
        'starters' => [
            ['pos' => 'PG', 'name' => 'Stephen Curry', 'pts' => 30.1, 'reb' => 5.4, 'ast' => 6.7, 'stl' => 2.1, 'blk' => 0.2],
            ['pos' => 'SG', 'name' => 'Klay Thompson', 'pts' => 22.1, 'reb' => 3.8, 'ast' => 2.1, 'stl' => 0.8, 'blk' => 0.6],
            ['pos' => 'SF', 'name' => 'Harrison Barnes', 'pts' => 11.7, 'reb' => 4.9, 'ast' => 1.8, 'stl' => 0.6, 'blk' => 0.2],
            ['pos' => 'PF', 'name' => 'Draymond Green', 'pts' => 14.0, 'reb' => 9.5, 'ast' => 7.4, 'stl' => 1.5, 'blk' => 1.4],
            ['pos' => 'C', 'name' => 'Andrew Bogut', 'pts' => 5.4, 'reb' => 7.0, 'ast' => 2.3, 'stl' => 0.5, 'blk' => 1.6],
        ],
    ],
    [
        'id' => 'nuggets',
        'era' => '2022–23',
        'season' => '2022-23 regular season',
        'team' => 'Denver Nuggets',
        'short' => 'DEN',
        'record' => '53–29',
        'color' => '#0e2240',
        'starters' => [
            ['pos' => 'PG', 'name' => 'Jamal Murray', 'pts' => 20.0, 'reb' => 4.0, 'ast' => 6.2, 'stl' => 1.0, 'blk' => 0.2],
            ['pos' => 'SG', 'name' => 'Kentavious Caldwell-Pope', 'pts' => 10.8, 'reb' => 2.7, 'ast' => 2.4, 'stl' => 1.5, 'blk' => 0.5],
            ['pos' => 'SF', 'name' => 'Michael Porter Jr.', 'pts' => 17.4, 'reb' => 5.5, 'ast' => 1.0, 'stl' => 0.6, 'blk' => 0.5],
            ['pos' => 'PF', 'name' => 'Aaron Gordon', 'pts' => 16.3, 'reb' => 6.6, 'ast' => 3.0, 'stl' => 0.8, 'blk' => 0.8],
            ['pos' => 'C', 'name' => 'Nikola Jokić', 'pts' => 24.5, 'reb' => 11.8, 'ast' => 9.8, 'stl' => 1.3, 'blk' => 0.7],
        ],
    ],
];

// Convert the PHP data to safely escaped JSON so the browser-side jQuery can use the same team records.
$teamsJson = json_encode($teams, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
?>
<!doctype html>
<html lang="en">
<head>
    <!-- Document metadata describes the page to browsers, search previews, and mobile devices. -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f3f6fa">
    <meta name="description" content="Explore five iconic NBA starting fives and compare per-game stats across eras.">
    <title>NBA Era Tracker | Teams across history</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="NBA.css">
</head>
<body>
    <!-- Site header: the brand returns to the homepage and the links jump to page sections. -->
    <header class="site-header">
        <div class="header-inner">
            <a class="brand" href="#" aria-label="NBA Era Tracker home">
                <span class="brand-mark" aria-hidden="true">NBA</span>
                <span>NBA Era Tracker</span>
            </a>
            <nav class="nav-links" aria-label="Main navigation">
                <a href="#home">Home</a>
                <a href="#teams">Teams</a>
                <a href="#leaders">Era leaders</a>
                <a href="#how-it-works">How it works</a>
            </nav>
        </div>
    </header>

    <main>
        <!-- Homepage hero: explains the project and offers direct links to its main destinations. -->
        <section class="hero" id="home" aria-labelledby="page-title">
            <div>
                <p class="eyebrow"><span class="eyebrow-dot" aria-hidden="true"></span>Basketball data <span aria-hidden="true">/</span> Your guide to NBA history</p>
                <h1 id="page-title">NBA Era Stats</h1>
                <p class="hero-copy">Explore legendary starting fives, compare players across eras, and learn how the numbers tell the story of the game.</p>
                <div class="hero-actions">
                    <a class="hero-action hero-action-primary" href="#teams">Explore the teams <span aria-hidden="true">&nbsp;→</span></a>
                    <a class="hero-action" href="#leaders">See era leaders</a>
                </div>
            </div>
            <div class="hero-note"><strong>5</strong> featured teams <span aria-hidden="true">·</span> historical + current</div>
        </section>

        <!-- These three cards mirror the site's sitemap and link to their matching sections below. -->
        <section class="home-paths" aria-label="Explore the site">
            <a class="path-card" href="#teams">
                <span class="path-number">01 / TEAM EXPLORER</span>
                <h2>Browse the teams</h2>
                <p>Pick a season and explore a featured starting five.</p>
                <span class="path-link">Choose a team <span aria-hidden="true">→</span></span>
            </a>
            <a class="path-card" href="#leaders">
                <span class="path-number">02 / COMPARISON</span>
                <h2>Find era leaders</h2>
                <p>See who leads the selected starters in each stat.</p>
                <span class="path-link">Compare the stats <span aria-hidden="true">→</span></span>
            </a>
            <a class="path-card" href="#how-it-works">
                <span class="path-number">03 / BEGINNER CODERS</span>
                <h2>Learn how it works</h2>
                <p>Follow how seasons, stats, and rankings fit together.</p>
                <span class="path-link">See the walkthrough <span aria-hidden="true">→</span></span>
            </a>
        </section>

        <!-- PHP repeats one accessible team button for each record in the featured-team array. -->
        <section id="teams" aria-labelledby="team-picker-title">
            <div class="section-heading">
                <h2 id="team-picker-title">Start with a featured team</h2>
                <p>Pick an era to explore its starters and stats</p>
            </div>
            <div class="team-picker" role="group" aria-label="Featured NBA teams">
                <?php foreach ($teams as $index => $team): ?>
                    <button class="team-choice" type="button" data-team="<?= htmlspecialchars($team['id'], ENT_QUOTES, 'UTF-8') ?>" aria-pressed="<?= $index === 1 ? 'true' : 'false' ?>">
                        <span class="team-era"><?= htmlspecialchars($team['era'], ENT_QUOTES, 'UTF-8') ?></span>
                        <span class="team-name"><?= htmlspecialchars($team['team'], ENT_QUOTES, 'UTF-8') ?></span>
                    </button>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- jQuery fills the roster and leader panel from the selected team and stat. -->
        <section class="dashboard" aria-label="Selected team statistics and era leader">
            <article class="card roster-card" aria-labelledby="roster-heading">
                <div class="team-summary">
                    <div class="team-initials" id="team-initials" aria-hidden="true">CHI</div>
                    <div>
                        <h2 id="selected-team-name">Chicago Bulls</h2>
                        <p id="selected-season">1995-96 regular season</p>
                    </div>
                    <span class="record-pill" id="team-record">72–10 record</span>
                </div>
                <div class="roster-title-row">
                    <h3 id="roster-heading">Starting five</h3>
                    <span>Per-game averages</span>
                </div>
                <div class="table-wrap">
                    <table class="stats-table">
                        <thead>
                            <tr>
                                <th scope="col">POS</th>
                                <th scope="col">PLAYER</th>
                                <th scope="col" data-column="pts">PTS</th>
                                <th scope="col" data-column="reb">REB</th>
                                <th scope="col" data-column="ast">AST</th>
                                <th scope="col" data-column="stl">STL</th>
                                <th scope="col" data-column="blk">BLK</th>
                            </tr>
                        </thead>
                        <!-- This default roster keeps the page readable before JavaScript initializes. -->
                        <tbody id="roster-body">
                            <tr><td class="position">PG</td><td class="player-name">Ron Harper</td><td>7.4</td><td>2.7</td><td>2.6</td><td>1.3</td><td>0.4</td></tr>
                            <tr><td class="position">SG</td><td class="player-name">Michael Jordan</td><td>30.4</td><td>6.6</td><td>4.3</td><td>2.2</td><td>0.5</td></tr>
                            <tr><td class="position">SF</td><td class="player-name">Scottie Pippen</td><td>19.4</td><td>6.4</td><td>5.9</td><td>1.7</td><td>0.7</td></tr>
                            <tr><td class="position">PF</td><td class="player-name">Dennis Rodman</td><td>5.5</td><td>14.9</td><td>2.5</td><td>0.6</td><td>0.4</td></tr>
                            <tr><td class="position">C</td><td class="player-name">Luc Longley</td><td>9.1</td><td>5.1</td><td>1.9</td><td>0.4</td><td>0.8</td></tr>
                        </tbody>
                    </table>
                </div>
                <p class="table-note">PTS = points · REB = rebounds · AST = assists · STL = steals · BLK = blocks</p>
            </article>

            <!-- Stat buttons let visitors rank the selected starting five by one category at a time. -->
            <aside class="card leader-card" id="leaders" aria-labelledby="leader-heading">
                <p class="leader-label">Featured five leader</p>
                <h2 id="leader-heading">Era leaders</h2>
                <p class="leader-season" id="leader-season">NBA regular season · 1995-96</p>
                <div class="stat-switcher" role="group" aria-label="Choose a stat for the leader">
                    <button class="stat-button" type="button" data-stat="pts" aria-pressed="true" aria-label="Points">PTS</button>
                    <button class="stat-button" type="button" data-stat="reb" aria-pressed="false" aria-label="Rebounds">REB</button>
                    <button class="stat-button" type="button" data-stat="ast" aria-pressed="false" aria-label="Assists">AST</button>
                    <button class="stat-button" type="button" data-stat="stl" aria-pressed="false" aria-label="Steals">STL</button>
                    <button class="stat-button" type="button" data-stat="blk" aria-pressed="false" aria-label="Blocks">BLK</button>
                </div>
                <div class="leader-result" aria-live="polite">
                    <div>
                        <small id="leader-stat-label">Top scorer</small>
                        <strong id="leader-player">Michael Jordan</strong>
                        <span class="leader-team" id="leader-team">Chicago Bulls · SG</span>
                    </div>
                    <div class="leader-value"><span id="leader-number">30.4</span><span id="leader-unit">PTS</span></div>
                </div>
                <p class="leader-explainer"><strong>How this leader is chosen</strong><br>Ranks the five featured starters for the selected stat. Switch teams or stats to compare eras.</p>
                <div class="scope-note"><span class="scope-icon" aria-hidden="true">i</span><span>Scope: featured starting five, not every player in the league.</span></div>
            </aside>
        </section>

        <!-- A short walkthrough explains the data flow for visitors new to the project. -->
        <section class="how-section" id="how-it-works" aria-labelledby="how-heading">
            <div class="how-heading">
                <h2 id="how-heading">How it works</h2>
                <a href="#team-picker-title">Explore the stats above ↑</a>
            </div>
            <div class="how-grid">
                <article class="how-card">
                    <span class="step-number">01</span>
                    <div><h3>Load the team</h3><p>Selecting a team loads its season, logo initials, record, and five starters.</p></div>
                </article>
                <article class="how-card">
                    <span class="step-number">02</span>
                    <div><h3>Read the stats</h3><p>The table shows each starter’s regular-season averages per game.</p></div>
                </article>
                <article class="how-card">
                    <span class="step-number">03</span>
                    <div><h3>Rank the five</h3><p>Choose a stat to find the featured starter with the highest average.</p></div>
                </article>
            </div>
        </section>
    </main>

    <!-- Footer clarifies the scope and units used by the displayed averages. -->
    <footer class="site-footer">
        <div class="footer-inner">
            <span>NBA Era Tracker <span aria-hidden="true">·</span> A basketball stats learning project</span>
            <span>Player averages shown per game for the regular season</span>
        </div>
    </footer>

    <!-- Load jQuery before the custom script so its selectors and event handlers are available. -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <!-- jQuery reads the PHP team data, updates the interface, and handles team/stat selections. -->
    <script>
        $(function () { // Wait until the page markup is ready before attaching jQuery behavior.
            const teams = <?= $teamsJson ?>; // Read the PHP team data that was safely encoded as JavaScript data.
            const statNames = { pts: "Points", reb: "Rebounds", ast: "Assists", stl: "Steals", blk: "Blocks" }; // Give each stat code a reader-friendly name.
            const statUnits = { pts: "PTS", reb: "REB", ast: "AST", stl: "STL", blk: "BLK" }; // Store the short label shown beside the leader's number.
            let selectedTeam = teams.find(function (team) { return team.id === "bulls"; }); // Start with the Chicago Bulls shown in the initial page markup.
            let selectedStat = "pts"; // Start the leader comparison with points per game.

            function renderTeam() { // Refresh every team-specific part of the page after a team is selected.
                const team = selectedTeam; // Keep the selected team in a short local variable while rendering.
                $("#team-initials").text(team.short).css("--team-color", team.color); // Update the team initials and matching accent color.
                $("#selected-team-name").text(team.team); // Show the selected team's full name above its roster.
                $("#selected-season").text(team.season); // Show which regular season the roster represents.
                $("#team-record").text(team.record + " record"); // Update the team's season win-loss record.
                $("#leader-season").text("NBA regular season · " + team.era.replace("–", "-")); // Keep the leader card's season in sync with the team.
                $("#roster-body").empty(); // Remove the previous team's rows before adding the new starters.
                team.starters.forEach(function (player) { // Create one table row for each of the five featured starters.
                    const row = $("<tr>"); // Make a new table row without inserting player text as HTML.
                    row.append($("<td>").addClass("position").text(player.pos)); // Add the player's position in the first column.
                    row.append($("<td>").addClass("player-name").text(player.name)); // Add the player's name safely in the second column.
                    ["pts", "reb", "ast", "stl", "blk"].forEach(function (stat) { // Add each per-game stat in the table's displayed order.
                        const cell = $("<td>").text(player[stat].toFixed(1)); // Format the selected player's stat to one decimal place.
                        if (stat === selectedStat) { cell.addClass("stat-highlight"); } // Highlight the table column currently used for ranking.
                        row.append(cell); // Add the formatted stat cell to this player's row.
                    }); // Finish adding all five stat cells to this player's row.
                    $("#roster-body").append(row); // Place the complete player row into the roster table.
                }); // Finish rendering all five starters for this team.
                $("[data-team]").attr("aria-pressed", "false"); // Mark every team choice as unselected before updating the active one.
                $('[data-team="' + team.id + '"]').attr("aria-pressed", "true"); // Expose the selected team choice visually and to assistive technology.
                renderLeader(); // Recalculate the featured leader for this team and the currently selected stat.
            } // Finish the team-rendering function.

            function renderLeader() { // Find and display the starter with the highest value for the chosen stat.
                const leader = teamLeader(); // Get the current team's top starter for the selected stat.
                $("#leader-stat-label").text("Top " + statNames[selectedStat].toLowerCase()); // Explain which category the leader currently tops.
                $("#leader-player").text(leader.name); // Show the leading player's name.
                $("#leader-team").text(selectedTeam.team + " · " + leader.pos); // Add the team and playing position for context.
                $("#leader-number").text(leader[selectedStat].toFixed(1)); // Show the leader's per-game average to one decimal place.
                $("#leader-unit").text(statUnits[selectedStat]); // Match the number's unit to the active statistic.
                $("[data-column]").removeClass("stat-highlight"); // Clear the previous highlight from the table's stat headings.
                $('[data-column="' + selectedStat + '"]').addClass("stat-highlight"); // Highlight the heading for the currently ranked stat.
                $("#roster-body tr").each(function () { // Check each roster row so only the active stat column is emphasized.
                    $(this).children("td").removeClass("stat-highlight").eq(["pts", "reb", "ast", "stl", "blk"].indexOf(selectedStat) + 2).addClass("stat-highlight"); // Remove old cell emphasis, then highlight this row's selected-stat value.
                }); // Finish updating the emphasized stat cells in the roster.
            } // Finish the leader-rendering function.

            function teamLeader() { // Return the starter with the largest value in the selected stat.
                return selectedTeam.starters.reduce(function (currentLeader, player) { // Compare each starter against the best found so far.
                    return player[selectedStat] > currentLeader[selectedStat] ? player : currentLeader; // Keep whichever starter has the higher selected-stat average.
                }); // Return the highest-ranked starter after checking all five.
            } // Finish the function that finds the team leader.

            $("[data-team]").on("click", function () { // Listen for clicks on any of the five team selection buttons.
                const teamId = $(this).data("team"); // Read the clicked button's team identifier.
                selectedTeam = teams.find(function (team) { return team.id === teamId; }); // Look up that team's data from the PHP-provided list.
                renderTeam(); // Update the roster, selected button, season label, and leader display.
            }); // Finish registering the team-selection click handler.

            $("[data-stat]").on("click", function () { // Listen for clicks on the points, rebounds, assists, steals, and blocks controls.
                selectedStat = $(this).data("stat"); // Save the stat represented by the clicked control.
                $("[data-stat]").attr("aria-pressed", "false"); // Mark all stat controls as inactive before selecting the new one.
                $(this).attr("aria-pressed", "true"); // Mark the clicked stat control active for visual and assistive feedback.
                renderLeader(); // Re-rank the currently selected team's starters using the newly chosen stat.
            }); // Finish registering the stat-selection click handler.

            renderTeam(); // Initialize the roster and visual stat highlights to match the default selected team.
        }); // Finish the jQuery ready handler after all event listeners and rendering functions are set up.
    </script>
</body>
</html>
