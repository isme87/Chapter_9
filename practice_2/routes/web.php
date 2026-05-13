<?php

use App\Models\Student;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// List all students
Route::get('/students', function () {
    $students = Student::all();
    return view('students.index', compact('students'));
})->name('students.index');

// Show edit form
Route::get('/students/{id}/edit', function ($id) {
    $student = Student::find($id);
    return view('students.edit', compact('student'));
})->name('students.edit');

// Store new student
Route::post('/students', function () {
    Student::create([
        'name' => request('name'),
        'email' => request('email'),
        'age' => request('age'),
    ]);
    return redirect('/students')->with('success', 'Student added successfully! ✓');
})->name('students.store');

// Update student - Method 1: Using find() and save()
Route::put('/students/{id}', function ($id) {
    $student = Student::find($id);
    $student->name = request('name');
    $student->email = request('email');
    $student->age = request('age');
    $student->save();
    
    return redirect('/students')->with('success', 'Student updated successfully! ✓');
})->name('students.update');

// Alternative Update - Method 2: Using where() and update()
// Route::put('/students/{id}', function ($id) {
//     Student::where('id', $id)->update([
//         'name' => request('name'),
//         'email' => request('email'),
//         'age' => request('age'),
//     ]);
//     return redirect('/students')->with('success', 'Student updated successfully! ✓');
// })->name('students.update');

// Delete student - Method 1: Using find() and delete()
Route::delete('/students/{id}', function ($id) {
    $student = Student::find($id);
    $student->delete();
    
    return redirect('/students')->with('success', 'Student deleted successfully! ✓');
})->name('students.destroy');

// Alternative Delete - Method 2: Using destroy()
// Route::delete('/students/{id}', function ($id) {
//     Student::destroy($id);
//     return redirect('/students')->with('success', 'Student deleted successfully! ✓');
// })->name('students.destroy');
