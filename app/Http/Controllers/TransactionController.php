<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\transaction;
use App\Models\user_courses;
use App\Models\phone_code;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\role_user;
use App\Models\course;
use App\Models\generalcourse;




class TransactionController extends Controller{
    public function store(Request $request){
        if(!Auth::check()){
            $code=phone_code::where('phoneNumber' , $request->mobile)->first();
            if($request->password){
                $user=User::where('phoneNumber' , $request->mobile)->first();
                if(isset($user)){
                    return redirect()->back()->with('message','این شماره قبلا ثبت شده');
                }
                if($code->code!=$request->verification_code){
                    return redirect()->back()->with('message','کد وارد شده درست نیست');
                }
                $password = Hash::make($request->password);
                $user_id = User::insertGetId([
                    'phoneNumber' => $request->mobile,
                    'password' => $password,
                ]);
                role_user::create(['role_id' => 2, 'user_id' => $user_id]);
                Auth::loginUsingId($user_id);
            }else{
                $user=User::where('phoneNumber' , $request->mobile)->first();
                if(!isset($user)){
                    return redirect()->back()->with('message','لطفا ثبت نام کنید');
                }
                if($code->code!=$request->verification_code){
                    return redirect()->back()->with('message','کد وارد شده درست نیست');
                }
                Auth::login($user);
            }
        }
        
        if ($request['image']) {
            $img_path = $request->image->store('transaction', 'public');
        } else {
            $img_path = null;
        }
        transaction::create([
            'user_id'=>Auth::id(),
            'course_id'=>$request->course_id,
            'isApproved'=>0,
            'isGeneralcourse'=>1,
            'image'=>$img_path
        ]);
        return to_route('course.singleGeneralCourse');
    }
    public function index(){
        $transaction=transaction::all()->load('user')->load('course');
        foreach ($transaction as $deal) {
            switch ($deal->isApproved) {
                case -1:
                    $deal->state = 'رد شده';
                    $deal->color = '#E85D5D';
                    break;
                case 0:
                    $deal->state = 'در انتظار';
                    $deal->color = '#F5A623';
                    break;
                case 1:
                    $deal->state = 'تایید شده';
                    $deal->color = '#18A878';
                    break;
            }
        }
        // dd($transaction);
        $course=course::all();
        $generalcourse=generalcourse::first();
        // dd($transaction);
        return view('admin.transaction.index' , ['transaction'=>$transaction , 'course'=>$course , 'generalcourse'=>$generalcourse]);
    }
    public function receipt(Request $request){
        $transaction=transaction::find($request->id);
        return response()->json($transaction);
    }
    public function approveReceipt(transaction $id){
        // dd($id->isGeneralcourse);
        user_courses::create(['user_id'=>$id->user_id, 'course_id'=>0 , 'isGeneralcourse'=>$id->isGeneralcourse]);
        $id->isApproved=1;
        $id->save();
        return to_route('transaction.list');
    }
    public function rejectReceipt(transaction $id){
        $id->isApproved=-1;
        $id->save();
        return to_route('transaction.list');
    }
    public function user(Request $request){
        $user=User::find($request->id);
        return response()->json($user);
    }
}
