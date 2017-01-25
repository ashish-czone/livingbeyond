<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 20/1/17
 * Time: 4:35 PM
 */

namespace Spackage\Test;

use App\Http\Controllers\Controller;
use Carbon\Carbon;

class TestController extends Controller
{

    public function index()
    {
        echo "Hello, Welcome to test package";
    }
}