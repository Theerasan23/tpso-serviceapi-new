<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\Utils_Model;
use App\Models\MT_Permission_Model;

class MT_Permission extends ResourceController
{

  public function __construct()
  {
    header('Content-Type: application/json; charset=utf-8');
  }

  protected $format = 'json';
  protected $schema = 'dbo';
  protected $table = 'MT_Permission';

  //GET
  public function index()
  {
    // $col = "LineOid,RoleCode,MenuCode,PermisView,PermisCreate,PermisEdit,PermisDelete,PermisPublish";
    $m_model = new MT_Permission_Model;
    $data = $m_model->getList();
    $cnt = count($data);
    $u_model = new Utils_Model;
    $label = $u_model->getLabel($this->table, $this->schema);
    $action = ['add' => true, 'edit' => true, 'delete' => true, 'view' => true];
    $result['result'] = ['data' => $data, 'label' => $label, 'count' => $cnt, 'action' => $action];
    return $this->respond($result);
  }

  //GET
  public function CheckUserPermission($UserCode,$MenuCode){
    $m_model = new MT_Permission_Model;
    $data = $m_model->getCheckUserPermission($UserCode,$MenuCode);
    return $this->respond($data);
  }

  //GET
  public function show($code = null)
  {
    $m_model = new MT_Permission_Model;
    $u_model = new Utils_Model;
    $label = $u_model->getLabel($this->table, $this->schema);
    $data = $m_model->getView($code);
    $result = ['data' => $data, 'label' => $label];
    return $this->respond($result);
  }

  //PUT
  public function update($key = null)
  {
    $value = json_decode(file_get_contents('php://input'), true);  //$this->request->getRawInput();
    //$value = file_get_contents('php://input');  //$this->request->getRawInput();
    // print_r($value);
    // return;

    /**** Save ข้อมูลลง Table หลัก ****/
    $data = $value['data'];
    $m_model = new MT_Permission_Model;
    $u_model = new Utils_Model;

    //Save Data
    try {
      $save_result = $m_model->getSaveBatch($key, $data);
    } catch (\Exception $e) {
      $result = ['result' => 'error', 'message' => $e->getMessage()];
      return $this->respond($result);
    }

    //SaveOK
    $result = ['result' => 'success'];
    return $this->respond($result);
  }

  public function getPermission($MenuCode=null)
  {
    $m_model = new MT_Permission_Model;
    $id = getallheaders()['Logid'];
    $data = $m_model->getCheckLogID($id);
    $result = [];
    if ($data)
    {
      $usercode = $data['UserCode'];
      $result = $m_model->getCheckUserPermission($usercode);
    }
    return $this->respond($result);
  }

}
