<?php

use MyApp\BasePageController;
use MyApp\Feedback;
use MyApp\ErrorHandler;

/**
 * FeedbackController Class
 *
 * Represents the controller for the feedback-related functionality.
 */
class FeedbackController extends BasePageController
{
    public function __construct()
    {
        parent::__construct();

        //check if user is logged in
        $user = $_SESSION['user'] ?? null;
        if (!$user) {
            ErrorHandler::addError("Je moet ingelogd zijn om deze pagina te bekijken.");
            header("location: /login");
            exit;
        }

        // Handle feedback submission
        if (isset($_POST['feedback'])) {
            Feedback::createNew($_POST['feedback'], $user->id);
            ErrorHandler::addSuccess("Je feedback is toegevoegd.");
            header("location: /feedback");
            exit;
        }
    }
  
    //display this pages content
    public function get_content()
    {
        return $this->view('pages/feedback/feedback', [
            'feedback' => (($_SESSION['user']->role == 5) ? Feedback::GetFeedback() : Feedback::getFeedbackByUserId($_SESSION['user']->id)),
        ]);
    }

    public function get_title(): string
    {
        return "Feedback";
    }
}