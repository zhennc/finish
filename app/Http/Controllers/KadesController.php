<?php

namespace App\Http\Controllers;

use App\Models\jabatan;
use App\Models\kades;
use App\Models\User;
use App\Models\wilayah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KadesController extends Controller
{
    function login()
    {
        return view('auth.login');
    }

    function loginr(Request $request)
    {
        $credential = [
            'email' => $request->email,
            'password' => $request->password,
        ];

        if (Auth::attempt($credential)) {
            return redirect('kades');
        } else {
            return redirect('login');
        }
    }

    function regis()
    {
        return view('auth.regis');
    }

    function regisr(Request $request)
    {
        User::create($request->all());
        return redirect('login');
    }

    function index()
    {
        $kades = kades::simplePaginate(5);

        if (request()->has('search')) {
            $key = request('search');
            $kades = kades::where('name', 'like', "%{%key}%")->simplePaginate(5);
        }

        return view('index', compact('kades'));
    }

    function edit($id)
    {
        $kades = kades::find($id);

        return view('create', [
            'kades' => $kades,
            'jabatan' => jabatan::all(),
            'wilayah' => wilayah::all(),
            'user' => User::all(),
        ]);
    }

    function create()
    {

        return view('create', [
            'jabatan' => jabatan::all(),
            'wilayah' => wilayah::all(),
            'user' => User::all(),
        ]);
    }

    function store(Request $request)
    {
        $image = $request->image->getClientOriginalName();
        $request->image->move(public_path('image'), $image);

        $kades = kades::create(array_merge($request->all(), ['image' => $image]));
        return redirect('kades');
    }

    function update($id, Request $request)
    {
        $kades = kades::find($id);

        $image = $request->image->getClientOriginalName();
        $request->image->move(public_path('image'), $image);

        $kades->update(array_merge($request->all(), ['image' => $image]));
        return redirect('kades');
    }

    function destroy($id)
    {
        $kades = kades::find($id)->delete();
        return redirect('kades');
    }
}
