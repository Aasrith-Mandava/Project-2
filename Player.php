<?php

class Player {
    private $name;
    private $position;
    private $inventory = [];
    private $xp;
    private $level;
    private $completedQuests = [];

    public function __construct($name = "Adventurer") {
        $this->name = $name;
        $this->position = 1; // Start at tile 1
        $this->xp = 0;
        $this->level = 1;
        
        // Starter item
        $this->addItem("Potion of Minor Speed");
    }

    /**
     * Moves the player.
     * @param int $steps Number of tiles to move.
     * @param int $boardMax The maximum tile number (usually 100).
     * @return int The new position.
     */
    public function move($steps, $boardMax) {
        $this->position += $steps;
        
        // Win condition check (exact roll usually required, or just >=)
        // Here we cap it at max.
        if ($this->position > $boardMax) {
            $this->position = $boardMax;
        }
        
        return $this->position;
    }

    /**
     * Force sets position (used for Snakes/Ladders or Teleportation).
     */
    public function setPosition($newPos) {
        $this->position = $newPos;
    }

    // --- Inventory System ---

    public function addItem($item) {
        $this->inventory[] = $item;
    }

    public function hasItem($itemName) {
        return in_array($itemName, $this->inventory);
    }

    public function useItem($itemName) {
        $key = array_search($itemName, $this->inventory);
        if ($key !== false) {
            unset($this->inventory[$key]);
            // Re-index array to prevent gaps
            $this->inventory = array_values($this->inventory);
            return true;
        }
        return false;
    }

    // --- Progression System ---

    public function gainXp($amount) {
        $this->xp += $amount;
        $this->checkLevelUp();
    }

    private function checkLevelUp() {
        // Simple formula: Level up every 100 XP
        $calculatedLevel = floor($this->xp / 100) + 1;
        
        if ($calculatedLevel > $this->level) {
            $this->level = $calculatedLevel;
            // Reward for leveling up
            $this->addItem("Lucky Charm"); // Grants rerolls or bonuses
            return true; // Leveled up
        }
        return false;
    }

    // --- Getters ---

    public function getPosition() { return $this->position; }
    public function getName() { return $this->name; }
    public function getInventory() { return $this->inventory; }
    public function getLevel() { return $this->level; }
    public function getXp() { return $this->xp; }
}
?>