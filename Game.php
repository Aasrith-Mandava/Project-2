<?php
require_once 'Dice.php';
require_once 'Board.php';
require_once 'Player.php';

class Game {
    public $player;
    public $board;
    public $dice;
    public $logs = []; // Stores turn history for the UI
    public $gameOver = false;

    public function __construct($difficulty = 'normal', $playerName = 'Hero') {
        $this->dice = new Dice();
        $this->board = new Board(100, $difficulty, 'Forest'); // Default to Forest
        $this->player = new Player($playerName);
        $this->log("Welcome to the Labyrinth of Legends, {$playerName}!");
    }

    /**
     * The Main Game Loop: Executes one turn.
     */
    public function playTurn() {
        if ($this->gameOver) return;

        // 1. Roll Dice
        $rollResult = $this->dice->roll();
        $steps = $rollResult['total'];
        $this->log("You rolled a {$rollResult['base']}. {$rollResult['message']}");

        // 2. Move Player
        $oldPos = $this->player->getPosition();
        $newPos = $this->player->move($steps, $this->board->getTotalTiles());
        $this->log("Moved from tile $oldPos to $newPos.");

        // 3. Check Board Interactions (Snakes/Ladders)
        $this->checkTileInteraction($newPos);

        // 4. Random Event (Weather/Cards) - 20% chance
        if (mt_rand(1, 100) <= 20) {
            $this->triggerRandomEvent();
        }

        // 5. Check Win Condition
        if ($this->player->getPosition() >= $this->board->getTotalTiles()) {
            $this->gameOver = true;
            $this->log("<strong>VICTORY!</strong> You have conquered the Labyrinth!");
        }

        // 6. Grant XP for surviving a turn
        $this->player->gainXp(10);
    }

    /**
     * Checks if the current tile has a Creature or Artifact.
     */
    private function checkTileInteraction($currentPos) {
        $special = $this->board->getSpecialTile($currentPos);

        if ($special) {
            $dest = $special['dest'];
            $name = $special['name'];
            $type = $special['type'];

            if ($type == 'creature') {
                $this->log("<span style='color:red'>Oh no! You encountered a <strong>$name</strong>!</span>");
                $this->log("You are dragged back to tile $dest.");
            } else {
                $this->log("<span style='color:green'>Lucky! You found a <strong>$name</strong>!</span>");
                $this->log("You are boosted to tile $dest.");
            }

            // Update player position
            $this->player->setPosition($dest);
        }
    }

    /**
     * Handles "Weather & Event Cards".
     */
    private function triggerRandomEvent() {
        $events = [
            "Sudden Storm" => "Heavy rain slows you down next turn.",
            "Found Treasure" => "You found a Potion!",
            "Merchant" => "A wandering merchant offers you a trade."
        ];
        
        $eventName = array_rand($events);
        $eventDesc = $events[$eventName];

        $this->log("<em>Event Card Drawn: <strong>$eventName</strong> - $eventDesc</em>");

        // Logic for specific events
        if ($eventName == "Found Treasure") {
            $this->player->addItem("Mystery Potion");
        }
    }

    /**
     * Helper to add messages to the game log.
     */
    public function log($message) {
        // Keep only the last 5 logs to keep UI clean
        array_unshift($this->logs, $message);
        if (count($this->logs) > 5) {
            array_pop($this->logs);
        }
    }
    
    /**
     * Static method to handle Session restoration.
     */
    public static function load() {
        if (isset($_SESSION['game_state'])) {
            return unserialize($_SESSION['game_state']);
        }
        return new Game();
    }

    public function save() {
        $_SESSION['game_state'] = serialize($this);
    }
}
?>