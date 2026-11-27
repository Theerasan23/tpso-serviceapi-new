<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\Utils_Model;
use App\Models\MT_Forum_Model;

class MT_Forum extends ResourceController
{

  public function __construct()
  {
    header('Content-Type: application/json; charset=utf-8');
  }

  protected $format = 'json';
  protected $schema = 'dbo';
  protected $table = 'MT_Forum';

  //GET
  public function index()
  {
    // $tbl = 'VW_MT_Forum';
    $m_model = new MT_Forum_Model;
    $data = $m_model->getList();    
    $cnt = count($data);
    $u_model = new Utils_Model;
    $label = $u_model->getLabel($this->table, $this->schema);
    $action = ['add' => true, 'edit' => true, 'delete' => true, 'view' => true];
    $result['result'] = ['data' => $data, 'label' => $label, 'count' => $cnt, 'action' => $action];
    return $this->respond($result);
  }

  //GET
  public function new($isCategory=false)
  {
    $m_model = new MT_Forum_Model;
    $data = $m_model->getNew($isCategory);
    $u_model = new Utils_Model;
    $label = $u_model->getLabel($this->table, $this->schema);
    $result = ['data' => $data, 'label' => $label];
    $output = ['result' => $result];
    return $this->respond($output);
  }

  //GET
  public function newForum()
  {
    $m_model = new MT_Forum_Model;
    $value = json_decode(file_get_contents('php://input'), true);
    $parentCode = $value['parentcode'];
    $guestEmail = $value['guestemail'];
    $guestName = $value['guestname'];

    $data = $m_model->getNewForum($parentCode,$guestEmail,$guestName);
    $u_model = new Utils_Model;
    $label = $u_model->getLabel($this->table, $this->schema);
    $result = ['data' => $data, 'label' => $label];
    $output = ['result' => $result];
    return $this->respond($output);
  }

  //GET
  public function show($code = null)
  {
    $m_model = new MT_Forum_Model;
    $u_model = new Utils_Model;
    $label = $u_model->getLabel($this->table, $this->schema);
    $data = $m_model->getView($code);
    $result = ['data' => $data, 'label' => $label];
    return $this->respond($result);
  }

  //POST
  public function create()
  {
    $value = json_decode(file_get_contents('php://input'), true);

    /**** Save ข้อมูลลง Table หลัก ****/
    $data = $value;
    $m_model = new MT_Forum_Model;
    $u_model = new Utils_Model;
    // $oid = $data['Oid'];
    // $key = $data['ForumCode'];

    //Save Data
    try {
      if (isset($data['CreateTime'])) {unset($data['CreateTime']);}
      if (isset($data['EditTime'])) {unset($data['EditTime']);}
      if (isset($data['EditSeq'])) {unset($data['EditSeq']);}

      $save_result = $m_model->getInsert($data);
    } catch (\Exception $e) {
      $result = ['result' => 'error', 'message' => $e->getMessage()];
      return $this->respond($result);
    }

    //LOG INSERT
    if ($save_result)
    {
      $ucode = isset($data['EditUserCode']) ? $data['EditUserCode'] : null;
      $logtype = 'INSERT';
      $table = $this->table;
      $keyCode = isset($key) ? $key : null;
      $u_model->getLogUserUpdate($ucode,$logtype,$table,$keyCode);
    }


    //SaveOK
    $result = ['result' => 'success'];
    return $this->respond($result);
  }

  public function createfront()
  {
    $value = json_decode(file_get_contents('php://input'), true);

    /**** Save ข้อมูลลง Table หลัก ****/
    $data = $value;
    $m_model = new MT_Forum_Model;
    $u_model = new Utils_Model;
    // $oid = $data['Oid'];
    // $key = $data['ForumCode'];

    //Save Data
    try {
      if (isset($data['CreateTime'])) {unset($data['CreateTime']);}
      if (isset($data['EditTime'])) {unset($data['EditTime']);}
      if (isset($data['EditSeq'])) {unset($data['EditSeq']);}

      $save_result = $m_model->getInsert($data);
    } catch (\Exception $e) {
      $result = ['result' => 'error', 'message' => $e->getMessage()];
      return $this->respond($result);
    }

    //SaveOK
    $result = ['result' => 'success'];
    return $this->respond($result);
  }  

  //PUT
  public function update($key = null)
  {
    $value = json_decode(file_get_contents('php://input'), true);  //$this->request->getRawInput();

    /**** Save ข้อมูลลง Table หลัก ****/
    $data = $value;
    $m_model = new MT_Forum_Model;
    $u_model = new Utils_Model;
    $oid = $data['Oid'];
    $key = $data['ForumCode'];

    //Save Data
    try {
      unset($data['Oid']);
      unset($data['CreateTime']);
      unset($data['CreateUserCode']);
      unset($data['ForumCode']);
      $data['EditTime'] = $u_model->getDateTime();
      $data['EditSeq'] = $data['EditSeq'] + 1;
      $save_result = $m_model->getUpdate($key, $data);
    } catch (\Exception $e) {
      $result = ['result' => 'error', 'message' => $e->getMessage()];
      return $this->respond($result);
    }

    //LOG UPDATE
    if ($save_result)
    {
      $ucode = isset($data['EditUserCode']) ? $data['EditUserCode'] : null;
      $logtype = 'UPDATE';
      $table = $this->table;
      $keyCode = isset($key) ? $key : null;
      $u_model->getLogUserUpdate($ucode,$logtype,$table,$keyCode);
    }       

    //SaveOK
    $result = ['result' => 'success'];
    return $this->respond($result);
  }

  //DELETE
  public function delete($key = null,$usercode=null)
  {
    $u_model = new Utils_Model;
    $m_model = new MT_Forum_Model;
    
    $delete_result = $m_model->getDelete($key);
    if ($delete_result) {
      //LOG DELETE
      $ucode = isset($usercode) ? $usercode : null;
      $logtype = 'DELETE';
      $table = $this->table;
      $keyCode = isset($key) ? $key : null;
      $u_model->getLogUserUpdate($ucode,$logtype,$table,$keyCode);

      $result = ['result' => 'success'];
      return $this->respond($result);
    }
  }
  
  //POST
  public function SaveReply()
  {
    // {
    //   "ForumCode": null,
    //   "GuestEmail": null,
    //   "GuestName": null,
    //   "Comments": null
    // }
    $value = json_decode(file_get_contents('php://input'), true);

    /**** Save ข้อมูลลง Table หลัก ****/
    $data = $value;
    $m_model = new MT_Forum_Model();
    $save_result = false;
    $result = [];
    
    //Save Data
    try {
      $save_result = $m_model->getInsertReply($data);
    } catch (\Exception $e) {
      $result = ['result' => 'error', 'message' => $e->getMessage()];
      return $this->respond($result);
    }    

    //SaveOK
    if ($save_result) {
      $result = ['result' => 'success'];      
    }
    return $this->respond($result);    
  }  

  //POST
  public function SaveLike()
  {
    // {
    //   "ForumCode": null,
    //   "GuestEmail": null,
    //   "GuestName": null
    // }
    $value = json_decode(file_get_contents('php://input'), true);

    /**** Save ข้อมูลลง Table หลัก ****/
    $data = $value;
    $m_model = new MT_Forum_Model();
    $save_result = false;
    $result = [];
    
    //Save Data
    try {
      $save_result = $m_model->getInsertLike($data);
    } catch (\Exception $e) {
      $result = ['result' => 'error', 'message' => $e->getMessage()];
      return $this->respond($result);
    }    

    //SaveOK
    if ($save_result) {
      $result = ['result' => 'success'];      
    }
    return $this->respond($result);    
  }    
  
  //GET
  public function getFront($key=null)
  {
    $m_model = new MT_Forum_Model();
    $data = $m_model->getFront($key);
    $result = ['data' => $data];
    return $this->respond($result);    
  }

  public function SetReplyActive($oid)
  {
    $m_model = new MT_Forum_Model();

    $data = json_decode(file_get_contents('php://input'), true);
    // {    
    //   "isactive":1
    // }
    $active = $data['isactive'];
    $save_result = $m_model->getActiveReply($oid,$active);
    // $result = ['result' => 'fail'];
    if ($save_result)
    {
      $result = ['result' => 'success'];
    }
    return $this->respond($result);    

  }

  public function DeleteReply($oid)
  {
    $m_model = new MT_Forum_Model();
    $save_result = $m_model->getDeleteReply($oid);
    $result = ['result' => 'fail'];
    if ($save_result)
    {
      $result = ['result' => 'success'];
    }
    return $this->respond($result);     
  }
  
}
