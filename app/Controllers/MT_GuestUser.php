<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\Utils_Model;
use App\Models\MT_GuestUser_Model;

class MT_GuestUser extends ResourceController
{
  public function __construct()
  {
    header('Content-Type: application/json; charset=utf-8');
  }

  protected $format = 'json';
  protected $schema = 'dbo';
  protected $table = 'MT_GuestUser';

  //GET
  public function index()
  {
    $m_model = new MT_GuestUser_Model;
    $data = $m_model->getList();
    $cnt = count($data);
    $u_model = new Utils_Model;
    $label = $u_model->getLabel($this->table, $this->schema);
    $action = ['add' => true, 'edit' => true, 'delete' => true, 'view' => true];
    $result['result'] = ['data' => $data, 'label' => $label, 'count' => $cnt, 'action' => $action];
    return $this->respond($result);
  }

  //GET
  public function new()
  {
    $m_model = new MT_GuestUser_Model;
    $data = $m_model->getNew();
    $u_model = new Utils_Model;
    $label = $u_model->getLabel($this->table, $this->schema);
    $result['result'] = ['data' => $data, 'label' => $label];
    return $this->respond($result);
  }

  //GET
  public function show($code = null)
  {
    $m_model = new MT_GuestUser_Model;
    $u_model = new Utils_Model;
    $label = $u_model->getLabel($this->table, $this->schema);
    $data = $m_model->getView($code);
    $result = ['data' => $data, 'label' => $label];
    return $this->respond($result);
  }

  public function saveGuest()
  {
    $data = json_decode(file_get_contents('php://input'), true);
    $m_model = new MT_GuestUser_Model;
    $u_model = new Utils_Model;
    //Save Data
    try {
      $save_result = $m_model->getInsert($data);
    } catch (\Exception $e) {
      $result = ['result' => 'error', 'message' => $e->getMessage()];
      return $this->respond($result);
    }

    //SaveOK
    $result = ['result' => 'success'];
    return $this->respond($result);    

  }

  //POST
  public function create()
  {
    // {
    //   "GuestEmail": null,
    //   "GuestName": null,
    //   "GuestPwd": null
    // }
    $data = json_decode(file_get_contents('php://input'), true);

    /**** Save ข้อมูลลง Table หลัก ****/
    $m_model = new MT_GuestUser_Model;
    $u_model = new Utils_Model;
    // $oid = $data['Oid'];
    // $key = $data['GuestEmail'];

    //Save Data
    try {
      $save_result = $m_model->getInsert($data);
    } catch (\Exception $e) {
      $result = ['result' => 'error', 'message' => $e->getMessage()];
      return $this->respond($result);
    }

    //SaveOK
    $result = ['result' => 'success'];
    return $this->respond($result);
  }



  //DELETE
  public function delete($key = null)
  {
    $m_model = new MT_GuestUser_Model;
    $delete_result = $m_model->getDelete($key);
    if ($delete_result) {
      $result = ['result' => 'success'];
      return $this->respond($result);
    }
  }

  //LOGIN
  public function login()
  {
    // {
    //   "user":"aa@hotmail.com",
    //   "password":"1234"
    // }    
    $m_model = new MT_GuestUser_Model;
    $data = json_decode(file_get_contents('php://input'), true);
    $key = $data['user'];
    $pwd = $data['password'];
    
    $result = [];
    $data = $m_model->getLogin($key,$pwd);
    if ($data)
    {
      $result = $data;  //['result'=>'success','login'=>$data];
    }
    else{
      $result['result'] = 'fail';
    }
    return $this->respond($result);
    
  }  

}