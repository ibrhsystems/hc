<?php

namespace App\Http\Controllers;

use App\Mail\MailSender;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Common_model;
use App\Models\Home_model;
use Illuminate\Support\Facades\Mail;

class Home extends Controller
{
   public function __construct(){
      $this->data['title'] = 'Login';
      $this->commonmodel = new Common_model;
      $this->homemodel = new Home_model;
   }
   public function index(){
      $data['home_content'] = $this->commonmodel->getOneRecord('tbl_home_content',['id'=>1]);
      $data['banners'] = $this->commonmodel->getAllRecord('tbl_banner',['page'=>1]);
      $data['care_sol'] = $this->commonmodel->getOneRecord('tbl_care_solution',['id'=>1]);
      $data['care_serv'] = $this->commonmodel->getAllRecord('tbl_care_service',['status'=>'Y']);
      $data['other_serv'] = $this->commonmodel->getOneRecord('tbl_other_service',['id'=>1,'status'=>'Y']);
      return view('home', $data);
   }
   public function about(){
      $data['care_sol'] = $this->commonmodel->getOneRecord('tbl_care_solution',['id'=>1]);
      return view('about', $data);
   }
   public function ourservices(){
      $data['site_content'] = $this->commonmodel->getOneRecord('tbl_site_content',['id'=>1]);
      $data['care_serv'] = $this->commonmodel->getAllRecord('tbl_care_service',['status'=>'Y']);
      
      return view('ourservices', $data);
   }
   public function careservices(){
      $data['site_content'] = $this->commonmodel->getOneRecord('tbl_site_content',['id'=>1]);
      $data['banner'] = $this->commonmodel->getOneRecord('tbl_banner',['page'=>4]);
      $data['care_sol'] = $this->commonmodel->getOneRecord('tbl_care_solution',['id'=>1]);
      if(isset($_GET['search']) && $_GET['search'] != ''){
         $data['care_serv'] = $this->homemodel->getCareServiceBySearch();
      }else{
         $data['care_serv'] = $this->commonmodel->getAllRecord('tbl_care_service',['status'=>'Y']);
      }
      $data['other_serv'] = $this->commonmodel->getOneRecord('tbl_other_service',['id'=>1,'status'=>'Y']);
      return view('careservices', $data);
   }
   public function staffingsolution(){
      $data['site_content'] = $this->commonmodel->getOneRecord('tbl_site_content',['id'=>1]);
      $data['banners'] = $this->commonmodel->getOneRecord('tbl_banner',['page'=>5]);
      $data['staff_sol'] = $this->commonmodel->getOneRecord('tbl_care_solution',['id'=>2]);
      $data['profes'] = $this->commonmodel->getOneRecord('tbl_care_solution',['id'=>3]);
      if(isset($_GET['search']) && $_GET['search'] != ''){
         $data['property'] = $this->homemodel->getStaffSolutionsBySearch();
      }else{
         $data['property'] = $this->commonmodel->getAllRecord('tbl_staffsol_property',['status'=>'Y']);
      }
      $data['other_serv'] = $this->commonmodel->getOneRecord('tbl_other_service',['id'=>2,'status'=>'Y']);
      return view('staffingsolution', $data);
   }
   public function review(){
      $data['banners'] = $this->commonmodel->getOneRecord('tbl_banner',['page'=>6]);
      if(isset($_GET['search']) && $_GET['search'] != ''){
         $data['s_stories'] = $this->homemodel->getReviewBySearch();
      }else{
         $data['s_stories'] = $this->commonmodel->getAllRecord('tbl_success_stories',['status'=>'Y']);
      }
      return view('review', $data);
   }
   public function career(){
      $data['site_content'] = $this->commonmodel->getOneRecord('tbl_site_content',['id'=>1]);
      $data['banners'] = $this->commonmodel->getOneRecord('tbl_banner',['page'=>7]);
      $data['careers'] = $this->homemodel->getAllCareer('tbl_careers',['status'=>'Y']);
      // echo sizeof($data['careers']); exit;
      return view('career', $data);
   }
   public function contact(Request $request){
      $data['site_content'] = $this->commonmodel->getOneRecord('tbl_site_content',['id'=>1]);
      $data['settings'] = $this->commonmodel->getOneRecord('tbl_setting',['id'=>1]);
      return view('contact', $data);
   }
   public function open_roles(Request $request){
      $data['site_content'] = $this->commonmodel->getOneRecord('tbl_site_content',['id'=>1]);
      $data['banners'] = $this->commonmodel->getOneRecord('tbl_banner',['page'=>11]);
      $data['careers'] = $this->homemodel->getAllCareer('tbl_careers',['status'=>'Y']);
      return view('open_roles', $data);
   }
   public function resource(Request $request){
      $data['banners'] = $this->commonmodel->getOneRecord('tbl_banner',['page'=>8]);
      $data['resources'] = $this->commonmodel->getAllRecord('tbl_resource',['status'=>'Y'],['id','DESC']);
      // print_r($data['resources']); exit;
      return view('resource', $data);
   }
   public function search(){
      $data['care_serv'] = $this->homemodel->getCareServiceBySearch();
      $data['staffSol'] = $this->homemodel->getStaffSolutionsBySearch();
      return view('search', $data);
   }
   public function download_resource_file(Request $request, $id, $param){
      // echo $id.'-'.$param; exit;
      $resource = $this->commonmodel->getOneRecord('tbl_resource',['id'=>$id]);
      $file = IMAGE_PATH.'pdf-icon.png';
      if(!empty($resource) && $param == 'pdf'){
         $file = IMAGE_PATH.$resource->pdf_file;
      }elseif(!empty($resource) && $param == 'video'){
         $file = IMAGE_PATH.$resource->video_file;
      }
      return response()->download($file);
      // print_r($resource);
   }
   public function any_fun(Request $request){
      $segment1 = $request->segment(1);
      $careServ = $this->homemodel->getCareService($segment1);
      $staffSol = $this->homemodel->getStaffSolutions($segment1);
      $cms = $this->homemodel->getcms($segment1);
      // print_r($cms); exit;
      if(!empty($careServ)){
         $data['solo'] = $careServ;
         return view('any', $data);
         exit;
      }elseif(!empty($staffSol)){
         $data['solo'] = $staffSol;
         return view('any', $data);
         exit;
      }elseif(!empty($cms)){
         $data['solo'] = $cms;
         return view('cms', $data);
         exit;
      }else{
         return redirect()->to('/404');
      }
   }
   public function save_contact_us(Request $request){
      if ($request->isMethod('POST')){
         $post = array();
         $message = ['msg'=>'Something went wrong!','type'=>'danger'];
         // $validation = $this->validate($request,[
         $validator = Validator::make($request->all(), [
            'firstname'=>'required',
            'lastname'=>'required',
            'email' => 'required|email',
            'phone'=>'required',
            'company_name'=> 'required',
            // 'meta_description'=>'required',
            // 'meta_keyword'=>'required',
            // 'post_date'=>'required',
            // 'blog_added_by'=>'required',
            // 'blog_status'=>'required'
         ]);
         if ($validator->fails()) {
            $errors = $validator->errors();
            $errArr = array(
               'firstname' => $errors->first('firstname'),
               'lastname' => $errors->first('lastname'),
               'email' => $errors->first('email'),
               'phone' => $errors->first('phone'),
               'company_name' => $errors->first('company_name'),
            );
            $result['error'] = $errArr;
         
         }elseif($validator->passes()){
            
            $post['firstname'] = trim($_POST['firstname']);
            $post['lastname'] = trim($_POST['lastname']);
            $post['email'] = $_POST['email'];
            $post['phone'] = $_POST['phone'];
            $post['company_name'] = $_POST['company_name'];
            $post['added_at'] = date('Y-m-d H:i:s');
            $insertId = $this->commonmodel->hybrid('C','tbl_contact_us', $post);
            if ($insertId) {
               $swal_session = array(
                  'title' => 'Thank You!',
                  'text' => 'Thank you for contacting us!. We will be in touch with you shortly.',
              );
              session(['swal_session'=>$swal_session]);
              session()->save();
              $result['msg'] = 'success';
            }
         }
         echo json_encode($result);exit;
         
      }
   }
   public function save_enquiry(Request $request){
      if ($request->isMethod('POST')){
         $post = array();
         $message = ['msg'=>'Something went wrong!','type'=>'danger'];
         // $validation = $this->validate($request,[
         $validator = Validator::make($request->all(), [
            'fullname'=>'required',
            'email' => 'required|email',
            'phonenumber'=>'required',
            'address'=>'required',
            'postcode'=>'required',
            'option1.0'=> 'required',
            'option2.0'=> 'required',
            'option3.0'=> 'required',
            'option4.0'=> 'required',
            'option5.0'=> 'required',
            'option6.0'=> 'required',
         ],
         [
            'fullname.required' => 'Please provide fullname.',
            'email.required' => 'Please provide email.',
            'email.email' => 'Please provide valid email.',
            'option1.0.required' => 'Please select atleast one choice.',
            'option2.0.required' => 'Please select atleast one choice.',
            'option3.0.required' => 'Please select atleast one choice.',
            'option4.0.required' => 'Please select atleast one choice.',
            'option5.0.required' => 'Please select atleast one choice.',
            'option6.0.required' => 'Please select atleast one choice.',
         ]
         );
         if ($validator->fails()) {
            $errors = $validator->errors();
            $errArr = array(
               'fullname' => $errors->first('fullname'),
               'email' => $errors->first('email'),
               'phonenumber' => $errors->first('phonenumber'),
               'address' => $errors->first('address'),
               'postcode' => $errors->first('postcode'),
               'tab1' => $errors->first('option1.0'),
               'tab2' => $errors->first('option2.0'),
               'tab3' => $errors->first('option3.0'),
               'tab4' => $errors->first('option4.0'),
               'tab5' => $errors->first('option5.0'),
               'tab6' => $errors->first('option6.0'),
            );
            $result['error'] = $errArr;
         
         }elseif($validator->passes()){
            // echo json_encode($_POST);exit;
            $post['fullname'] = trim($_POST['fullname']);
            $post['email'] = $_POST['email'];
            $post['phonenumber'] = $_POST['phonenumber'];
            $post['address'] = trim($_POST['address']);
            $post['postcode'] = trim($_POST['postcode']);
            $post['option1'] = json_encode($_POST['option1']);
            $post['option2'] = json_encode($_POST['option2']);
            $post['option3'] = json_encode($_POST['option3']);
            $post['option4'] = json_encode($_POST['option4']);
            $post['option5'] = json_encode($_POST['option5']);
            $post['option6'] = json_encode($_POST['option6']);
            $post['additional'] = $_POST['additional'];
            $post['status'] = 'N';
            $post['added_at'] = date('Y-m-d H:i:s');
            $insertId = $this->commonmodel->hybrid('C','tbl_enquiry', $post);
            if ($insertId) {
               $swal_session = array(
                  'title' => 'Thank You!',
                  'text' => 'Thank you for contacting us!. We will be in touch with you shortly.',
              );
              session(['swal_session'=>$swal_session]);
              session()->save();
              $result['msg'] = 'success';
            }
         }
         echo json_encode($result);exit;
         
      }
   }
   public function save_subscriber(Request $request){
      if ($request->isMethod('POST')){
         $post = array();
         $message = ['msg'=>'Something went wrong!','type'=>'danger'];
         // $validation = $this->validate($request,[
         $validator = Validator::make($request->all(), [
            'email'=>'required|email|unique:tbl_newsletter,email',
         ]);
         if ($validator->fails()) {
            $errors = $validator->errors();
            $errArr = array(
               'email' => $errors->first('email'),
            );
            $result['error'] = $errArr;
         
         }elseif($validator->passes()){
            $post['email'] = $_POST['email'];
            $insertId = $this->commonmodel->hybrid('C','tbl_newsletter', $post);
            if($insertId) {
               /*$swal_session = array(
                  'title' => 'Thank You!',
                  'text' => 'Thank you for subscribe!. We will be in touch with you shortly.',
              );
              session(['swal_session'=>$swal_session]);
              session()->save();*/
              $result['msg'] = 'success';
            }else {
               $result['err'] = 'fail';
            }
         }
         echo json_encode($result);exit;
         
      }
   }
   //for testing
   public function test_mail(Request $request){
      Mail::to('test131@yopmail.com')->send(new MailSender(['title'=>'Welcome']));
      echo 'Hi';
   }
}
