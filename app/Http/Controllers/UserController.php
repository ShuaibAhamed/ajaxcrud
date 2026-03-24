<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Hobby;
use App\Models\Qualification;

class UserController extends Controller
{

public function index(){
    $qualifications = Qualification::all();
    return view('users',compact('qualifications'));
}

public function show($id){
    $user = User::with(['qualification', 'hobbies'])->find($id);
    return response()->json($user);
}

public function list(){
    $users = User::with(['qualification','hobbies'])->get();
    return response()->json($users);
}

public function store(Request $request){
    $request->validate([
        'name'=>'required',
        'hobbies'=>'required',
        'email'=>'required|email|unique:users',
        'age'=>'required|numeric',
        'qualification_id'=>'required',
        'address'=>'required'
        ]);

        $user = User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'age'=>$request->age,
            'qualification_id'=>$request->qualification_id,
            'address'=>$request->address,
            ]);

            $ids=[];
            if($request->hobbies){
                foreach($request->hobbies as $h){
                    $hobby = Hobby::firstOrCreate(['name'=>$h]);
                    $ids[]=$hobby->id;
                    }
                    $user->hobbies()->attach($ids);
                    }
                    return response()->json(['success'=>true]);
                    }

public function edit($id){
    $user = User::with(['qualification','hobbies'])->find($id);
    return response()->json($user);
}

public function update(Request $request,$id){
    $user = User::find($id);
    $user->update([
        'name'=>$request->name,
        'email'=>$request->email,
        'age'=>$request->age,
        'qualification_id'=>$request->qualification_id,
        'address'=>$request->address
        ]);
        $ids=[];
        if($request->hobbies){
            foreach($request->hobbies as $h){
                $hobby = Hobby::firstOrCreate(['name'=>$h]);
                $ids[]=$hobby->id;
                }
                $user->hobbies()->sync($ids);
                }
                return response()->json(['success'=>true]);
                }

public function delete($id){
    $user = User::find($id);
    if($user){
        $user->hobbies()->detach();
        $user->delete();
        }
return response()->json(['success'=>true]);
}


public function readingUsers(){
    $users = User::with(['qualification','hobbies'])->get();
    // return response()->json($users);
    dd($users);
}

public function usersByHobby($hobby)
{
    $users = User::with(['qualification','hobbies'])
        ->whereHas('hobbies', function ($query) use ($hobby) {
            $query->where('name', $hobby);
        })
        ->get();
    return response()->json($users);
}

}