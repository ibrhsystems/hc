<?php 

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Common_model;
use App\Models\Admin_model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
class Admin extends Controller
{
    public function __construct(){
        $this->data['title'] = 'Login';
        $this->commonmodel = new Common_model;
        $this->adminmodel = new Admin_model;
    }
    public function index(){
        return view('admin.dashboard', $this->data);
    }
    public function settings(Request $request){
        if($request->isMethod('POST')){
            $data = array();
            unset($_POST['_token']);
            unset($_POST['id']);
            $data = $_POST;
            $updated = $this->commonmodel->update_setting($data);
            if($updated){
                $request->session()->flash('message',['msg'=>'Setting Update Successfully','type'=>'success']);
                return redirect()->to(url(ADMIN.'-settings'));
            }else{
                $request->session()->flash('message',['msg'=>'All field already upToDate.','type'=>'danger']);
                return redirect()->to(url(ADMIN.'-settings'));
            }
        }
        $this->data['settings'] = $this->commonmodel->get_setting();  
        return view('admin.settings.edit_settings', $this->data);
    }
    public function home_content(Request $request){
        if($request->isMethod('POST')){
            $data = array();
            unset($_POST['_token']);
            unset($_POST['id']);
            $data = $_POST;
            $updated = $this->commonmodel->updateRecord('tbl_home_content',$data,['id'=>1]);
            if($updated){
                $request->session()->flash('message',['msg'=>'Home Content Update Successfully','type'=>'success']);
                return redirect()->to(url(ADMIN.'-home-content'));
            }else{
                $request->session()->flash('message',['msg'=>'All field already upToDate.','type'=>'danger']);
                return redirect()->to(url(ADMIN.'-home-content'));
            }
        }
        $this->data['settings'] = $this->commonmodel->getOneRecord('tbl_home_content',['id'=>1]);  
        return view('admin.settings.home_content', $this->data);
    }
    public function site_content(Request $request){
        if($request->isMethod('POST')){
            $data = array();
            unset($_POST['_token']);
            unset($_POST['id']);
            $data = $_POST;
            $updated = $this->commonmodel->updateRecord('tbl_site_content',$data,['id'=>1]);
            if($updated){
                $request->session()->flash('message',['msg'=>'Site Content Update Successfully','type'=>'success']);
            }else{
                $request->session()->flash('message',['msg'=>'All field already upToDate.','type'=>'danger']);
            }
            return redirect()->to(url(ADMIN.'-site-content'));
        }
        $this->data['settings'] = $this->commonmodel->getOneRecord('tbl_site_content',['id'=>1]);  
        return view('admin.settings.site_content', $this->data);
    }
    /******************************Careers****************************************** */
    public function careers(Request $request){
        $this->data['careers'] = $this->commonmodel->hybrid('RA','tbl_careers','','',['id','DESC']);
        return view('admin.career.index', $this->data);
    }
    public function add_edit_career(Request $request, $id=null){
        if($request->isMethod('POST')){
            $post = array();
            $message = ['msg'=>'Something went wrong!','type'=>'danger'];
            $validation = $this->validate($request, [
                'job_title' =>'required',
                'job_type_1' =>'required',
                'job_type_2' =>'required',
                'description' =>'required',
                ],[
                    'name.required'=>'The name is required',
            ]);
            if($validation){
                // print_r($_POST); exit;
                /*if($request->hasFile('logo')){
                    if($request->file('logo')->isValid()) {
                        $fileContent = $request->file('logo');
                        $newfilename = $this->uploadImage($fileContent, $_POST['old_image']);
                        if($newfilename){
                            $post['logo'] = $newfilename;
                        }
                    }
                }*/
                $post['job_title'] = trim($request->input('job_title'));
                $post['url'] = trim($request->input('url'));
                $post['job_type_1'] = $request->input('job_type_1');
                $post['job_type_2'] = $request->input('job_type_2');
                $post['description'] = $request->input('description');
                $post['status'] = $request->input('status');
                if(!$id){
                    $post['added_at'] = date('Y-m-d H:i:s');
                    if($this->commonmodel->hybrid('C','tbl_careers', $post)){
                        $message = ['msg'=>'Data inserted successfully.', 'type'=>'success'];
                    }
                }else{
                    $post['update_at'] = date('Y-m-d H:i:s');
                    if($this->commonmodel->hybrid('U','tbl_careers', $post, ['id'=>$id])){
                        $message = ['msg'=>'Data updated successfully.', 'type'=>'success'];
                    }
                }
                return redirect()->to(ADMIN.'-careers')->with('message', $message);
            }
        }
        if($id){
            $this->data['solo'] = $this->commonmodel->hybrid('R1','tbl_careers','', ['id'=>$id]);
        }
        return view('admin.career.add_edit_career', $this->data);
    }
    /***********************************Enquiry Form**************************** */
    public function enquiry_form(Request $request, $config=null){
        $config = json_decode(base64_decode($config),true);
        $id = (isset($config['id']))?$config['id']:null;
        if($request->isMethod('POST')){
            $post = array();
            $tabname = '';
            $message = ['msg'=>'Something went wrong!','type'=>'danger'];
            if($request->input('submit') == 'tab1'){
                $validation = $this->validate($request,[
                    'tab1_title'=>'required',
                    'tab1_options.0'=>'required',
                ]);
                if($validation){
                    // echo '<pre>'; print_r($_POST); exit;
                    $tabname = $_POST['tab1_title'];
                    $post['tab1_title'] = $_POST['tab1_title'];
                    if(isset($_POST['tab1_options']) && !empty($_POST['tab1_options'])){
                        $post['tab1_options'] = json_encode($_POST['tab1_options']);
                    }
                    $post['c_tab'] = 1;
                }
            }
            if($request->input('submit') == 'tab2'){
                $validation = $this->validate($request,[
                    'tab2_title'=>'required',
                    'tab2_options.0'=>'required',
                ]);
                if($validation){
                    // echo '<pre>'; print_r($_POST); exit;
                    $tabname = $_POST['tab2_title'];
                    $post['tab2_title'] = $_POST['tab2_title'];
                    if(isset($_POST['tab2_options']) && !empty($_POST['tab2_options'])){
                        $post['tab2_options'] = json_encode($_POST['tab2_options']);
                    }
                    $post['c_tab'] = 2;
                }
            }
            if($request->input('submit') == 'tab3'){
                $validation = $this->validate($request,[
                    'tab3_title'=>'required',
                    'tab3_options.0'=>'required',
                ]);
                if($validation){
                    // echo '<pre>'; print_r($_POST); exit;
                    $tabname = $_POST['tab3_title'];
                    $post['tab3_title'] = $_POST['tab3_title'];
                    if(isset($_POST['tab3_options']) && !empty($_POST['tab3_options'])){
                        $post['tab3_options'] = json_encode($_POST['tab3_options']);
                    }
                    $post['c_tab'] = 3;
                }
            }
            if($request->input('submit') == 'tab4'){
                $validation = $this->validate($request,[
                    'tab4_title'=>'required',
                    'tab4_options.0'=>'required',
                ]);
                if($validation){
                    // echo '<pre>'; print_r($_POST); exit;
                    $tabname = $_POST['tab4_title'];
                    $post['tab4_title'] = $_POST['tab4_title'];
                    if(isset($_POST['tab4_options']) && !empty($_POST['tab4_options'])){
                        $post['tab4_options'] = json_encode($_POST['tab4_options']);
                    }
                    $post['c_tab'] = 4;
                }
            }
            if($request->input('submit') == 'tab5'){
                $validation = $this->validate($request,[
                    'tab5_title'=>'required',
                    'tab5_options.0'=>'required',
                ]);
                if($validation){
                    // echo '<pre>'; print_r($_POST); exit;
                    $tabname = $_POST['tab5_title'];
                    $post['tab5_title'] = $_POST['tab5_title'];
                    if(isset($_POST['tab5_options']) && !empty($_POST['tab5_options'])){
                        $post['tab5_options'] = json_encode($_POST['tab5_options']);
                    }
                    $post['c_tab'] = 5;
                }
            }
            if($request->input('submit') == 'tab6'){
                $validation = $this->validate($request,[
                    'tab6_title'=>'required',
                    'tab6_options.0'=>'required',
                ]);
                if($validation){
                    // echo '<pre>'; print_r($_POST); exit;
                    $tabname = $_POST['tab6_title'];
                    $post['tab6_title'] = $_POST['tab6_title'];
                    if(isset($_POST['tab6_options']) && !empty($_POST['tab6_options'])){
                        $post['tab6_options'] = json_encode($_POST['tab6_options']);
                    }
                    $post['c_tab'] = 6;
                }
            }
            if(isset($post) && !empty($post)){
                $post['update_at'] = date('Y-m-d H:i:s');
                $updated = $this->commonmodel->hybrid('U','tbl_enquiry_form', $post, ['id'=>$id]);
                if(isset($updated)){
                    $message = ['msg'=>$tabname.' updated successfuly', 'type'=>'success'];
                }
                $config['id'] = $id;
                $config['tab'] = $post['c_tab'];
                $config = base64_encode(json_encode($config));
                return redirect()->to(ADMIN.'-enquiry-form/'.$config)->with('message', $message);
            }
        }
        $data['solo'] = $this->commonmodel->hybrid('R1','tbl_enquiry_form','', ['id'=>$id]);
        return view('admin.enquiryForm.enquiry_form', $data);
    }
    /***********************************CMS************************************* */
    public function cms(Request $request)
	{
        $this->data['cms'] = $this->adminmodel->get_cms_list();
        return view('admin.cms.cms_index', $this->data);
	}
    public function add_edit_cms(Request $request, $id=false){
        if ($request->isMethod('POST')){
            $post = array();
            $message = ['msg'=>'Something went wrong!','type'=>'danger'];
            $validation = $this->validate($request,[
                'page_url'=>'required',
                'banner_title'=>'required',
                // 'banner_head'=>'required',
                // 'cms_banner'=> 'max:10|mimes:jpg,png,jpeg,JPEG,bmp',
                //'description1'=>'required',
                'status'=>'required'
            ]);
            if($validation){
                // print_r($_POST); exit;
                if($request->hasFile('cms_banner')){
                    if($request->file('cms_banner')->isValid()) {
                        $fileContent = $request->file('cms_banner');
                        $newfilename = $this->uploadImage($fileContent, $_POST['old_image']);
                        if($newfilename){
                            $post['cms_banner'] = $newfilename;
                        }
                    }
                }
                $post['page_url'] = $_POST['page_url'];
                $post['banner_title'] = $_POST['banner_title'];
                // $data['banner_head'] = $_POST['banner_head'];
                $post['description1'] = $_POST['description1'];
                //$data['description2'] = $_POST['description2'];
                //$data['description3'] = $_POST['description3'];
                //$data['description4'] = $_POST['description4'];
                //$data['description5'] = $_POST['description5'];
                $post['status'] = $_POST['status'];
                if(!$id){
                    $post['added_at'] = date('Y-m-d H:i:s');
                    if($this->commonmodel->hybrid('C','tbl_cms', $post)){
                        $message = ['msg'=>'Data inserted successfully.', 'type'=>'success'];
                    }
                }else{
                    $post['updated_at'] = date('Y-m-d H:i:s');
                    if($this->commonmodel->hybrid('U','tbl_cms', $post, ['id'=>$id])){
                        $message = ['msg'=>'Data updated successfully.', 'type'=>'success'];
                    }
                }
                return redirect()->to(ADMIN.'-cms')->with('message', $message);
            }
            
        }
        if($id){
            $this->data['solo'] = $this->commonmodel->hybrid('R1','tbl_cms','', ['id'=>$id]);
        }
        $this->data['pages'] = $this->commonmodel->hybrid('RA','tbl_page','', ['cms'=>1]);
        return view('admin.cms.add_edit_cms', $this->data);
    }
    /***********************************MANAGE BANNER************************************* */
    public function banner(Request $request)
	{
        $this->data['banners'] = $this->adminmodel->get_banner_list();
        return view('admin.banner.banner_index', $this->data);
	}
    public function add_edit_banner(Request $request, $id=false){
        if ($request->isMethod('POST')){
            $post = array();
            $message = ['msg'=>'Something went wrong!','type'=>'danger'];
            $validation = $this->validate($request,[
                'page'=>'required',
                'main_title'=>'required',
                // 'banner_head'=>'required',
                // 'cms_banner'=> 'max:10|mimes:jpg,png,jpeg,JPEG,bmp',
                //'description1'=>'required',
                'status'=>'required'
                ],[
                    'main_title.required' => 'Banner title is required',
                ]);
            if($validation){
                // print_r($_POST); exit;
                if($request->hasFile('image')){
                    if($request->file('image')->isValid()) {
                        $fileContent = $request->file('image');
                        $newfilename = $this->uploadImage($fileContent, $_POST['old_image']);
                        if($newfilename){
                            $post['image'] = $newfilename;
                        }
                    }
                }
                $post['page'] = $request->input('page');
                $post['main_title'] = $request->input('main_title');
                $post['image_alt'] = $_POST['image_alt'];
                $post['image_title'] = $_POST['image_title'];
                $post['status'] = $request->input('status');
                if(!$id){
                    // $post['added_at'] = date('Y-m-d H:i:s');
                    if($this->commonmodel->hybrid('C','tbl_banner', $post)){
                        $message = ['msg'=>'Data inserted successfully.', 'type'=>'success'];
                    }
                }else{
                    $post['update_at'] = date('Y-m-d H:i:s');
                    if($this->commonmodel->hybrid('U','tbl_banner', $post, ['id'=>$id])){
                        $message = ['msg'=>'Data updated successfully.', 'type'=>'success'];
                    }
                }
                return redirect()->to(ADMIN.'-banner')->with('message', $message);
            }
            
        }
        if($id){
            $this->data['solo'] = $this->commonmodel->hybrid('R1','tbl_banner','', ['id'=>$id]);
        }
        $this->data['pages'] = $this->commonmodel->hybrid('RA','tbl_page','',[['cms','<',1]]);
        return view('admin.banner.add_edit_banner', $this->data);
    }
    public function contact_us(Request $request){
        if ($request->isMethod('POST')){
            // print_r($_POST);exit;
            $id = $_POST['id'];
            $data['status'] = $_POST['status'];
            $updated = $this->commonmodel->hybrid('U','tbl_contact_us', $data, ['id'=>$id]);
            if($updated){
                $request->session()->flash('message', ['msg'=>'Record Updated Successfully', 'type'=>'success']);
            }else{
                $request->session()->flash('message', ['msg'=>'Record Not Update. Please try again...', 'type'=>'danger']);
            }
            return redirect()->to(url(ADMIN.'-contact_us'));
        }
        $this->data['contactList'] = $this->commonmodel->hybrid('RA','tbl_contact_us');
        return view('admin.contact_us.contact_index', $this->data);
	}
    public function popup_enquiry(Request $request){
        if ($request->isMethod('POST')){
            // print_r($_POST);exit;
            $id = $_POST['id'];
            $data['status'] = $_POST['status'];
            $updated = $this->commonmodel->hybrid('U','tbl_enquiry', $data, ['id'=>$id]);
            if($updated){
                $request->session()->flash('message', ['msg'=>'Record Updated Successfully', 'type'=>'success']);
            }else{
                $request->session()->flash('message', ['msg'=>'Record Not Update. Please try again...', 'type'=>'danger']);
            }
            return redirect()->to(url(ADMIN.'-popup-enquiry'));
        }
        $this->data['enqList'] = $this->commonmodel->hybrid('RA','tbl_enquiry');
        return view('admin.popup_enquiry.enquiry_index', $this->data);
	}
    public function subscriber(Request $request){
        $this->data['listing'] = $this->commonmodel->hybrid('RA','tbl_newsletter');
        return view('admin.subscriber.subscriber', $this->data);
	}

    public function blogs(Request $request){
        $this->data['blogs'] = $this->commonmodel->hybrid('RA','tbl_blog','','',['blg_id','DESC']);
        return view('admin.blog.blog_index', $this->data);
	}
    public function add_edit_blog(Request $request, $id=false){
        if ($request->isMethod('POST')){
            $post = array();
            $message = ['msg'=>'Something went wrong!','type'=>'danger'];
            $validation = $this->validate($request,[
                'blog_title'=>'required',
                'blog_url'=>'required',
                'blog_details'=>'required',
                'meta_title'=> 'required',
                'meta_description'=>'required',
                'meta_keyword'=>'required',
                'post_date'=>'required',
                'blog_added_by'=>'required',
                'blog_status'=>'required'
            ]);
            if($validation){
                // print_r($_POST); exit;
                if($request->hasFile('blog_image')){
                    if($request->file('blog_image')->isValid()) {
                        $fileContent = $request->file('blog_image');
                        $newfilename = $this->uploadImage($fileContent, $_POST['old_image']);
                        if($newfilename){
                            $post['blog_image'] = $newfilename;
                        }
                    }
                }
                $post['blog_title'] = trim($_POST['blog_title']);
                $post['blog_url'] = trim($_POST['blog_url']);
                $post['blog_details'] = $_POST['blog_details'];
                $post['meta_title'] = trim($_POST['meta_title']);
                $post['meta_description'] = trim($_POST['meta_description']);
                $post['meta_keyword'] = trim($_POST['meta_keyword']);
                $post['post_date'] = date('Y-m-d',strtotime($_POST['post_date']));
                $post['blog_added_by'] = $_POST['blog_added_by'];
                $post['blog_status'] = $_POST['blog_status'];
                if(!$id){
                    $post['added_at'] = date('Y-m-d H:i:s');
                    if($this->commonmodel->hybrid('C','tbl_blog', $post)){
                        $message = ['msg'=>'Data inserted successfully.', 'type'=>'success'];
                    }
                }else{
                    $post['update_at'] = date('Y-m-d H:i:s');
                    if($this->commonmodel->hybrid('U','tbl_blog', $post, ['blg_id'=>$id])){
                        $message = ['msg'=>'Data updated successfully.', 'type'=>'success'];
                    }
                }
                return redirect()->to(ADMIN.'-blogs')->with('message', $message);
            }
            
        }
        if($id){
            $this->data['solo'] = $this->commonmodel->hybrid('R1','tbl_blog','', ['blg_id'=>$id]);
        }
        // $this->data['pages'] = $this->commonmodel->hybrid('RA','tbl_page');
        return view('admin.blog.add_edit_blog', $this->data);
    }

    /*******************************Care Solutions******************************* */
    public function care_solution(Request $request){
        if ($request->isMethod('POST')){
            $post = array();
            $message = ['msg'=>'Something went wrong!','type'=>'danger'];
            $validation = $this->validate($request,[
                'title'=>'required',
                'sub_title'=>'required',
                'description'=>'required',
                // 'meta_title'=> 'required',
                // 'meta_description'=>'required',
                // 'meta_keyword'=>'required',
                // 'post_date'=>'required',
                // 'blog_added_by'=>'required',
                // 'blog_status'=>'required'
            ]);
            if($validation){
                // print_r($_POST); exit;
                $id = $_POST['id'];
                if($request->hasFile('image')){
                    if($request->file('image')->isValid()) {
                        $fileContent = $request->file('image');
                        $newfilename = $this->uploadImage($fileContent, $_POST['old_image']);
                        if($newfilename){
                            $post['image'] = $newfilename;
                        }
                    }
                }
                $post['title'] = trim($_POST['title']);
                $post['care_sol_title'] = trim($_POST['care_sol_title']);
                $post['sub_title'] = trim($_POST['sub_title']);
                $post['sub_title2'] = $_POST['sub_title2'];
                $post['description'] = $_POST['description'];
                $post['full_description'] = $_POST['full_description'];
                
                $post['status'] = $_POST['status'];
                if(!$id){
                    $post['added_at'] = date('Y-m-d H:i:s');
                    if($this->commonmodel->hybrid('C','tbl_care_solution', $post)){
                        $message = ['msg'=>'Data inserted successfully.', 'type'=>'success'];
                    }
                }else{
                    $post['update_at'] = date('Y-m-d H:i:s');
                    if($this->commonmodel->hybrid('U','tbl_care_solution', $post, ['id'=>$id])){
                        $message = ['msg'=>'Data updated successfully.', 'type'=>'success'];
                    }
                }
                return redirect()->to(ADMIN.'-care-solution')->with('message', $message);
            }
            
        }
        $data['solo'] = $this->commonmodel->hybrid('R1','tbl_care_solution','', ['id'=>1]);
        return view('admin.services.update_care_sol', $data);
    }
    /*******************************Staff Solutions******************************* */
    public function staff_solution(Request $request){
        if ($request->isMethod('POST')){
            $post = array();
            $message = ['msg'=>'Something went wrong!','type'=>'danger'];
            $validation = $this->validate($request,[
                'title'=>'required',
                'sub_title'=>'required',
                'description'=>'required',
                // 'meta_title'=> 'required',
                // 'meta_description'=>'required',
                // 'meta_keyword'=>'required',
                // 'post_date'=>'required',
                // 'blog_added_by'=>'required',
                // 'blog_status'=>'required'
            ]);
            if($validation){
                // print_r($_POST); exit;
                $id = $_POST['id'];
                if($request->hasFile('image')){
                    if($request->file('image')->isValid()) {
                        $fileContent = $request->file('image');
                        $newfilename = $this->uploadImage($fileContent, $_POST['old_image']);
                        if($newfilename){
                            $post['image'] = $newfilename;
                        }
                    }
                }
                $post['title'] = trim($_POST['title']);
                $post['sub_title'] = trim($_POST['sub_title']);
                // $post['sub_title2'] = $_POST['sub_title2'];
                $post['description'] = $_POST['description'];
                // $post['full_description'] = $_POST['full_description'];
                
                $post['status'] = $_POST['status'];
                if(!$id){
                    $post['added_at'] = date('Y-m-d H:i:s');
                    if($this->commonmodel->hybrid('C','tbl_care_solution', $post)){
                        $message = ['msg'=>'Data inserted successfully.', 'type'=>'success'];
                    }
                }else{
                    $post['update_at'] = date('Y-m-d H:i:s');
                    if($this->commonmodel->hybrid('U','tbl_care_solution', $post, ['id'=>$id])){
                        $message = ['msg'=>'Data updated successfully.', 'type'=>'success'];
                    }
                }
                return redirect()->to(ADMIN.'-staff-solution')->with('message', $message);
            }
            
        }
        $data['solo'] = $this->commonmodel->hybrid('R1','tbl_care_solution','', ['id'=>2]);
        return view('admin.services.update_staff_sol', $data);
    }
    /*******************************Our Professional******************************* */
    public function our_professional(Request $request){
        if ($request->isMethod('POST')){
            $post = array();
            $message = ['msg'=>'Something went wrong!','type'=>'danger'];
            $validation = $this->validate($request,[
                'title'=>'required',
                'sub_title'=>'required',
                'description'=>'required',
                // 'meta_title'=> 'required',
                // 'meta_description'=>'required',
                // 'meta_keyword'=>'required',
                // 'post_date'=>'required',
                // 'blog_added_by'=>'required',
                // 'blog_status'=>'required'
            ]);
            if($validation){
                // print_r($_POST); exit;
                $id = $_POST['id'];
                if($request->hasFile('image')){
                    if($request->file('image')->isValid()) {
                        $fileContent = $request->file('image');
                        $newfilename = $this->uploadImage($fileContent, $_POST['old_image']);
                        if($newfilename){
                            $post['image'] = $newfilename;
                        }
                    }
                }
                $post['title'] = trim($_POST['title']);
                $post['sub_title'] = trim($_POST['sub_title']);
                $post['sub_title2'] = $_POST['sub_title2'];
                $post['description'] = $_POST['description'];
                // $post['full_description'] = $_POST['full_description'];
                
                $post['status'] = $_POST['status'];
                if(!$id){
                    $post['added_at'] = date('Y-m-d H:i:s');
                    if($this->commonmodel->hybrid('C','tbl_care_solution', $post)){
                        $message = ['msg'=>'Data inserted successfully.', 'type'=>'success'];
                    }
                }else{
                    $post['update_at'] = date('Y-m-d H:i:s');
                    if($this->commonmodel->hybrid('U','tbl_care_solution', $post, ['id'=>$id])){
                        $message = ['msg'=>'Data updated successfully.', 'type'=>'success'];
                    }
                }
                return redirect()->to(ADMIN.'-our-professional')->with('message', $message);
            }
            
        }
        $data['solo'] = $this->commonmodel->hybrid('R1','tbl_care_solution','', ['id'=>3]);
        return view('admin.services.update_our_prof', $data);
    }
    /*******************************Care Service******************************* */
    public function care_service(Request $request){
        $this->data['lists'] = $this->commonmodel->hybrid('RA','tbl_care_service','','',['id','DESC']);
        return view('admin.care_serv.careserv_index', $this->data);
	}
    public function add_edit_service(Request $request, $id=false){
        if ($request->isMethod('POST')){
            $post = array();
            $message = ['msg'=>'Something went wrong!','type'=>'danger'];
            $validation = $this->validate($request,[
                'title'=>'required',
                // 'sub_title'=>'required',
                'description'=>'required',
                // 'meta_title'=> 'required',
                // 'meta_description'=>'required',
                // 'meta_keyword'=>'required',
                // 'post_date'=>'required',
                // 'blog_added_by'=>'required',
                // 'blog_status'=>'required'
            ]);
            if($validation){
                // print_r($_POST); exit;
                if($request->hasFile('image')){
                    if($request->file('image')->isValid()) {
                        $fileContent = $request->file('image');
                        $newfilename = $this->uploadImage($fileContent, $_POST['old_image']);
                        if($newfilename){
                            $post['image'] = $newfilename;
                        }
                    }
                }
                $post['title'] = trim($_POST['title']);
                $post['url'] = trim($_POST['url']);
                // $post['sub_title'] = trim($_POST['sub_title']);
                // $post['sub_title2'] = $_POST['sub_title2'];
                $post['description'] = $_POST['description'];
                $post['full_description'] = $_POST['full_description'];
                
                $post['status'] = $_POST['status'];
                if(!$id){
                    $post['added_at'] = date('Y-m-d H:i:s');
                    if($this->commonmodel->hybrid('C','tbl_care_service', $post)){
                        $message = ['msg'=>'Data inserted successfully.', 'type'=>'success'];
                    }
                }else{
                    $post['update_at'] = date('Y-m-d H:i:s');
                    if($this->commonmodel->hybrid('U','tbl_care_service', $post, ['id'=>$id])){
                        $message = ['msg'=>'Data updated successfully.', 'type'=>'success'];
                    }
                }
                return redirect()->to(ADMIN.'-care-service')->with('message', $message);
            }
            
        }
        $data['solo'] = $this->commonmodel->hybrid('R1','tbl_care_service','', ['id'=>$id]);
        return view('admin.care_serv.add_edit_service', $data);
    }
    /***********************************staff solutions property************************************** */
    public function staffsol_property(Request $request){
        $this->data['lists'] = $this->commonmodel->hybrid('RA','tbl_staffsol_property','','',['id','DESC']);
        return view('admin.services.staffsol_property', $this->data);
	}
    public function add_edit_staffsolproperty(Request $request, $id=false){
        if ($request->isMethod('POST')){
            $post = array();
            $message = ['msg'=>'Something went wrong!','type'=>'danger'];
            $validation = $this->validate($request,[
                'title'=>'required',
                // 'sub_title'=>'required',
                'description'=>'required',
                // 'meta_title'=> 'required',
                // 'meta_description'=>'required',
                // 'meta_keyword'=>'required',
                // 'post_date'=>'required',
                // 'blog_added_by'=>'required',
                // 'blog_status'=>'required'
            ]);
            if($validation){
                // print_r($_POST); exit;
                if($request->hasFile('image')){
                    if($request->file('image')->isValid()) {
                        $fileContent = $request->file('image');
                        $newfilename = $this->uploadImage($fileContent, $_POST['old_image']);
                        if($newfilename){
                            $post['image'] = $newfilename;
                        }
                    }
                }
                $post['title'] = trim($_POST['title']);
                $post['url'] = trim($_POST['url']);
                // $post['sub_title'] = trim($_POST['sub_title']);
                // $post['sub_title2'] = $_POST['sub_title2'];
                $post['description'] = $_POST['description'];
                $post['full_description'] = $_POST['full_description'];
                
                $post['status'] = $_POST['status'];
                if(!$id){
                    $post['added_at'] = date('Y-m-d H:i:s');
                    if($this->commonmodel->hybrid('C','tbl_staffsol_property', $post)){
                        $message = ['msg'=>'Data inserted successfully.', 'type'=>'success'];
                    }
                }else{
                    $post['update_at'] = date('Y-m-d H:i:s');
                    if($this->commonmodel->hybrid('U','tbl_staffsol_property', $post, ['id'=>$id])){
                        $message = ['msg'=>'Data updated successfully.', 'type'=>'success'];
                    }
                }
                return redirect()->to(ADMIN.'-staffsol-property')->with('message', $message);
            }
            
        }
        $data['solo'] = $this->commonmodel->hybrid('R1','tbl_staffsol_property','', ['id'=>$id]);
        return view('admin.services.add_edit_staffsolproperty', $data);
    }
    /****************************Other Services******************************* */
    public function other_service(Request $request){
        $this->data['lists'] = $this->commonmodel->hybrid('RA','tbl_other_service','','',['id','DESC']);
        return view('admin.other_serv.otherserv_index', $this->data);
	}
    public function add_edit_other_service(Request $request, $id=false){
        if ($request->isMethod('POST')){
            $post = array();
            $message = ['msg'=>'Something went wrong!','type'=>'danger'];
            $validation = $this->validate($request,[
                'title'=>'required',
                'sub_title'=>'required',
                'description'=>'required',
                // 'meta_title'=> 'required',
                // 'meta_description'=>'required',
                // 'meta_keyword'=>'required',
                // 'post_date'=>'required',
                // 'blog_added_by'=>'required',
                // 'blog_status'=>'required'
            ]);
            if($validation){
                // print_r($_POST); exit;
                if($request->hasFile('image')){
                    if($request->file('image')->isValid()) {
                        $fileContent = $request->file('image');
                        $newfilename = $this->uploadImage($fileContent, $_POST['old_image']);
                        if($newfilename){
                            $post['image'] = $newfilename;
                        }
                    }
                }
                $post['title'] = trim($_POST['title']);
                // $post['url'] = trim($_POST['url']);
                $post['sub_title'] = trim($_POST['sub_title']);
                // $post['sub_title2'] = $_POST['sub_title2'];
                $post['description'] = $_POST['description'];
                // $post['full_description'] = $_POST['full_description'];
                
                $post['status'] = $_POST['status'];
                if(!$id){
                    $post['added_at'] = date('Y-m-d H:i:s');
                    if($this->commonmodel->hybrid('C','tbl_other_service', $post)){
                        $message = ['msg'=>'Data inserted successfully.', 'type'=>'success'];
                    }
                }else{
                    $post['update_at'] = date('Y-m-d H:i:s');
                    if($this->commonmodel->hybrid('U','tbl_other_service', $post, ['id'=>$id])){
                        $message = ['msg'=>'Data updated successfully.', 'type'=>'success'];
                    }
                }
                return redirect()->to(ADMIN.'-other-service')->with('message', $message);
            }
            
        }
        $data['solo'] = $this->commonmodel->hybrid('R1','tbl_other_service','', ['id'=>$id]);
        return view('admin.other_serv.add_edit_otherserv', $data);
    }
    /****************************Resource******************************* */
    public function resource(Request $request){
        $this->data['lists'] = $this->commonmodel->hybrid('RA','tbl_resource','','',['id','DESC']);
        return view('admin.resource.resource_index', $this->data);
	}
    public function add_edit_resource(Request $request, $id=false){
        if ($request->isMethod('POST')){
            $post = array();
            $message = ['msg'=>'Something went wrong!','type'=>'danger'];
            $validation = $this->validate($request,[
                'title'=>'required',
                'pdf_name'=>'required',
                'video_name'=>'required',
                // 'meta_title'=> 'required',
                // 'meta_description'=>'required',
                // 'meta_keyword'=>'required',
                // 'post_date'=>'required',
                // 'blog_added_by'=>'required',
                // 'blog_status'=>'required'
            ]);
            if($validation){
                // print_r($_POST); exit;
                if($request->hasFile('pdf_file')){
                    if($request->file('pdf_file')->isValid()) {
                        $fileContent = $request->file('pdf_file');
                        $newfilename = $this->uploadImage($fileContent, $_POST['old_image']);
                        if($newfilename){
                            $post['pdf_file'] = $newfilename;
                        }
                    }
                }
                if($request->hasFile('video_file')){
                    if($request->file('video_file')->isValid()) {
                        $fileContent = $request->file('video_file');
                        $newfilename = $this->uploadImage($fileContent, $_POST['old_image2']);
                        if($newfilename){
                            $post['video_file'] = $newfilename;
                        }
                    }
                }
                $post['title'] = trim($_POST['title']);
                // $post['url'] = trim($_POST['url']);
                $post['pdf_name'] = trim($_POST['pdf_name']);
                // $post['sub_title2'] = $_POST['sub_title2'];
                $post['video_name'] = $_POST['video_name'];
                // $post['full_description'] = $_POST['full_description'];
                
                $post['status'] = $_POST['status'];
                if(!$id){
                    $post['added_at'] = date('Y-m-d H:i:s');
                    if($this->commonmodel->hybrid('C','tbl_resource', $post)){
                        $message = ['msg'=>'Data inserted successfully.', 'type'=>'success'];
                    }
                }else{
                    $post['update_at'] = date('Y-m-d H:i:s');
                    if($this->commonmodel->hybrid('U','tbl_resource', $post, ['id'=>$id])){
                        $message = ['msg'=>'Data updated successfully.', 'type'=>'success'];
                    }
                }
                return redirect()->to(ADMIN.'-resource')->with('message', $message);
            }
            
        }
        $data['solo'] = $this->commonmodel->hybrid('R1','tbl_resource','', ['id'=>$id]);
        return view('admin.resource.add_edit_resource', $data);
    }
    /****************************success-stories******************************* */
    public function success_stories(Request $request){
        $this->data['lists'] = $this->commonmodel->hybrid('RA','tbl_success_stories','','',['id','DESC']);
        return view('admin.s_story.s_index', $this->data);
	}
    public function add_edit_success_stories(Request $request, $id=false){
        if ($request->isMethod('POST')){
            $post = array();
            $message = ['msg'=>'Something went wrong!','type'=>'danger'];
            $validation = $this->validate($request,[
                'title'=>'required',
                'description'=>'required',
                'stars'=>'required',
                'review_by'=> 'required',
                'review_date'=>'required',
                // 'meta_keyword'=>'required',
                // 'post_date'=>'required',
                // 'blog_added_by'=>'required',
                // 'blog_status'=>'required'
            ]);
            if($validation){
                // print_r($_POST); exit;
                if($request->hasFile('image')){
                    if($request->file('image')->isValid()) {
                        $fileContent = $request->file('image');
                        $newfilename = $this->uploadImage($fileContent, $_POST['old_image']);
                        if($newfilename){
                            $post['image'] = $newfilename;
                        }
                    }
                }
                $post['title'] = trim($_POST['title']);
                $post['description'] = $_POST['description'];
                $post['stars'] = $_POST['stars'];
                $post['review_by'] = trim($_POST['review_by']);
                $post['review_date'] = date('Y-m-d h:i:s',strtotime($_POST['review_date']));
                // $post['full_description'] = $_POST['full_description'];
                
                $post['status'] = $_POST['status'];
                if(!$id){
                    $post['added_at'] = date('Y-m-d H:i:s');
                    if($this->commonmodel->hybrid('C','tbl_success_stories', $post)){
                        $message = ['msg'=>'Data inserted successfully.', 'type'=>'success'];
                    }
                }else{
                    $post['update_at'] = date('Y-m-d H:i:s');
                    if($this->commonmodel->hybrid('U','tbl_success_stories', $post, ['id'=>$id])){
                        $message = ['msg'=>'Data updated successfully.', 'type'=>'success'];
                    }
                }
                return redirect()->to(ADMIN.'-success-stories')->with('message', $message);
            }
            
        }
        $data['solo'] = $this->commonmodel->hybrid('R1','tbl_success_stories','', ['id'=>$id]);
        return view('admin.s_story.add_edit_s_story', $data);
    }
    /**************************************************************************** */
    public function deleteRecord($config){
        $config = json_decode(base64_decode($config));
        if(isset($config->table) && isset($config->field) && isset($config->val) && isset($config->url)){
            $deleted = $this->commonmodel->hybrid('D',$config->table,'', [$config->field => $config->val]);
            if($deleted){
                if((isset($config->old_image) && $config->old_image != '') && (file_exists(IMAGE_PATH.$config->old_image))){
                    unlink(IMAGE_PATH.$config->old_image);
                    if(isset($config->old_image2) && $config->old_image2 != ''){
                        unlink(IMAGE_PATH.$config->old_image2);
                    }
                }
                $message = ['msg'=>'Record deleted successfully.', 'type'=>'success'];
            }else{
                $message = ['msg'=>'Something went wrong!','type'=>'danger'];
            }
            return redirect()->to(url($config->url))->with('message', $message);
        }else{
            return redirect()->to(ADMIN);
        }
    }
    public function uploadImage($fileContent, $old_image=null){
        $ext = $fileContent->extension();
        $filename = explode('.',$fileContent->getClientOriginalName())[0];
        $str = $this->getRandomString(6);
        $newfilename = $filename.$str.'.'.$ext;
        $path = Storage::putFileAs('image/', $fileContent, $newfilename);
        if($path){
            if($old_image != '' && file_exists(IMAGE_PATH.$old_image)){
                unlink(IMAGE_PATH.$old_image);
            }
            return $newfilename;
        }else{
            return 0;
        }
    }
    function getRandomString($n) {
        $characters = 'abcdefghijklmnopqrstuvwxyzabcdefghijklmnopqrstuvwxyzabcdefghijklmnopqrstuvwxyzabcdefghijklmnopqrstuvwxyz';
        $randomString = '';

        for ($i = 0; $i < $n; $i++) {
            $index = random_int(0, strlen($characters) - 1);
            $randomString .= $characters[$index];
        }

        return $randomString;
    }
    public function remove_image($config){
        $config = json_decode(base64_decode($config));
        // print_r($config); exit;
        if(isset($config->table) && isset($config->u_field) && isset($config->val) && isset($config->url)){
            $deleted = $this->commonmodel->hybrid('U',$config->table,[$config->u_field => ''], [$config->w_field => $config->val]);
            if($deleted){
                $old_image = $config->old_image;
                if($old_image != '' && file_exists(IMAGE_PATH.$old_image)){
                    unlink(IMAGE_PATH.$old_image);
                }
                $message = ['msg'=>'Image Removed successfully.', 'type'=>'success'];
            }else{
                $message = ['msg'=>'Something went wrong!','type'=>'danger'];
            }
            return redirect()->to(url($config->url))->with('message', $message);
        }else{
            return redirect()->to(ADMIN);
        }
        
    }
}
