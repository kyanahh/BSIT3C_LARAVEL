<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ToDoController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Show Registration Page
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');

// Submit Register 
Route::post('/register', [AuthController::class, 'register']);

// Show Login Page
Route::get('/login', [AuthController::class, 'showLogin'])->name('signin');

// Execute login backend
Route::post('/login', [AuthController::class, 'login']);

// Display dashboard page
Route::get('/dashboard', [DashboardController::class, 'showDashboard'])->name('dashboard');

// Display users page
Route::get('/user', [UserController::class, 'showUser'])->name('user');

// Logout button
Route::get('/logout', [AuthController::class, 'logout']);

// Display To Do Page
Route::get('/todo', [ToDoController::class, 'showToDo'])->name('todopage');

// Insert Task
Route::post('/todo', [ToDoController::class, 'addToDo']);

// Delete
Route::get('/deleteToDo/{id}', [ToDoController::class, 'deleteTodo']);

// Edit 
Route::post('/updateTodo/{id}', [ToDoController::class, 'editTodo']);

// show Profile Page
Route::get('/profile', [ProfileController::class, 'showProfile'])->name('profilepage');

// Update Profile Infomration
Route::post('/updateProfile', [ProfileController::class, 'editProfile']);