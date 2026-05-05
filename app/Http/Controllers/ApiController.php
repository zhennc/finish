<?php

namespace App\Http\Controllers;

use App\Http\Resources\ApiResource;
use App\Models\kades;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    public function index()
    {
        $kades = kades::all();
        return new ApiResource(true, 'Data Kepala Daerah', $kades);
    }

    public function show($id)
    {
        $kades = kades::find($id);
        return new ApiResource(true, 'Detail Data Kepala Daerah', $kades);
    }

    public function store(Request $request)
    {
        $image = $request->image->getClientOriginalName();
        $request->image->move(public_path('image'), $image);

        $kades = kades::create(array_merge($request->all(), ['image' => $image]));
        return new ApiResource(true, 'Add Data Kepala Daerah', $kades);
    }

    public function update($id, Request $request)
    {
        $kades = kades::find($id);

        $image = $request->image->getClientOriginalName();
        $request->image->move(public_path('image'), $image);

        $kades->update(array_merge($request->all(), ['image' => $image]));
        return new ApiResource(true, 'Update Data Kepala Daerah', $kades);
    }

    public function destroy($id)
    {
        $kades = kades::find($id)->delete();
        return new ApiResource(true, 'Delete Data Kepala Daerah', $kades);

    }
}
