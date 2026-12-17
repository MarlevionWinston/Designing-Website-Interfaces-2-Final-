$(function () { // Wait until the page markup is ready before attaching jQuery behavior.
    const teams = JSON.parse($("#team-data").text()); // Read and parse the team data safely embedded by PHP as JSON.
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

    $("#team-search").on("input", function () { // Filter the team buttons whenever the visitor edits the search field.
        const query = $(this).val().trim().toLowerCase(); // Normalize spaces and letter case for a forgiving search.
        let visibleCount = 0; // Count how many team buttons match the current search.
        let firstMatch = null; // Keep the first matching team in case the current selection gets filtered out.
        $("[data-team]").each(function () { // Check each team button against its team's name and season.
            const teamId = $(this).data("team"); // Read the identifier attached to the current team button.
            const team = teams.find(function (item) { return item.id === teamId; }); // Look up that team's name and season in the PHP data.
            const searchableText = (team.team + " " + team.era + " " + team.season).toLowerCase(); // Combine searchable fields into one lowercase string.
            const matches = searchableText.indexOf(query) !== -1; // Check whether the normalized search text appears in those fields.
            $(this).prop("hidden", !matches); // Hide buttons that do not match while preserving the grid layout for matches.
            if (matches) { // Track matching buttons and remember the first matching team.
                visibleCount += 1; // Add this matching team to the visible result count.
                if (firstMatch === null) { firstMatch = team; } // Save the first match as a fallback selection.
            } // Finish collecting this button's match result.
        }); // Finish checking every featured team against the search.
        $("#team-search-status").text(visibleCount === 0 ? "No teams found. Try a team name or season." : "Showing " + visibleCount + (visibleCount === 1 ? " team" : " teams")); // Announce the number of matches or suggest how to broaden an empty search.
        const selectedButton = $('[data-team="' + selectedTeam.id + '"]'); // Find the button for the team currently shown in the dashboard.
        if (firstMatch !== null && selectedButton.prop("hidden")) { // Switch teams only when the current selection is no longer visible.
            selectedTeam = firstMatch; // Select the first visible result so the dashboard matches the filtered choices.
            renderTeam(); // Refresh the roster and leader display for the first matching team.
        } // Keep the dashboard selection stable when it is still included in the search results.
    }); // Finish registering the live team-search handler.

    renderTeam(); // Initialize the roster and visual stat highlights to match the default selected team.
}); // Finish the jQuery ready handler after all event listeners and rendering functions are set up.