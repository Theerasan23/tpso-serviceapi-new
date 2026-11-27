<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\Utils_Model;
use App\Models\MT_Faq_Model;
use App\Models\SYS_Config_Model;

class MT_Faq extends ResourceController
{

  public function __construct()
  {
    header('Content-Type: application/json; charset=utf-8');
  }

  protected $format = 'json';
  protected $schema = 'dbo';
  protected $table = 'MT_Faq';

  //GET
  public function index()
  {
    $m_model = new MT_Faq_Model();
    $sys_model = new SYS_Config_Model();
    $sys_data = $sys_model->getView("1"); 
    // echo $sys_data['FaqDisplayFormat'];

    $data = $m_model->getList();
    $cnt = count($data);
    $u_model = new Utils_Model;
    $label = $u_model->getLabel($this->table, $this->schema);
    $action = ['add' => true, 'edit' => true, 'delete' => true, 'view' => true];
    $result['result'] = ['faqdisplayformat'=>$sys_data['FaqDisplayFormat']
      ,'faqperpage'=>$sys_data['FaqPerPage']
      ,'data' => $data
      ,'label' => $label
      ,'count' => $cnt
      ,'action' => $action];
    return $this->respond($result);
  }

  //GET
  public function getFront($fagCode=null)
  {
    $m_model = new MT_Faq_Model();
    $sys_model = new SYS_Config_Model();
    $sys_data = $sys_model->getView("1"); 

    $tbl = "VW_MT_FaqPublish";
    $data = $m_model->getFront($fagCode);
    $cnt = count($data);
    $u_model = new Utils_Model;
    $label = $u_model->getLabel($tbl, $this->schema);
    $action = ['add' => true, 'edit' => true, 'delete' => true, 'view' => true];
    $result['result'] = ['faqdisplayformat'=>$sys_data['FaqDisplayFormat']
      ,'faqperpage'=>$sys_data['FaqPerPage']
      ,'data' => $data
      ,'label' => $label
      ,'count' => $cnt
      ,'action' => $action];
    return $this->respond($result);
  }  

  //GET
  public function new($isFagGroup=false,$isCategory=false)
  {
    $m_model = new MT_Faq_Model;
    $data = $m_model->getNew($isFagGroup,$isCategory);
    $u_model = new Utils_Model;
    $label = $u_model->getLabel($this->table, $this->schema);
    $result = ['data' => $data, 'label' => $label];
    return $this->respond($result);
  }

  //GET
  public function show($code = null)
  {
    $m_model = new MT_Faq_Model;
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
    $m_model = new MT_Faq_Model;
    $u_model = new Utils_Model;
    $oid = $data['Oid'];
    $key = $data['FaqCode'];

    //Save Data
    try {
      unset($data['CreateTime']);
      unset($data['EditTime']);
      unset($data['EditSeq']);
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

  //PUT
  public function update($key = null)
  {
    $value = json_decode(file_get_contents('php://input'), true);  //$this->request->getRawInput();

    /**** Save ข้อมูลลง Table หลัก ****/
    $data = $value;
    $m_model = new MT_Faq_Model;
    $u_model = new Utils_Model;
    $oid = $data['Oid'];
    $key = $data['FaqCode'];

    //Save Data
    try {
      unset($data['Oid']);
      unset($data['CreateTime']);
      unset($data['CreateUserCode']);
      unset($data['FaqCode']);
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
    $m_model = new MT_Faq_Model;
    $delete_result = $m_model->getDelete($key);
    if ($delete_result) {
      //DELETE LOG
      $ucode = isset($usercode) ? $usercode : null;
      $logtype = 'DELETE';
      $table = $this->table;
      $keyCode = isset($key) ? $key : null;
      $u_model->getLogUserUpdate($ucode,$logtype,$table,$keyCode);

      $result = ['result' => 'success'];
      return $this->respond($result);
    }
  }
}
