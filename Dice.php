<?php

class Dice {
    private $sides;

    public function __construct($sides = 6) {
        $this->sides = $sides;
    }

    /**
     * Rolls the dice.
     * 
     * @param int $modifier A value to add/subtract from the roll (e.g., from a potion).
     * @param bool $advantage If true, roll twice and take the higher number.
     * @return array Contains the 'base' roll, the 'modifier', and the 'total'.
     */
    public function roll($modifier = 0, $advantage = false) {
        $roll1 = mt_rand(1, $this->sides);
        
        // Handle Advantage mechanics (RPG style)
        if ($advantage) {
            $roll2 = mt_rand(1, $this->sides);
            $baseRoll = max($roll1, $roll2);
        } else {
            $baseRoll = $roll1;
        }

        // Calculate total ensuring it doesn't go below 1
        $total = $baseRoll + $modifier;
        if ($total < 1) $total = 1;

        return [
            'base' => $baseRoll,
            'modifier' => $modifier,
            'total' => $total,
            'message' => $this->generateFlavorText($baseRoll, $total)
        ];
    }

    /**
     * Generates flavor text based on the roll quality.
     */
    private function generateFlavorText($base, $total) {
        if ($base == $this->sides) {
            return "Critical Success! The gods favor you.";
        } elseif ($base == 1) {
            return "Critical Fail! You stumble...";
        } elseif ($total > $base) {
            return "Your magic aids your movement.";
        }
        return "The die is cast.";
    }
}
?>