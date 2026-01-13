<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; // สำหรับเรียกใช้ตาราง User
use Illuminate\Support\Facades\Hash; // สำหรับเข้ารหัส Password

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
       $users = User::all();
       return view('users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $req) {
    $user = new User;
    $user->name = $req->name;
    $user->email = $req->email;
    $user->password = Hash::make($req->password);
    $user->save();

    // ต้องสั่ง redirect กลับไปหน้าแรกเพื่อให้หน้าจอคลายตัวและอัปเดตตาราง
    return redirect('/user')->with('success', 'เพิ่มข้อมูลสำเร็จ');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
   public function edit(string $id)
    {
        $user = User::find($id); // หาข้อมูล User ตาม ID ที่ส่งมา
        return view('users.edit', compact('user')); // ส่งไปหน้า edit.blade.php
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $req, string $id)
    {
        $user = User::find($id);
        $user->name = $req->name;
        $user->email = $req->email;

        // ถ้ามีการกรอกรหัสผ่านใหม่มา ค่อยทำการเปลี่ยน
        if($req->password){
            $user->password = Hash::make($req->password);
        }

        $user->save();
        return redirect('/user'); // แก้ไขเสร็จให้กลับไปหน้าตาราง
    }

    /**
     * Remove the specified resource from storage.
     */
   public function destroy($id) {
    $user = User::find($id);
    if ($user) {
        $user->delete();
    }
    // ต้อง redirect กลับเช่นกัน
    return redirect('/user')->with('success', 'ลบข้อมูลสำเร็จ');
    }
}
