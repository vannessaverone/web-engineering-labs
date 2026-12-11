<?php
/**
 * LAB TEST 2: MVC + Database
 * LabTest2_BI23110283
 * Student Name: Vannessa Verone Laurentius
 * Matric No: BI23110283
 * * AI Declaration: 
 * I used AI tools to assist in refactoring the code into MVC architecture
 * and troubleshooting database connections.
 */

// Include the Controller
require_once 'controllers/RegisterController.php';

// Instantiate the Controller
$controller = new RegisterController();

// Get the action from URL, default to 'index'
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

// Route the request
switch ($action) {
    case 'register':
        $controller->register();
        break;
    case 'list':
        $controller->list();
        break;
    default:
        $controller->index();
        break;
}
?>