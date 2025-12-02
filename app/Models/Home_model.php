<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Query\Builder;
class Home_model extends Model
{
    public function __construct()
    {
        $this->db = new DB;
        $this->careserviceTbl = 'tbl_care_service';
        $this->careers = 'tbl_careers';
        $this->cmsTbl = 'tbl_cms';
        $this->staffsolPropertyTbl = 'tbl_staffsol_property';
        $this->successStoriesTbl = 'tbl_success_stories';

    }
    public function getcms($url){
        $builder = DB::table($this->cmsTbl);
        $builder->where('page_url', $url);
        $builder->where('status', 'Y');
        $result = $builder->first();
        return $result;
    }
    public function getCareService($url){
        $builder = DB::table($this->careserviceTbl);
        $builder->where('url', $url);
        $result = $builder->first();
        return $result;
    }
    public function getStaffSolutions($url){
        $builder = DB::table($this->staffsolPropertyTbl);
        $builder->where('url', $url);
        $result = $builder->first();
        return $result;
    }
    public function getAllCareer(){
        $builder = DB::table($this->careers);
        $builder->where('status', 'Y');
        if(isset($_GET['search']) && $_GET['search'] != ''){
            $builder->where(function (Builder $query){
                $search = $_GET['search'];
                $query->whereAny([
                    'job_title',
                    'job_type_1',
                    'job_type_2',
                ], 'like', '%'.$search.'%');
            });
        }
        $builder->orderBy('id','DESC');

        $result = $builder->get();
        return $result;
    }
    public function getCareServiceBySearch(){
        $builder = DB::table($this->careserviceTbl);
        $builder->where('status', 'Y');
        if(isset($_GET['search']) && $_GET['search'] != ''){
            $builder->where(function (Builder $query){
                $search = $_GET['search'];
                $query->whereAny([
                    'title',
                    'description',
                    'full_description',
                ], 'like', '%'.$search.'%');
            });
        }
        $result = $builder->get();
        return $result;
    }
    public function getStaffSolutionsBySearch(){
        $builder = DB::table($this->staffsolPropertyTbl);
        $builder->where('status', 'Y');
        if(isset($_GET['search']) && $_GET['search'] != ''){
            $builder->where(function (Builder $query){
                $search = $_GET['search'];
                $query->whereAny([
                    'title',
                    'description',
                    'full_description',
                ], 'like', '%'.$search.'%');
            });
        }
        $result = $builder->get();
        return $result;
    }
    public function getReviewBySearch(){
        $builder = DB::table($this->successStoriesTbl);
        $builder->where('status', 'Y');
        if(isset($_GET['search']) && $_GET['search'] != ''){
            $builder->where(function (Builder $query){
                $search = $_GET['search'];
                $query->whereAny([
                    'title',
                    'description',
                ], 'like', '%'.$search.'%');
            });
        }
        $result = $builder->get();
        return $result;
    }
}