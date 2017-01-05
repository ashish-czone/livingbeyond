<?php

namespace App\Http\Controllers;
use Request;
use Validator;
use Response;


class UnitTestController extends Controller
{

    public function showVue()
    {
        return view('unit_tests.show_vue');
    }


    public function create()
    {
        return view('unit_tests.first_form');
    }

    public function save()
    {
        // set form validation rules
        $request = Request::all();

        $validator = Validator::make($request,
            ['title' => 'required',
            'body'  => 'required'],
            [
            'title.required' => 'Please enter title',
            'body.required'  => 'Please enter body'
            ]
        );
        if ($validator->passes()) {

            $results = ['status' => 'success', 'details' => 'Successfully submit'];
        }
        else
        {
            $results = ['status' => 'error', 'details' => $validator->errors()];

        }


        return Response::json($results);
    }
}
