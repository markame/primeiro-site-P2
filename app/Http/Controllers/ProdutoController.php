<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProdutoController extends Controller
{

    public function create()
    {
        return view('produto.create');
    }
    public function store(Request $request) {
        dd($request->all());
    }
}
