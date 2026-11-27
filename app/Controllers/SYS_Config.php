<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\Utils_Model;
use App\Models\SYS_Config_Model;

class SYS_Config extends ResourceController
{

  public function __construct()
  {
    header('Content-Type: application/json; charset=utf-8');
  }

  protected $format = 'json';
  protected $schema = 'dbo';
  protected $table = 'SYS_Config';

  //GET
  public function index()
  {
    $tbl = 'VW_SYS_Config';
    $m_model = new SYS_Config_Model;
    $data = $m_model->getList();
    $cnt = count($data);
    $u_model = new Utils_Model;
    $label = $u_model->getLabel($tbl, $this->schema);
    $action = ['add' => true, 'edit' => true, 'delete' => true, 'view' => true];
    $result['result'] = ['data' => $data, 'label' => $label, 'count' => $cnt, 'action' => $action];
    return $this->respond($result);
  }

  //GET
  // public function new($isCategory=false)
  // {
  //   $m_model = new MT_Job_Model;
  //   $data = $m_model->getNew($isCategory);
  //   $u_model = new Utils_Model;
  //   $label = $u_model->getLabel($this->table, $this->schema);
  //   $result = ['data' => $data, 'label' => $label];
  //   $output = ['result' => $result];
  //   return $this->respond($output);
  // }

  //GET
  public function show($key = null)
  {
    $m_model = new SYS_Config_Model;
    $u_model = new Utils_Model;
    $label = $u_model->getLabel($this->table, $this->schema);
    $data = $m_model->getView($key);
    $result = ['data' => $data, 'label' => $label];
    return $this->respond($result);
  }

  //POST
  // public function create()
  // {
  //   $value = json_decode(file_get_contents('php://input'), true);

  //   /**** Save ข้อมูลลง Table หลัก ****/
  //   $data = $value;
  //   $m_model = new MT_Job_Model;
  //   $u_model = new Utils_Model;
  //   $oid = $data['Oid'];
  //   $key = $data['JobCode'];

  //   //Save Data
  //   try {
  //     unset($data['CreateTime']);
  //     unset($data['EditTime']);
  //     unset($data['EditSeq']);
  //     $save_result = $m_model->getInsert($data);
  //   } catch (\Exception $e) {
  //     $result = ['result' => 'error', 'message' => $e->getMessage()];
  //     return $this->respond($result);
  //   }

  //   //SaveOK
  //   $result = ['result' => 'success'];
  //   return $this->respond($result);
  // }

  //PUT
  public function update($key = null)
  {
    $value = json_decode(file_get_contents('php://input'), true);  //$this->request->getRawInput();

    /**** Save ข้อมูลลง Table หลัก ****/
    $data = $value;
    $m_model = new SYS_Config_Model;
    $u_model = new Utils_Model;
    $oid = $data['Oid'];
    $key = $data['ConfigCode'];

    //Save Data
    try {
      unset($data['Oid']);
      unset($data['CreateTime']);
      unset($data['CreateUserCode']);
      unset($data['ConfigCode']);
      $data['EditTime'] = $u_model->getDateTime();
      $data['EditSeq'] = $data['EditSeq'] + 1;
      $save_result = $m_model->getUpdate($key, $data);
    } catch (\Exception $e) {
      $result = ['result' => 'error', 'message' => $e->getMessage()];
      return $this->respond($result);
    }

    //SaveOK
    $result = ['result' => 'success'];
    return $this->respond($result);
  }

  //DELETE
  // public function delete($key = null)
  // {
  //   $m_model = new MT_Job_Model;
  //   $delete_result = $m_model->getDelete($key);
  //   if ($delete_result) {
  //     $result = ['result' => 'success'];
  //     return $this->respond($result);
  //   }
  // }
}
