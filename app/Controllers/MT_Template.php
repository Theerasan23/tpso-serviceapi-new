<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\Utils_Model;
use App\Models\MT_Template_Model;

class MT_Template extends ResourceController
{

  public function __construct()
  {
    header('Content-Type: application/json; charset=utf-8');
  }

  protected $format = 'json';
  protected $schema = 'dbo';
  protected $table = 'MT_Template';

  //GET
  public function index()
  {
    //$col = "Oid,PopupCode,PopupName,PopupDesign,PopupContent,PageDisplay,PublishStartTime,PublishEndTime,PublishUserCode";
    $m_model = new MT_Template_Model();
    $data = $m_model->getList();
    // $cnt = count($data);
    // $u_model = new Utils_Model;
    // $label = $u_model->getLabel($this->table, $this->schema);
    // $action = ['add' => true, 'edit' => true, 'delete' => true, 'view' => true];
    $result = $data;
    return $this->respond($result);
  }

  //GET
  public function show($key = null)
  {
    $m_model = new MT_Template_Model();
    $u_model = new Utils_Model;
    $label = $u_model->getLabel($this->table, $this->schema);
    $data = $m_model->getView($key);
    $result = ['data' => $data, 'label' => $label];
    return $this->respond($result);
  }  

  public function getFront()
  {
    $m_model = new MT_Template_Model;
    $data = $m_model->getFront();
    $cnt = count($data);
    $u_model = new Utils_Model;
    $result['data'] = $data;
    return $this->respond($result);
  }  


  //PUT
  public function update($key=null)
  {
    $data = json_decode(file_get_contents('php://input'), true);
    // print_r($data);

    $m_model = new MT_Template_Model();
    $u_model = new Utils_Model();

    //Save Data
    try {
      $save_result = $m_model->getUpdate($key,$data);
    } catch (\Exception $e) {
      $result = ['result' => 'error', 'message' => $e->getMessage()];
      return $this->respond($result);
    }

    //LOG UPDATE
    if ($save_result)
    {
      $ucode = isset($data['EditUserCode']) ? $data['EditUserCode'] : null;
      $logtype = 'UPDATE';
      $table = isset($this->table) ? $this->table : null;
      $keyCode = isset($key) ? $key : null;
      $u_model->getLogUserUpdate($ucode,$logtype,$table,$keyCode);
    }      

    //SaveOK
    $result = ['result' => 'success'];
    return $this->respond($result);
  } 
  
  //PUT
  public function updateLayout()
  {
    $data = json_decode(file_get_contents('php://input'), true);
    // print_r($data);

    $m_model = new MT_Template_Model();

    //Save Data
    try {
      $save_result = $m_model->getUpdateLayout($data);
    } catch (\Exception $e) {
      $result = ['result' => 'error', 'message' => $e->getMessage()];
      return $this->respond($result);
    }

    //SaveOK
    $result = ['result' => 'success'];
    return $this->respond($result);
  }    
}