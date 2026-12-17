<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/volunteer-report', function () {
    return view('volunteer-report');
})->name('volunteer.create');

Route::post('/volunteer-report', function (Request $request) {
    $data = $request->validate([
        'student_name' => 'required|string',
        'student_id'   => 'required|string',
        'photo_1'      => 'nullable|image|max:2048',
        'photo_2'      => 'nullable|image|max:2048',
    ]);

    return back()->with('success', 'บันทึกข้อมูลเรียบร้อยแล้ว');
})->name('volunteer.store');