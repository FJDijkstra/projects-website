<?php

use MyApp\BasePageController;
use MyApp\MemoryData;

/**
 * LeaderboardController Class
 *
 * Represents the controller for the maze-related functionality.
 */
class LeaderboardController extends BasePageController
{
    public function __construct()
    {
        parent::__construct();
    }
    //display this pages content
    public function get_content()
    {
        return $this->view('pages/memory/leaderboard', [
            'all_scores' => MemoryData::getMemoryData(isset($_GET['order']) ? (string) $_GET['order'] : 'highscore'),
            'user_score' => isset($_SESSION['user']) ? MemoryData::getByUserId($_SESSION['user']->id) : NULL,
            'order' => isset($_GET['order']) ? (string) $_GET['order'] : 'highscore'
        ]);
    }

    public function get_title(): string
    {
        return "(Meme)ory";
    }
}