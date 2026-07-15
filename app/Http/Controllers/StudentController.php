<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    function showWelcomePage()
    {
        $data = Student::all();

        return view("welcome", compact("data"));
    }

    function showAddStudentPage()
    {
        return view("addStudent");
    }

    function addStudent(Request $request)
    {
        Student::create([
            "studentName" => $request->studentName,
            "studentAge" => $request->studentAge,
            "studentMarks" => $request->studentMarks
        ]);

        return redirect("/");
    }

    function showStudentById($id)
    {
        $data = Student::find($id);

        return view("student", compact("data"));
    }

    function showUpdateStudentPage($id)
    {
        $data = Student::find($id);

        return view("updateStudent", compact("data"));
    }

    function updateStudent(Request $request)
    {
        Student::where("id", $request->studentId)->update([
            "studentName" => $request->studentName,
            "studentAge" => $request->studentAge,
            "studentMarks" => $request->studentMarks
        ]);

        return redirect("/");
    }

    function deleteStudent($id)
    {
        Student::where("id", $id)->delete();

        return redirect("/");
    }
}
