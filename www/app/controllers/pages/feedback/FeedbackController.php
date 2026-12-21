<?php

use MyApp\BasePageController;
use MyApp\Feedback;

/**
 * FeedbackController Class
 *
 * Represents the controller for the feedback-related functionality.
 */
class FeedbackController extends BasePageController
{
    public function __construct()
    {
        if (isset($_POST['feedback'])) {
            Feedback::createNew($_POST['feedback']);
            header("location: /feedback");
            exit;
        }
    }
  
    //display this pages content
    public function get_content()
    {
        return $this->view('pages/feedback/feedback', [
            'feedback' => Feedback::getFeedback(),
        ]);
    }

    public function get_title(): string
    {
        return "Feedback";
    }
}