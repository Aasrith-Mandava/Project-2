<?php

class Board {
    private $totalTiles;
    private $difficulty;
    private $specialTiles = []; // Stores Snakes (Creatures) and Ladders (Artifacts)
    private $environment; // Forest, Dungeon, etc.

    public function __construct($totalTiles = 100, $difficulty = 'normal', $environment = 'Forest') {
        $this->totalTiles = $totalTiles;
        $this->difficulty = $difficulty;
        $this->environment = $environment;
        $this->generateBoard();
    }

    /**
     * Generates the board layout based on difficulty.
     */
    private function generateBoard() {
        // Define settings based on difficulty
        switch ($this->difficulty) {
            case 'hard':
                $creatureCount = 10; // Snakes
                $artifactCount = 3;  // Ladders
                break;
            case 'easy':
                $creatureCount = 3;
                $artifactCount = 8;
                break;
            case 'normal':
            default:
                $creatureCount = 6;
                $artifactCount = 6;
                break;
        }

        // Generate Creatures (Snakes - Move Backwards)
        $this->placeSpecialTiles($creatureCount, 'creature');

        // Generate Artifacts (Ladders - Move Forwards)
        $this->placeSpecialTiles($artifactCount, 'artifact');
    }

    /**
     * Randomly places special tiles ensuring no overlaps or loops.
     */
    private function placeSpecialTiles($count, $type) {
        for ($i = 0; $i < $count; $i++) {
            do {
                // Random Start and End points
                $start = mt_rand(2, $this->totalTiles - 1); // Don't touch start(1) or end(100)
                
                if ($type === 'creature') {
                    // Creatures pull you down (Start > End)
                    $end = mt_rand(1, $start - 1);
                } else {
                    // Artifacts boost you up (Start < End)
                    $end = mt_rand($start + 1, $this->totalTiles - 1);
                }

                // Validation: Ensure this tile isn't already special and start != end
            } while (isset($this->specialTiles[$start]) || isset($this->specialTiles[$end]) || $start === $end);

            // Save the mapping
            $this->specialTiles[$start] = [
                'type' => $type,
                'dest' => $end,
                'name' => $this->getFlavorName($type)
            ];
        }
    }

    /**
     * Returns a thematic name based on the environment.
     */
    private function getFlavorName($type) {
        $names = [
            'Forest' => [
                'creature' => ['Goblin Trap', 'Angry Ent', 'Wolf Pack'],
                'artifact' => ['Elven Rope', 'Wind Spirit', 'Hidden Path']
            ],
            'Dungeon' => [
                'creature' => ['Pitfall', 'Skeleton Guard', 'Slime'],
                'artifact' => ['Teleporter', 'Secret Door', 'Grappling Hook']
            ]
        ];

        // Default to Forest if env not found
        $env = $names[$this->environment] ?? $names['Forest'];
        $options = $env[$type];
        return $options[array_rand($options)];
    }

    // --- Getters ---

    public function getSpecialTile($position) {
        return $this->specialTiles[$position] ?? null;
    }

    public function getTotalTiles() {
        return $this->totalTiles;
    }
    
    public function getEnvironment() {
        return $this->environment;
    }
}
?>