<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\Utils_Model;
use App\Models\MT_Infographic_Model;

class MT_Infographic extends ResourceController
{

  public function __construct()
  {
    header('Content-Type: application/json; charset=utf-8');        
  }

  protected $format = 'json';
  protected $schema = 'dbo';
  protected $table = 'MT_Infographic';

  //GET
  public function index()
  {
    $tbl = 'VW_MT_Infographic';
    $m_model = new MT_Infographic_Model;
    $data = $m_model->getList();
    $cnt = count($data);
    $u_model = new Utils_Model;
    $label = $u_model->getLabel($tbl, $this->schema);
    $action = ['add' => true, 'edit' => true, 'delete' => true, 'view' => true];
    $result['result'] = ['data' => $data, 'label' => $label, 'count' => $cnt, 'action' => $action];
    return $this->respond($result);
  }

  //GET
  public function getFront($key = null)
  {
    $tbl = 'VW_MT_InfographicFront';
    $m_model = new MT_Infographic_Model;
    $data = $m_model->getFront($key);
    $cnt = count($data);
    $u_model = new Utils_Model;
    $label = $u_model->getLabel($tbl, $this->schema);
    $action = ['add' => true, 'edit' => true, 'delete' => true, 'view' => true];
    $result = ['data' => $data, 'label' => $label, 'action' => $action];
    $output = ['result' => $result];
    return $this->respond($output);
  }  

  //GET
  public function new($isCategory=false)
  {
    $m_model = new MT_Infographic_Model;
    $data = $m_model->getNew($isCategory);
    $u_model = new Utils_Model;
    $label = $u_model->getLabel($this->table, $this->schema);
    $result = ['data' => $data, 'label' => $label];
    $output = ['result' => $result];
    return $this->respond($output);
  }

  //GET
  public function show($code = null)
  {
    $m_model = new MT_Infographic_Model;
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

    $files = ['ImgFile','AttachFile'];
    foreach ($files as $file) { // วนลูปเพื่อตรวจสอบว่ามีการ upload file หรือไม่
      if(isset($data[$file])){
        if ($data[$file] != null) {
          $upload_result = (!empty($data[$file]) && strpos($data[$file], 'data:;base64,') === false) ? upload_file_function($data[$file]) : [];  // ถ้ามีการ upload file ให้ upload แล้วเก็บ path ลง database

          if ($upload_result["status"] == "1") {
            $data[$file] = $upload_result['data']['file_path'];

            // if ($upload_result['data']['file_extension'] == 'docx' || $upload_result['data']['file_extension'] == 'doc')
            // {
            //   $obj = new UploadDocx();
            //   $obj->UploadFile($data['oid'],'MT_Infographic',$file,$data[$file],null,$data['InfographicName']);
            // }
            // elseif ($upload_result['data']['file_extension'] == 'xlsx' || $upload_result['data']['file_extension'] == 'xls')
            // {
            //   $obj = new UploadExcel();
            //   $obj->UploadFile($data['oid'],'MT_Infographic',$file,$data[$file],null,$data['InfographicName']);
            // }            
            // elseif ($upload_result['data']['file_extension'] == 'pdf')
            // {
            //   $obj = new UploadPdf();
            //   $obj->UploadFile($data['oid'],'MT_Infographic',$file,$data[$file],null,$data['InfographicName']);
            // }           
          }
        }
      }
    }  

    $m_model = new MT_Infographic_Model;
    $u_model = new Utils_Model;
    $oid = $data['Oid'];
    $key = $data['InfographicCode'];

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

    $files = ['ImgFile','AttachFile'];
    foreach ($files as $file) { // วนลูปเพื่อตรวจสอบว่ามีการ upload file หรือไม่
      if(isset($data[$file])){
        if ($data[$file] != null) {
          $upload_result = (!empty($data[$file]) && strpos($data[$file], 'data:;base64,') === false) ? upload_file_function($data[$file]) : [];  // ถ้ามีการ upload file ให้ upload แล้วเก็บ path ลง database

          if ($upload_result["status"] == "1") {
            $data[$file] = $upload_result['data']['file_path'];

            // if ($upload_result['data']['file_extension'] == 'docx' || $upload_result['data']['file_extension'] == 'doc')
            // {
            //   $obj = new UploadDocx();
            //   $obj->UploadFile($data['oid'],'MT_Infographic',$file,$data[$file],null,$data['InfographicName']);
            // }
            // elseif ($upload_result['data']['file_extension'] == 'xlsx' || $upload_result['data']['file_extension'] == 'xls')
            // {
            //   $obj = new UploadExcel();
            //   $obj->UploadFile($data['oid'],'MT_Infographic',$file,$data[$file],null,$data['InfographicName']);
            // }            
            // elseif ($upload_result['data']['file_extension'] == 'pdf')
            // {
            //   $obj = new UploadPdf();
            //   $obj->UploadFile($data['oid'],'MT_Infographic',$file,$data[$file],null,$data['InfographicName']);
            // }           
          }
        }
      }
    }  
    
    $m_model = new MT_Infographic_Model;
    $u_model = new Utils_Model;
    $oid = $data['Oid'];
    $key = $data['InfographicCode'];

    //Save Data
    try {
      unset($data['Oid']);
      unset($data['CreateTime']);
      unset($data['CreateUserCode']);
      unset($data['InfographicCode']);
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
  public function delete($key = null)
  {
    $u_model = new Utils_Model;
    $m_model = new MT_Infographic_Model;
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

  public function getFrontCategory()
  {
    $m_model = new MT_Infographic_Model;
    $data = $m_model->getFrontCategory();
    $result['result'] = ['data' => $data];
    return $this->respond($result);
  }

  public function getFront2($Category = null)
  {
    $tbl = 'VW_MT_InfographicFront';
    $m_model = new MT_Infographic_Model;
    $data = $m_model->getFront2($Category);
    $cnt = count($data);
    $u_model = new Utils_Model;
    $label = $u_model->getLabel($tbl, $this->schema);
    $action = ['add' => true, 'edit' => true, 'delete' => true, 'view' => true];
    $result = ['data' => $data, 'label' => $label, 'action' => $action];
    $output = ['result' => $result];
    return $this->respond($output);
  }    
}
