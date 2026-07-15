<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get("/", [StudentController::class, "showWelcomePage"]);

Route::get("/addStudent", [StudentController::class, "showAddStudentPage"]);

Route::post("/add", [StudentController::class, "addStudent"]);

Route::get("/student/{id}", [StudentController::class, "showStudentById"]);

Route::get("/edit/{id}", [StudentController::class, "showUpdateStudentPage"]);

Route::put("/update", [StudentController::class, "updateStudent"]);

Route::delete("/delete/{id}", [StudentController::class, "deleteStudent"]);
