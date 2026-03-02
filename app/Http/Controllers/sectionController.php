<?php

namespace App\Http\Controllers;

use Auth;
use App\Rules\sectionValidation;
use Illuminate\Http\Request;
use Image;
use Session;
use Str;
use Validator;
use App\Models\section;
use App\Models\classs;

class sectionController extends Controller
{
    protected $modal = section::class;
    protected $table;

    public function __construct(){
        $table          = new $this->modal();
        $this->table    = $table->getTable();
    }

    public function index(){
        $sections = null;
        if($this->modal::count() > 0){
            $sections = $this->modal::with("classs")->orderBy("name", "ASC")->get();
        }

        $classsList = null;
        if(classs::where("status", 1)->count() > 0){
            $classsList = classs::where("status", 1)->get();
        }
        return view("backend.section.section", compact("classsList", "sections"));
    }


    public function store(Request $request){

        if($request->isMethod('post')){
            $valid = Validator::make($request->all(),[
                'name' => ['required', new sectionValidation($this->table, 'name', $request->class_id)],
                'class_id' => "required"
            ],[
                "class_id.required" => "The class field is required."
            ]);

            if($valid->fails()){
                return response()->json([
                    "status"  => "validatorError",
                    "data"    => $valid->errors()
                ], 200);
            }
            $data             = new $this->modal();
            $data->name       = $request->name;
            $data->class_id   = $request->class_id;
            $data->status     = $request->status;
            $data->save();
            if($data){
                return response()->json([
                    "status"  => true,
                    "reload"  => true
                ], 201);
            }else{
                return response()->json([
                    "status"  => false,
                    "reload"  => false
                ], 200);
            }
        }
    }


    public function edit(Request $request){
        $data = $this->modal::findOrFail($request->id);
        if($data){
            return response()->json([
                "status"    => "getSelectdata",
                "data"      => $data
            ]);
        }
    }


    public function update(Request $request){
        if($request->isMethod('post')){

            $valid = Validator::make($request->all(),[
                'name' => ['required', new sectionValidation($this->table, 'name', $request->class_id, $request->id)],
                'class_id' => "required"
            ],[
                "class_id.required" => "The class field is required."
            ]);

            if($valid->fails()){
                return response()->json([
                    "status"  => "validatorError",
                    "data"    => $valid->errors()
                ], 200);
            }

            $data             = $this->modal::find($request->id);
            $data->name       = $request->name;
            $data->class_id   = $request->class_id;
            $data->status     = $request->status;
            $data->save();

            if($data){
                return response()->json([
                    "status"  => true,
                    "reload"  => true
                ], 201);
            }else{
                return response()->json([
                    "status"  => false,
                    "reload"  => false
                ], 200);
            }
        }
    }

    public function delete(Request $request){
        $data = $this->modal::findOrFail($request->id);
        $data->delete();
        if($data){
            return redirect(route('sectionadd.index'));
        }
    }
}