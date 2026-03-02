<?php

namespace App\Http\Controllers;

use Auth;
use Illuminate\Http\Request;
use Image;
use Session;
use Str;
use Validator;
use App\Models\classs;

class classController extends Controller
{
    protected $modal = classs::class;
    protected $table;

    public function __construct(){
        $table          = new $this->modal();
        $this->table    = $table->getTable();
    }

    public function index(){
        $classsList = null;
        if($this->modal::count() > 0){
            $classsList = $this->modal::orderBy("id", "DESC")->get();
        }
        return view("backend.classes.classes", compact("classsList"));
    }


    public function store(Request $request){
        if($request->isMethod('post')){
            $valid = Validator::make($request->all(),[
                'name' => "required|unique:$this->table"
            ]);

            if($valid->fails()){
                return response()->json([
                    "status"  => "validatorError",
                    "data"    => $valid->errors()
                ], 200);

            }

            $data             = new $this->modal();
            $data->name       = $request->name;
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
        $employee = $this->modal::findOrFail($request->id);
        if($employee){
            return response()->json([
                "status"    => "getSelectdata",
                "data"      => $employee
            ]);
        }
    }


    public function update(Request $request){
        if($request->isMethod('post')){
            $valid = Validator::make($request->all(),[
                'name' => "required|unique:$this->table".",name,".$request->id
            ]);
            if($valid->fails()){
                return response()->json([
                    "status"  => "validatorError",
                    "data"    => $valid->errors()
                ], 200);
            }
            $data             = $this->modal::find($request->id);
            $data->name       = $request->name;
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
            return redirect(route('classdd.index'));
        }
    }
}
