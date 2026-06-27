<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests;
use App\Http\Controllers\Controller;

class MyController extends Controller {
    public function index() {
        return view('index');
    }
    public function create() {
        return view('create');
    }
    public function store(Request $request) {
        return redirect()->route('index');
    }
    public function show($id) {
        return view('show');
    }
    public function edit($id) {
        return view('edit');
    }
    public function update(Request $request, $id) {
        return redirect()->route('index');
    }
    public function destroy($id) {
        return redirect()->route('index');
    }
}