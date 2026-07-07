<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests; // gives every controller $this->authorize()

abstract class Controller
{
    use AuthorizesRequests;
}