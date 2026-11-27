<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\SYS_FindFile_Model;

class SYS_FindFile extends ResourceController
{

  public function __construct()
  {
    header('Content-Type: application/json; charset=utf-8');
  }

  //GET
  public function index($value=null,$type=null)
  {
    $m_model = new SYS_FindFile_Model();
    $result = $m_model->getList($value,$type);
    return $this->respond($result);
  }

  //POST
  public function create()
  {
    $data = json_decode(file_get_contents('php://input'), true);

    $m_model = new SYS_FindFile_Model();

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

    //SaveOK
    $result = ['result' => 'success'];
    return $this->respond($result);
  }
}