<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AttandanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LeaveController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->middleware('guest')->name('home');



// Login / Logout
Route::get('login', [AuthController::class, 'showLogin'])->middleware('guest')->name('login');
Route::post('login', [AuthController::class, 'login'])->middleware('guest');
Route::post('logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');


Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->group(function () {
        Route::view('dashboard', 'admin.dashboard')->name('admin.dashboard');
        Route::get('register', [AuthController::class, 'showRegister'])->name('register');
        Route::post('register', [AuthController::class, 'register'])->name('register');
        Route::get   ('/users/{id}/edit',[AuthController::class,'edit'])->   name('users.edit');
        Route::put   ('/users/{id}'      ,[AuthController::class,'update'])-> name('users.update');
        Route::delete('/users/{id}'      ,[AuthController::class,'destroy'])->name('users.destroy');
        //email 
        Route::get('/email',[AuthController::class,'sendemail'])->name('email');

        Route::get('alluser', [AdminController::class, 'alluser'])->name('alluser');
        Route::get('project-create', [AdminController::class, 'project'])->name('project.create');
        Route::post('project-store', [AdminController::class, 'store'])->name('project.store');
        Route::get('all-projects', [AdminController::class, 'allproject'])->name('project.all');
        Route::get('/projects/{id}/edit', [AdminController::class, 'edit'])->name('projects.edit');
        Route::put('/projects/{id}', [AdminController::class, 'update'])->name('projects.update');
        Route::delete('/projects/{id}', [AdminController::class, 'destroy'])->name('projects.destroy');

        Route::get('task-create', [AdminController::class, 'task'])->name('task.create');
        Route::post('task-store', [AdminController::class, 'storetask'])->name('task.store');
        Route::get('all-tasks', [AdminController::class, 'alltask'])->name('task.all');
        Route::get('/tasks/{id}/edit', [AdminController::class, 'editTask'])->name('tasks.edit');
        Route::put('/tasks/{id}', [AdminController::class, 'updateTask'])->name('tasks.update');
        Route::delete('/tasks/{id}', [AdminController::class, 'destroyTask'])->name('tasks.destroy');

        Route::get('assigne-task', [AdminController::class, 'assigne'])->name('task.assigne');
        Route::post('task-attach', [AdminController::class, 'attachtask'])->name('attach.task');
        Route::get('assigne-all', [AdminController::class, 'assigneall'])->name('assigne.all');
        Route::get('/assigne/{id}/edit', [AdminController::class, 'editasigne'])->name('assigne.edit');
        Route::post('/assigne/{user}/update', [AdminController::class, 'updateAssignedTask'])->name('update.task');
        
        Route::get('/profile', [AdminController::class, 'setprofile'])->name('adminprofile');
        Route::get('/attandance',[AttandanceController::class,'recoard'])->name('attandance.recoard');
        Route::get('/leave-sheet',[LeaveController::class,'leaverecoard'])->name('leave.recoard');
        Route::get('/leave-info/{leave}',[LeaveController::class,'leaveShow'])->name('leave.show');
    Route::patch('/leave-approve/{leave}', [LeaveController::class, 'approve'])
         ->name('leave.approve');
    Route::patch('/leave-reject/{leave}', [LeaveController::class, 'reject'])
         ->name('leave.reject');
        //  Route::patch('/notifications/read/{id}', [LeaveController::class, 'markAsRead'])->name('adminnotifications.read');
        Route::patch('/notifications/read/{id}', function ($id) {
            $n = auth()->user()->notifications()->find($id);
            if ($n) {
                $n->markAsRead();
            }
            return back();
        })->name('adminnotifications.read');
    });

Route::middleware(['auth', 'role:employee'])
    ->prefix('employee')
    ->group(function () {
        Route::view('dashboard', 'employee.dashboard')->name('employee.dashboard');
        Route::get('tasks',[EmployeeController::class,'tasks'])->name('employee.tasks');
        Route::patch('/tasks/{task}/status', [EmployeeController::class, 'updateStatus'])->name('tasks.updateStatus');
        Route::get('/completed-tasks', [EmployeeController::class, 'completedtasks'])->name('tasks.completed');
        Route::get('/task/{id}/info', [EmployeeController::class, 'show'])->name('tasks.info');
        Route::get('/profile', [EmployeeController::class, 'setprofile'])->name('profile');
        Route::post('/updateprofile',[EmployeeController::class,'updateprofile'])-> name('profile.update');

        Route::patch('/notifications/{id}/read', function ($id) {
            $n = auth()->user()->notifications()->find($id);
            if ($n) {
                $n->markAsRead();
            }
            return back();
        })->name('notifications.read');
        
        Route::get('/attandance',[AttandanceController::class,'sheet'])->name('attandance.sheet');
        Route::post('/attendances', [AttandanceController::class, 'store'])->name('attendances.store');
        Route::get('/leave',[LeaveController::class,'leave'])->name('leave.form');
        Route::post('/leave-store',[LeaveController::class,'store'])->name('leave.store');
    });
