<?php
session_start();
require_once 'classes/Game.php';

// Load existing game or start a new one
$game = Game::load();

// Handle Reset via URL parameter for easy testing
if (isset($_GET['reset'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mythical Quest: Labyrinth of Legends</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="game-container">
    <!-- LEFT COLUMN: THE BOARD -->
    <div class="board-section">
        <h1>Mythical Quest</h1>
        <div class="board">
            <?php
            // Render 100 tiles in a 10x10 grid
            // We need to handle the "Snaking" pattern of standard boards
            // Row 1 (Top): 100 -> 91
            // Row 2: 81 -> 90
            // ...
            
            for ($row = 9; $row >= 0; $row--) {
                $start = $row * 10 + 1;
                $end = $start + 9;
                
                // Create array of numbers for this row
                $tiles = range($start, $end);
                
                // Reverse even rows (0-indexed) to create snake pattern
                // Actually, standard board: Bottom row (0) is 1->10 (Left to Right)
                // Next row (1) is 20->11 (Right to Left)
                // To render from Top (Row 9) down to Bottom (Row 0):
                
                if ($row % 2 != 0) {
                    $tiles = array_reverse($tiles);
                }

                foreach ($tiles as $tileNum) {
                    $classes = ['tile'];
                    $content = "<span class='tile-number'>$tileNum</span>";

                    // Check for Player
                    if ($game->player->getPosition() == $tileNum) {
                        $classes[] = 'active-player';
                        $content .= "<div class='player-token'>🧙</div>";
                    }

                    // Check for Special Tiles (Snakes/Ladders)
                    $special = $game->board->getSpecialTile($tileNum);
                    if ($special) {
                        if ($special['type'] == 'creature') {
                            $classes[] = 'danger';
                            $content .= "<div class='marker'>😈 <small>To {$special['dest']}</small></div>";
                        } else {
                            $classes[] = 'buff';
                            $content .= "<div class='marker'>✨ <small>To {$special['dest']}</small></div>";
                        }
                    }

                    echo "<div class='" . implode(' ', $classes) . "'>$content</div>";
                }
            }
            ?>
        </div>
    </div>

    <!-- RIGHT COLUMN: HUD & CONTROLS -->
    <div class="hud-section">
        
        <!-- Status Panel -->
        <div class="panel status-panel">
            <h2><?php echo $game->player->getName(); ?></h2>
            <p><strong>Level:</strong> <?php echo $game->player->getLevel(); ?></p>
            <p><strong>XP:</strong> <?php echo $game->player->getXp(); ?></p>
            <p><strong>Position:</strong> Tile <?php echo $game->player->getPosition(); ?></p>
        </div>

        <!-- Controls -->
        <div class="panel controls-panel">
            <?php if (!$game->gameOver): ?>
                <form action="action.php" method="POST">
                    <button type="submit" name="action" value="roll" class="btn-roll">🎲 Roll Dice</button>
                </form>
            <?php else: ?>
                <div class="game-over">
                    <h3>Game Over!</h3>
                    <a href="index.php?reset=1" class="btn-reset">Play Again</a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Game Log -->
        <div class="panel log-panel">
            <h3>Adventure Log</h3>
            <ul>
                <?php foreach ($game->logs as $log): ?>
                    <li><?php echo $log; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <!-- Inventory -->
        <div class="panel inventory-panel">
            <h3>Inventory</h3>
            <?php if (empty($game->player->getInventory())): ?>
                <p>Your bag is empty.</p>
            <?php else: ?>
                <ul>
                    <?php foreach ($game->player->getInventory() as $item): ?>
                        <li>🎒 <?php echo $item; ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

        <div class="debug">
            <a href="index.php?reset=1" style="color: #666; font-size: 0.8em;">Reset Game</a>
        </div>
    </div>
</div>

</body>
</html>