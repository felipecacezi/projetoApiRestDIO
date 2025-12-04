<?php

namespace App\Http\Controllers;

abstract class Controller
{
    abstract public function index(\Illuminate\Http\Request $request);
    abstract public function create(\Illuminate\Http\Request $request);
    abstract public function update(\Illuminate\Http\Request $request, $id);
    abstract public function delete($id);
}
