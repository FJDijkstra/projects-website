<?php

use MyApp\BasePageController;
use MyApp\MazeData;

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
        return $this->view('pages/maze/leaderboard', [
            'all_scores' => MazeData::getMazeData(isset($_GET['order']) ? (string) $_GET['order'] : 'highscore'),
            'user_score' => isset($_SESSION['user']) ? MazeData::getByUserId($_SESSION['user']->id) : NULL,
            'order' => isset($_GET['order']) ? (string) $_GET['order'] : 'highscore'
        ]);
    }

    public function get_title(): string
    {
        return "Maze";
    }
}