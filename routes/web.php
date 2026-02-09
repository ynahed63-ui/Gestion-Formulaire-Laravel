<?php
//ex1 : 
/*Route::get('/', function () {
    return view('welcome');
    });*/
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/students/create', [StudentController::class, 'create']);
Route::post('/students', [StudentController::class, 'store']);

