<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\FlagTable\FG_ActivityType_Model;
use App\Models\FlagTable\FG_PublishStatus_Model;
use App\Models\FlagTable\FG_HtmlColor_Model;
use App\Models\FlagTable\FG_NewsCategoryType_Model;

class FlagData extends ResourceController
{
    public function __construct()
    {
      header('Content-Type: application/json; charset=utf-8');
      
      
    }
    
    public function ActivityType()
    {
        $m_model = new FG_ActivityType_Model;
        $arr_data = $m_model->getList();
        $arr_result = ['data'=>$arr_data];
        $result = ['result' => $arr_result];
        return $this->respond($result);
    }

    public function NewsCategoryType()
    {
        $m_model = new FG_NewsCategoryType_Model();
        $arr_data = $m_model->getList();
        $arr_result = ['data'=>$arr_data];
        $result = ['result' => $arr_result];
        return $this->respond($result);
    }        

    public function PublishStatus()
    {
        $m_model = new FG_PublishStatus_Model;
        $arr_data = $m_model->getList();
        $arr_result = ['data'=>$arr_data];
        $result = ['result' => $arr_result];
        return $this->respond($result);
    }

    public function HtmlColor()
    {
        $m_model = new FG_HtmlColor_Model;
        $arr_data = $m_model->getList();
        $arr_result = ['data'=>$arr_data];
        $result = ['result' => $arr_result];
        return $this->respond($result);
    }    

}