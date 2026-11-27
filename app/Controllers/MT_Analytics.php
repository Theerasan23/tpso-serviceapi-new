<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\LOG_Count;
use App\Models\LOG_Session;
/*
* นับจำนวนผู้เข้าชมเว็บไซต์
*
* 
*/

class MT_Analytics extends ResourceController
{
    public function __construct()
    {
        header('Content-Type: application/json; charset=utf-8');
        
        
    }


    public function index( $page = "all")
    {
        $i = 1;

        $data = [
                'now'           => rand(1,10), // วันเวลาปัจจุบัน
                'sum'           => rand(50,100), // จำนวนผู้เข้าชมเว็บไซต์ทั้งหมด
                'today'         => rand(10,50),// จำนวนผู้เข้าชมเว็บไซต์วันนี้
                'yesterday'     => $i,// จำนวนผู้เข้าชมเว็บไซต์เมื่อวาน
                'this_month'    => 0 ,// จำนวนผู้เข้าชมเว็บไซต์เดือนนี้
                'last_month'    => 0 ,// จำนวนผู้เข้าชมเว็บไซต์เดือนที่แล้ว
                'this_year'     => 0 ,// จำนวนผู้เข้าชมเว็บไซต์ปีนี้
            
        ];
        $response['result'] = ['data' => $data];
        return $this->respond($response);
    }

    public function countuser()
    {
        date_default_timezone_set("Asia/Bangkok");
        $m_model = new LOG_Count;
        $session = new LOG_Session;
        $log_session = $session->getList();
        $useronline = count($log_session);
        $data = $m_model->getList();
        $sum = count($data);
        $times=time();
        $time=date('d',$times);
        $today = 0;
        $yesterday = 0;
        $last_month = 0;
        $this_month = 0;
        $this_year = 0;
        $lastday = strtotime("yesterday", $times);
        $lastday = date('d',$lastday);
        $lastmonth = strtotime("-1 months", $times);
        $lastmonth = date('m',$lastmonth);
        $thismonth = date('m',$times);
        $thisyear = date('Y',$times);
        $term1 = 0;$term2 = 0;$term3 = 0;$term4 = 0;$term5 = 0;$term6 = 0;$term7 = 0;$term8 = 0;
        //term 1 ช่วงเวลา 06-09 term 2 ช่วงเวลา 10-12 term 3 ช่วงเวลา 13-15 term 4 ช่วงเวลา 16-18 term 5 ช่วงเวลา 19-21 term 6 ช่วงเวลา 22 - 24
        //term 7 ช่วงเวลา 01-03 term 8 ช่วงเวลา 04-06
        foreach($data as $item){
            $date = $item["LogDate"];
            $check = explode(" ",$date);
            $checklast = explode("-",$check[0]);
            $checktime = explode(":",$check[1]);

            if($checklast[2] == $time){
                $today+=1;
            }
            if($checklast[2] == $lastday){
                $yesterday+=1;
            }
            if($checklast[1] == $lastmonth){
                $last_month+=1;
            }
            if($checklast[1] == $thismonth){
                $this_month+=1;
            }
            if($checklast[0] == $thisyear){
                $this_year+=1;
            }
            if($checktime[0] == '07' || $checktime[0] == '08' || $checktime[0] == '09'){
                $term1 += 1;
            }
            if($checktime[0] == '10' || $checktime[0] == '11' || $checktime[0] == '12'){
                $term2 += 1;
            }
            if($checktime[0] == '13' || $checktime[0] == '14' || $checktime[0] == '15'){
                $term3 += 1;
            }
            if($checktime[0] == '16' || $checktime[0] == '17' || $checktime[0] == '18'){
                $term4 += 1;
            }
            if($checktime[0] == '19' || $checktime[0] == '20' || $checktime[0] == '21'){
                $term5 += 1;
            }
            if($checktime[0] == '22' || $checktime[0] == '23' || $checktime[0] == '00'){
                $term6 += 1;
            }
            if($checktime[0] == '01' || $checktime[0] == '02' || $checktime[0] == '03'){
                $term7 += 1;
            }
            if($checktime[0] == '04' || $checktime[0] == '05' || $checktime[0] == '06'){
                $term8 += 1;
            }
            // print_r($checklast);
            // echo $time;
        }
        // echo $date;
        $data = [
            'now'           => $useronline, // วันเวลาปัจจุบัน
            'sum'           => $sum, // จำนวนผู้เข้าชมเว็บไซต์ทั้งหมด
            'today'         => $today,// จำนวนผู้เข้าชมเว็บไซต์วันนี้
            'yesterday'     => $yesterday,// จำนวนผู้เข้าชมเว็บไซต์เมื่อวาน
            'this_month'    => $this_month ,// จำนวนผู้เข้าชมเว็บไซต์เดือนนี้
            'last_month'    => $last_month ,// จำนวนผู้เข้าชมเว็บไซต์เดือนที่แล้ว
            'this_year'     => $this_year ,// จำนวนผู้เข้าชมเว็บไซต์ปีนี้
            'term1'         => $term1 , // ช่วงเวลา 07-09
            'term2'         => $term2 , // ช่วงเวลา 10-12
            'term3'         => $term3 , // ช่วงเวลา 13-15
            'term4'         => $term4 , // ช่วงเวลา 16-18
            'term5'         => $term5 , // ช่วงเวลา 19-21
            'term6'         => $term6 , // ช่วงเวลา 22-24
            'term7'         => $term7 , // ช่วงเวลา 01-03
            'term8'         => $term8 , // ช่วงเวลา 04-06
        
        ];

        return $this->setResponseFormat('json')->respond([
            'Status' => "Success",
            'Code' => 200,
            'Data' => $data
        ],200,JSON_UNESCAPED_UNICODE);
    }

    public function testt( $page = "all")
    {
        $i = 1;

        $data = [
                'now'           => rand(1,10), // วันเวลาปัจจุบัน
                'sum'           => rand(50,100), // จำนวนผู้เข้าชมเว็บไซต์ทั้งหมด
                'today'         => rand(10,50),// จำนวนผู้เข้าชมเว็บไซต์วันนี้
                'yesterday'     => $i,// จำนวนผู้เข้าชมเว็บไซต์เมื่อวาน
                'this_month'    => 0 ,// จำนวนผู้เข้าชมเว็บไซต์เดือนนี้
                'last_month'    => 0 ,// จำนวนผู้เข้าชมเว็บไซต์เดือนที่แล้ว
                'this_year'     => 0 ,// จำนวนผู้เข้าชมเว็บไซต์ปีนี้
            
        ];
        $response['result'] = ['data' => $data];
        return $this->respond($response);
    }


}
