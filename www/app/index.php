<?php

require_once 'core/Controller.php';
require_once 'core/ErrorHandler.php';
require_once 'core/Database.php';
require_once 'core/App.php';
require_once 'core/Router.php';
require_once 'config/Config.php';
require_once 'model/Team.php';
require_once 'model/Buzz.php';
require_once 'model/BuzzerSession.php';
require_once 'model/Feedback.php';
require_once 'model/Counter.php';
require_once 'model/User.php';
require_once 'model/MazeData.php';
require_once 'model/MemoryData.php';
require_once 'controllers/BasePageController.php';
session_start();