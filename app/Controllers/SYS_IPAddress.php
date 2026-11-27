<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\Utils_Model;
use App\Models\SYS_IPAddress_Model;

class SYS_IPAddress extends ResourceController
{
  protected $format = 'json';
  protected $schema = 'dbo';
  protected $table = 'SYS_IPAddress';

  public function __construct()
  {
    header('Content-Type: application/json; charset=utf-8');    
  }

  public function index($value=null,$type=null)
  {
    $m_model = new SYS_IPAddress_Model();
    $result = $m_model->getList();
    return $this->respond($result);
  }

  //GET
  public function show($key = null)
  {
    $u_model = new Utils_Model();
    $m_model = new SYS_IPAddress_Model();

    $label = $u_model->getLabel($this->table, $this->schema);
    $data = $m_model->getView($key);
    $result = ['data' => $data, 'label' => $label];
    return $this->respond($result);
  }

  //POST
  public function create()
  {
    $u_model = new Utils_Model;    
    $m_model = new SYS_IPAddress_Model();

    $data = json_decode(file_get_contents('php://input'), true);

    /**** Save ข้อมูลลง Table หลัก ****/
    //Save Data
    try {
      // unset($data['CreateTime']);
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
