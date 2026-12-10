<?php

namespace App\Http\Controllers;

use App\Traits\UploadFile;
use App\Traits\ApiResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

abstract class Controller
{
    use UploadFile;
    use ApiResponse;
    use AuthorizesRequests;
}
