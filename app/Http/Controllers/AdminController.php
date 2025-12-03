<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * Class AdminController
 *
 * Main controller for the Admin Panel.
 * Responsible for handling requests related to the admin dashboard.
 */
class AdminController extends Controller
{
    /**
     * Display the main admin dashboard page.
     *
     * @return \Illuminate\View\View  Returns the admin.index view
     */
    public function index()
    {
        // Render the admin dashboard view
        return view('admin.index');
    }
}
