<?php

use MyApp\BasePageController;
use MyApp\Feedback;
use MyApp\ErrorHandler;

/**
 * FeedbackController Class
 *
 * Represents the controller for the feedback-related functionality.
 * This page shows the user the feedback it gave and lets the user give more
 */
class FeedbackController extends BasePageController
{
    //construct this controller
    public function __construct()
    {
        parent::__construct();

        //check if user is logged in
        if (!isset($_SESSION['user'])) {
            ErrorHandler::addError("je moet ingelogd zijn om deze pagina te bekijken.");
            header("location: /home");
            exit;
        }

        //Handle various actions based on GET and POST parameters
        // Handle feedback submission
        if (isset($_POST['feedback'])) {
            $feedback = Feedback::createNew($_POST['feedback'], $_SESSION['user']->id);
            if ($feedback == NULL) {
                ErrorHandler::addError("toeveogen van feedback is mislukt");
            } else {
                ErrorHandler::addSuccess("je feedback is toegevoegd.");
            }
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

    //title of this page
    public function get_title(): string
    {
        return "Feedback";
    }
}