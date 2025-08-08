<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AdminModel;
use App\Models\QuestionnaireModel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;



class QuestionnaireController extends Controller
{
    public function form() {
     
        return view('client.category');
    }
    public function catagory(Request $req) {
        // dd($req->cat_a);
       
        // echo $req->cat_a;
        session()->put('cat', $req->cat_a);
        

        switch($req->cat_a){
            case"1":
                return redirect('divorce');
                break;
            case"2":
                return redirect('toxic');
                break;
            case"3":
                return redirect('grief');
                break;
            case"4":
                return redirect('addiction');
                break;

        }
        return back()->with('msg','Please Select One Option.');
        
    }

    public function divorce() {
        return view('client.divorce');
    }

    public function toxic() {
        return view('client.relation');
    }

    public function grief() {
        return view('client.grief');
    }

    public function addiction() {
        return view('client.addiction');
    }


    public function store(Request $request) {

        //$data = $request->all();
        //$questionnaire = new QuestionnaireModel;
$uid=session()->get('lastid');
$catagory=intval(session()->get('cat'));
if($uid){
// if(!$catagory==""){
if($catagory=='1')
{
    $questions=array($request->a,$request->b,$request->c,$request->d,$request->e);
    $answers=array($request->a_1,$request->b_1,$request->c_1,$request->d_1,$request->e_1);
}
elseif($catagory=='2')
{
    $questions=array($request->f,$request->g,$request->h,$request->i);
    $answers=array($request->f_1,$request->g_1,$request->h_1,$request->i_1);
}
elseif($catagory=='3')
{
    $questions=array($request->j,$request->k,$request->l,$request->m);
    $answers=array($request->j_1,$request->k_1,$request->l_1,$request->m_1);
}
elseif($catagory=='4')
{
    $questions=array($request->n,$request->o,$request->p,$request->q);
    $answers=array($request->n_1,$request->o_1,$request->p_1,$request->q_1);
}else{
    echo"error";
}
// }

$q = json_encode($questions);
$a = json_encode($answers);
// echo $a;

// dd($questions);
// exit;
$ques = new QuestionnaireModel();
$ques->user_id = $uid;
$ques->question_no=$q;
$ques->question_ans=$a;
if($ques->save()){

// update catagory id from user table
// dd($catagory);
// exit;
//    $user="rizwan"; 
  $user= AdminModel::find($uid);
  $user->category_id=$catagory;
  $user->update();
  $group= $user->category_id;
  session()->put('lastGroup',$group );
//   dd($user);

  return redirect('doctors');
}else{
    return back()->with('error', 'Something went wrong');
}
}
return back()->with('error', 'Something went wrong');

    }

}


