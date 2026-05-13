<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Show the input form to the user.
     */
    public function create()
    {
        return view('students.form');
    }

    /**
     * Process the submitted form, calculate the average, and display result.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'grades' => 'nullable|string',
        ]);

        $student = new Student();
        $student->name = $data['name'];

        if (!empty($data['grades'])) {
            $parts = explode(',', $data['grades']);
            foreach ($parts as $part) {
                $trimmed = trim($part);
                if ($trimmed === '') {
                    continue;
                }
                $student->addGrade($trimmed);
            }
        }


        $average = $student->average();

        return view('students.result', [
            'student' => $student,
            'average' => $average,
        ]);
    }
}
