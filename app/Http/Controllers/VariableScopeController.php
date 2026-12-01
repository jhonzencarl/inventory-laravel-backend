<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VariableScopeController extends Controller
{
    private $school = "Mindoro State University";

    // LOCAL VARIABLE
    public function localVariable()
    {
        $student = "John";
        $message = "Welcome, $student!";

        return response()->json([
            "student" => $student,
            "message" => $message
        ]);
    }

    // INSTANCE VARIABLE
    public function globalVariable()
    {
        return response()->json([
            "school" => $this->school
        ]);
    }

    // WELCOME MESSAGE
    public function welcome()
    {
        return response()->json([
            "message" => "Welcome to " . $this->school
        ]);
    }

    // FUNCTION PARAMETER
    public function greet($name)
    {
        return response()->json([
            "message" => "Hello, $name!"
        ]);
    }
}