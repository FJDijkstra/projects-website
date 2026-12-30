<?php

use MyApp\Controller;
use MyApp\Router;

/**
 * App Class
 *
 * The main application class responsible for initializing and running the MVC application.
 */
class App {
    protected $router;

    /**
     * App constructor.
     * Initializes the router and defines application routes.
     */
    public function __construct() {
        $this->initRouter();
    }

    /**
     * Initializes and configures the router.
     */
    protected function initRouter() {
        // Initialize and configure your router
        $this->router = new Router();
        $this->defineRoutes();
    }

    /**
     * Defines application routes. 'path/@controller@index'
     */
    protected function defineRoutes() {
        // Define your application routes
        //home
        $this->router->addRoute('', 'pages/@HomeController@index');
        $this->router->addRoute('home', 'pages/@HomeController@index');
        //maze
        $this->router->addRoute('maze-nav', 'pages/maze/@MazeNavController@index');
        $this->router->addRoute('maze', 'pages/maze/@MazeController@index');
        $this->router->addRoute('maze/leaderboard', 'pages/maze/@LeaderboardController@index');
        //memory
        $this->router->addRoute('memory-nav', 'pages/memory/@MemoryNavController@index');
        $this->router->addRoute('memory', 'pages/memory/@MemoryController@index');
        $this->router->addRoute('memory/leaderboard', 'pages/memory/@LeaderboardController@index');
        //size
        $this->router->addRoute('size', 'pages/size/@SizeController@index');
        //buzzer
        $this->router->addRoute('buzzer/teams', 'pages/buzzer/@TeamsController@index');
        $this->router->addRoute('buzzer/sessions', 'pages/buzzer/@SessionsController@index');
        $this->router->addRoute('buzzer', 'pages/buzzer/@BuzzerController@index');
        $this->router->addRoute('buzzer/admin', 'pages/buzzer/@BuzzerAdminController@index');
        $this->router->addRoute('buzzer/list', 'pages/buzzer/@BuzzListController@index');
        //feedback
        $this->router->addRoute('feedback', 'pages/feedback/@FeedbackController@index');
        //counters
        $this->router->addRoute('counters', 'pages/counter/@CountersController@index');
        $this->router->addRoute('counter', 'pages/counter/@CounterController@index');
        //server
        $this->router->addRoute('server', 'pages/server/@ServerStatusController@index');
        //user
        $this->router->addRoute('login', 'pages/user/@LoginController@index');
        $this->router->addRoute('user', 'pages/user/@UserController@index');
        //admin
        $this->router->addRoute('admin/users', 'pages/admin/@UsersController@index');
        // Add more routes as needed
    }

    /**
     * Runs the application.
     */
    public function run() {
        // Run the application
        $path = trim($_SERVER['REQUEST_URI'], '/');
        $controllerAction = $this->router->route($path);

        if ($controllerAction) {
            list($path, $controllerName, $action) = explode('@', $controllerAction);
            require_once '../app/controllers/' . $path . ucfirst($controllerName) . '.php';

            $controllerClassName = ucfirst($controllerName);
            $controllerInstance = new $controllerClassName();

            $controllerInstance->$action();
        } else {
            // Handle 404 or redirect to a default page
            $this->handle404();
        }
    }

    /**
     * Handles 404 errors.
     */
    protected function handle404() {
        // Handle 404 - You can show a custom 404 page or redirect to a default page
        $controller = new Controller();
        $controller->view('404');
    }
}
