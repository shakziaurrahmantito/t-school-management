<?php

namespace App\Http\Controllers;
use Auth;
use Illuminate\Http\Request;
use Image;
use Session;
use Str;
use Validator;
use App\Models\classs;
use App\Models\section;
use App\Models\student;
use App\Models\academic;
class studentController extends Controller
{
    public function index(){
        $class_list = null;
        if(classs::where("status", 1)->count() > 0){
            $class_list = classs::where("status", 1)->orderby("name", "ASC")->get();
        }
        return view("frontend.apply.apply", compact('class_list'));
    }
    public function student_list(Request $request){
        $class_list = null;
        if(classs::count() > 0){
            $class_list = classs::orderby("name", "ASC")
            ->get();
        }
        $academics = null;
        if($request->class_id != "" && $request->section_id != "" && $request->year != ""){
            $get_academics = academic::where("class_id", $request->class_id)
            ->where("section_id", $request->section_id)
            ->whereYear("created_at", $request->year);
            if($get_academics->count() > 0){
                $academics = $get_academics->with("student", "classs", "section")
                ->orderBy("class_roll", "ASC")->get();
            }
        }
        return view("backend.students.students", compact('class_list', 'academics'));
    }
    public function student_profile(Request $request){
        $class_list = null;
        if(classs::count() > 0){
            $class_list = classs::orderby("name", "ASC")
            ->get();
        }
        return view("backend.students.studentProfile", compact('class_list'));
    }
    public function get_student_data(Request $request){
        $academics = null;
        if($request->student_id != ""){
            $get_academics = academic::where("student_id", $request->student_id);
            if($get_academics->count() > 0){
                $academics = $get_academics->with("student", "classs", "section")
                ->orderBy("id", "DESC")->first();
            }
        }
        if($academics){
            return response()->json([
                "status"    => true,
                "data"      => $academics
            ], 200);
        }else{
            return response()->json([
                "status"    => false,
                "statusss"    => false
            ], 200);
        }
    }
    public function get_section_data(Request $request){
        $data = section::where("class_id", $request->id)->where("status", 1);
        if($data->count() > 0){
            return response()->json([
                "status"    => true,
                "data"      => $data->get()
            ], 200);
        }else{
            return response()->json([
                "status"    => false
            ], 200);
        }
    }
    public function store(Request $request){
        $check      = student::whereYear("created_at", date("Y"));
        $student_id = 0;
        $student_id = (int) (date("Y")."000000")+$check->count()+1;
        if(student::where("student_id", $student_id)->count() > 0){
            $count = 0;
            $startStudent = (int) (date("Y")."000000")+$check->count();
            $totalStudent = (int) (date("Y")."000000")+student::orderBy("id", "DESC")->first()->id;
            $student_id = 0;
            for ($i=$startStudent; $i <= $totalStudent; $i++) {
                $newID = $startStudent + 1;
                if(student::where("student_id", $newID)->count() > 0){
                    $startStudent += 1;
                }else{
                    $student_id += $newID;
                    break;
                }
            }
        }
        if($request->isMethod('post')){
            $valid = Validator::make($request->all(),[
                'name'              => "required",
                'fathers'           => "required",
                'mothers'           => "required",
                'mobile'            => "required",
                'class_id'          => "required",
                'section'           => "required",
                'roll'              => "required",
                'birth'             => "required",
                'gender'            => "required",
                'birth_certificate' => "required|unique:students",
                'religion'          => "required",
                'address'           => "required"
            ]);
            if($valid->fails()){
                return response()->json([
                    "status"  => "validatorError",
                    "data"    => $valid->errors()
                ], 200);
            }
            $student                        = new student();
            $student->student_id            = $student_id;
            $student->name                  = $request->name;
            $student->fathers               = $request->fathers;
            $student->mothers               = $request->mothers;
            $student->mobile                = $request->mobile;
            $student->gender                = $request->gender;
            $student->birth                 = $request->birth;
            $student->birth_certificate     = $request->birth_certificate;
            $student->religion              = $request->religion;
            $student->address               = $request->address;
            $student->save();
            $academic                       = new academic();
            $academic->student_id           = $student->student_id;
            $academic->class_id             = $request->class_id;
            $academic->section_id           = $request->section;
            $academic->class_roll           = $request->roll;
            $academic->save();
            if($student){
                return response()->json([
                    "status"  => true,
                    "reload"  => true,
                    "data"    => $student
                ], 201);
            }else{
                return response()->json([
                    "status"  => false,
                    "reload"  => false
                ], 200);
            }
        }
    }
    public function student_update(Request $request){
        if($request->isMethod('post')){
            $valid = Validator::make($request->all(),[
                'name'              => "required",
                'fathers'           => "required",
                'mothers'           => "required",
                'mobile'            => "required",
                'class_id'          => "required",
                'section'           => "required",
                'roll'              => "required",
                'gender'            => "required",
                'birth'             => "required",
                'birth_certificate' => "required|unique:students,birth_certificate,".$request->s_id,
                'religion'          => "required",
                'address'           => "required"
            ]);
            if($valid->fails()){
                return response()->json([
                    "status"  => "validatorError",
                    "data"    => $valid->errors()
                ], 200);
            }
            $student                        = student::find($request->s_id);
            $student->name                  = $request->name;
            $student->fathers               = $request->fathers;
            $student->mothers               = $request->mothers;
            $student->mobile                = $request->mobile;
            $student->birth                 = $request->birth;
            $student->gender                = $request->gender;
            $student->birth_certificate     = $request->birth_certificate;
            $student->religion              = $request->religion;
            $student->address               = $request->address;
            $student->save();
            $academic                       = academic::find($request->academic_id);
            $academic->class_id             = $request->class_id;
            $academic->section_id           = $request->section;
            $academic->class_roll           = $request->roll;
            $academic->save();
            if($student){
                Session::put("success", "Student data updated!");
                return response()->json([
                    "status"  => true,
                    "reload"  => true,
                    "data"    => $student
                ], 201);
            }else{
                Session::put("error", "Student data not updated!");
                return response()->json([
                    "status"  => false,
                    "reload"  => false
                ], 200);
            }
        }
    }
    public function find_students(Request $request){
        $academic             = academic::with("student", "classs", "section")->find($request->id);
        return response()->json([
            "status"  => true,
            "data"    => $academic
        ], 201);
    }
    public function edit(){
        $count = studentApply::whereYear("created_at", 2025)->count();
        return (int) (date(2025)."00000")+$count+1;
    }
    public function update(Request $request){

    }
    public function delete(Request $request){

    }
}
