<?php

namespace App\Http\Controllers;

use App\Models\TbcData;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class HomeController extends Controller
{
    public function pemetaan(){
        if (!auth()->check()) {
        return redirect()->route('login')->with('failed', 'Silakan login kembali.');
    }
        return view("pemetaan");
    }

    public function index(Request $request){
    $sort = $request->input('sort', 'name');
    $order = $request->input('order', 'asc');
    $limit = $request->input('limit', 10);

    $validSorts = ['id', 'name', 'email'];
    if (!in_array($sort, $validSorts)) {
        $sort = 'name';
    }
    if (!in_array($order, ['asc', 'desc'])) {
        $order = 'asc';
    }

    $data = User::orderBy($sort, $order)->paginate($limit);

    return view("index", compact("data"))
        ->with("currentSort", $sort)
        ->with("currentOrder", $order)
        ->with("sortIcon", function($field, $currentSort, $currentOrder) {
            if ($field !== $currentSort) return '';
            return $currentOrder === 'asc' ? '↑' : '↓';
        });
}

    public function create(){
        return view("create");
    }
    public function store(Request $request){
    $validator = Validator::make($request->all(), [
        'email' => 'required|email|unique:users,email',
        'name' => 'required|unique:users,name',
        'password' => 'required',
    ], [
        'email.required' => 'Email wajib diisi.',
        'email.email' => 'Format email tidak valid.',
        'email.unique' => 'Email sudah digunakan.',
        'name.required' => 'Nama wajib diisi.',
        'name.unique' => 'Nama sudah digunakan.',
        'password.required' => 'Password wajib diisi.',
]);
        if($validator->fails()) return redirect()->back()->withInput()->withErrors($validator);

        $data['email'] = $request->email;
        $data['name'] = $request->name;
        $data['password'] = Hash::make($request->password);

        User::create($data);

        return redirect()->route('admin.index');
    }
    public function edit(Request $request,$id){
        $data = User::find($id);

        return view("edit",compact("data"));
    }
    public function update(Request $request,$id){
               $validator = Validator::make($request->all(),[
            'email' => 'required|email',
            'name' => 'required',
            'password' => 'nullable',
        ]);
        if($validator->fails()) return redirect()->back()->withInput()->withErrors($validator);

        $data['email'] = $request->email;
        $data['name'] = $request->name;

        if($request->password){
        $data['password'] = Hash::make($request->password);
        }

        User::whereid($id)->update($data);

        return redirect()->route('admin.index');
    }
    public function delete(Request $request,$id){
        $data = User::find($id);

        if($data){
            $data->delete();
        }
        return redirect()->route('admin.index');
    }
}
