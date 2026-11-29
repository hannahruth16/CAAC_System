<?php

namespace App\Http\Controllers\Admin;

use App\Models\Course;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


class CourseController extends Controller
{
    public function index () {
        $totalCourses = Course::count();

        $recentCourses = Course::latest()
        ->take(5)
        ->get();

        return view('admin.courses.course-management', compact(
            'totalCourses',
            'recentCourses'
        ));
    }

    public function createCourse(Request $request) {
        return view ('admin.courses.create-course');
    }


    public function addCourse(Request $request) {
        $validated = $request->validate([
            'course_code'        => 'required|string|max:255',
            'course_name'        => 'required|string|max:255',
            'course_description' => 'required|string',
            'course_amount'      => 'required|numeric|min:0',
            'course_status'      => 'required|in:Draft,Publish',
            'course_version'     => 'required|string|max:50',
            'is_mandatory'       => 'required|boolean',
        ]);

        Course::create($validated);

        return redirect()
         ->route('admin.courses.course-management')
         ->with('success', 'Course successfully added!');
    }

    public function viewCourse($course_id) {
        $course = Course::findOrFail($course_id);

        return view('admin.courses.view-course', compact('course'));
    }

    public function editCourse($course_id) {
        $course = Course::findOrFail($course_id); 

        return view('admin.courses.edit-course', compact('course'));
    }

    public function updateCourse(Request $request, $course_id)
    {
        $request->validate([
            'course_code' => 'required|string|max:255',
            'course_name' => 'required|string|max:255',
            'course_description' => 'required|string',
            'course_status' => 'required|in:Draft,Publish',
            'is_mandatory' => 'required|boolean',
            'course_amount' => 'required|numeric|min:0',
            'course_version' => 'required|string|max:255',
        ]);

        $course = Course::findOrFail($course_id);

        $course->update([
            'course_code' => $request->course_code,
            'course_name' => $request->course_name,
            'course_description' => $request->course_description,
            'course_status' => $request->course_status,
            'is_mandatory' => $request->is_mandatory,
            'course_amount' => $request->course_amount,
            'course_version' => $request->course_version,
        ]);

        return redirect()
            ->route('admin.courses.course-management')
            ->with('success', 'Course updated successfully!');
    }



    public function showMandatoryCourse() {
        $mandatory_courses = Course::where('is_mandatory', true)->get();

        return view('admin.courses.mandatory-course', compact('mandatory_courses'));
    }

    public function showNonMandatoryCourse() {
        $non_mandatory_courses = Course::where('is_mandatory', false)->get();

        return view('admin.courses.non-mandatory-course', compact('non_mandatory_courses'));
    }

 
}
