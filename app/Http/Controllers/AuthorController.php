<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function index(){
        $authors = author::all();

        return response()->json([
            "success" => true,
            "message" => "List of Authors",
            "data" => $authors
        ], 200);
    }
}