<?php
namespace Czone\Documents\Controllers;

use App\Http\Controllers\Controller;

class DocumentsController extends Controller
{
    public function index()
    {
        return view('contacts::index');
    }
}