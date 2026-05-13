<?php

use App\Models\Student;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/students', function () {
    $students = Student::all();
    return view('students.index', compact('students'));
})->name('students.index');

Route::post('/students', function () {
    Student::create([
        'name' => request('name'),
        'email' => request('email'),
        'age' => request('age'),
    ]);
    return redirect('/students')->with('success', 'Student added successfully! ✓');
})->name('students.store');

Route::delete('/students/{id}', function ($id) {
    Student::find($id)->delete();
    return redirect('/students')->with('success', 'Student deleted successfully! ✓');
})->name('students.destroy');
