<?php
session_start();
require_once 'classes/Game.php';

// Only process if it's a POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    
    // 1. Load the current game state from the session
    $game = Game::load();

    // 2. Determine which action to take
    switch ($_POST['action']) {
        case 'roll':
            // Execute the main game loop logic
            $game->playTurn();
            break;
            
        case 'reset':
            // Clear session to restart
            session_destroy();
            break;
            
        // Future expansion:
        // case 'use_item':
        //     $game->player->useItem($_POST['item_name']);
        //     break;
    }

    // 3. Save the updated state back to the session
    // This ensures the changes persist when we redirect
    $game->save();
}

// 4. Redirect back to the main interface
header("Location: index.php");
exit;
?>