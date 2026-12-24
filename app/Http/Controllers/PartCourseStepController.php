<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\courseSteps;
use App\Models\partCourseStep;
use App\Models\parts;


class PartCourseStepController extends Controller{
    public function create($id){
        $courseStep=courseSteps::all();
        return view('admin.partcourseStep.create' , ['courseStep'=>$courseStep , 'id'=>$id]);
    }
    public function store(Request $request){
        $part_id=partCourseStep::insertGetId([
            'title'=>$request->title,
            'description'=>$request->description,
            'status'=>0,
            'step_id'=>$request->step
        ]);
        foreach($request->part as $part){
            parts::create([
                'partStep_id'=>$part_id,
                'part'=>$part,
                'status'=>0,
            ]);
        }
        return to_route('coursestep.list');
    }
    public function index(courseSteps $part){
        $parts=$part->partStep;
        $parts?->part;
        return view('admin.partcourseStep.index' , ['parts'=>$parts]);
    }
    public function edit(partCourseStep $part){
        $part->part;
        return view('admin.partcourseStep.edit' , ['part'=>$part]);
    }
    public function update(Request $request){
        $partCourseStep=partCourseStep::find($request->id);
        $partCourseStep->title=$request->title;
        $partCourseStep->description=$request->description;
        $partCourseStep->save();
        $parts=parts::where('partStep_id', $request->id)->get();
        foreach($parts as $part){
            $delete=false;
            foreach($request->parts_id as $key => $value){
                if($part->id==$key){
                    $part->part=$value;
                    $part->save();
                    $delete=true;
                }
            }
            if($delete==false){
                $part->delete();
            }
        }
        if($request->parts){
            foreach($request->parts as $part){
                parts::create([
                'partStep_id'=>$request->id,
                'part'=>$part,
                'status'=>0,
                ]);
            }
        }
        return to_route('corseStepPart.list' , $partCourseStep->step_id);
    }
    public function corseStepPartshow(Request $request){
        $part=partCourseStep::where('step_id' , $request->id)->first();
        $part->part;
        return response()->json($part);
    }
}
