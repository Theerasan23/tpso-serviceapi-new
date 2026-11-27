<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\Utils_Model;
use App\Models\MT_Activity_Model;

class MT_Activity extends ResourceController
{
  public function __construct()
  {
    header('Content-Type: application/json; charset=utf-8');
  }

  protected $format = 'json';
  protected $schema = 'dbo';
  protected $table = 'MT_Activity';
  
  //GET
  public function index()
  {
    // $col = "Oid,ActivityCode,ActivityTitleTh,ActivityTitleEn,ActivityDetailTh,ActivityDetailEn";
    $m_model = new MT_Activity_Model;
    $data = $m_model->getList();
    $cnt = count($data);
    $u_model = new Utils_Model;
    $label = $u_model->getLabel($this->table, $this->schema);
    $action = ['add' => true, 'edit' => true, 'delete' => true, 'view' => true];
    $result['result'] = ['data' => $data, 'label' => $label, 'count' => $cnt, 'action' => $action];
    return $this->respond($result);
  }

  //GET
  public function getFront($slug = null)
  {
    $m_model = new MT_Activity_Model;
    $data = $m_model->getFront($slug);
    $cnt = count($data);
    $u_model = new Utils_Model;
    $label = $u_model->getLabel($this->table, $this->schema);
    $result = ['data' => $data, 'label' => $label, 'count' => $cnt];
    return $this->respond($result);
  }


  //GET
  public function new()
  {
    $m_model = new MT_Activity_Model();
    $data = $m_model->getNew();
    $u_model = new Utils_Model();
    $label = $u_model->getLabel($this->table, $this->schema);
    $result = ['data' => $data, 'label' => $label,];
    $output = ['result' => $result];
    return $this->respond($output);
  }

  //GET
  public function show($code = null)
  {
    $m_model = new MT_Activity_Model;
    $u_model = new Utils_Model;
    $label = $u_model->getLabel($this->table, $this->schema);
    $data = $m_model->getView($code);
    $result['result'] = ['data' => $data, 'label' => $label];
    return $this->respond($result);
  }

  //POST
  public function create()
  {
    $data = json_decode(file_get_contents('php://input'), true);

    /**** Save ข้อมูลลง Table หลัก ****/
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
            //   $obj->UploadFile($data['oid'],'MT_Activity',$file,$data[$file],null,$data['ActivityTitleTh']);
            // }
            // elseif ($upload_result['data']['file_extension'] == 'xlsx' || $upload_result['data']['file_extension'] == 'xls')
            // {
            //   $obj = new UploadExcel();
            //   $obj->UploadFile($data['oid'],'MT_Activity',$file,$data[$file],null,$data['ActivityTitleTh']);
            // }            
            // elseif ($upload_result['data']['file_extension'] == 'pdf')
            // {
            //   $obj = new UploadPdf();
            //   $obj->UploadFile($data['oid'],'MT_Activity',$file,$data[$file],null,$data['ActivityTitleTh']);
            // }           
          }
        }
      }
    }    

    $m_model = new MT_Activity_Model();
    $u_model = new Utils_Model();
    $oid = $data['Oid'];
    $key = $data['ActivityCode'];

    //Save Data
    try {
      if (isset($data['CreateTime'])) { unset($data['CreateTime']); }
      if (isset($data['EditTime'])) { unset($data['EditTime']); }
      if (isset($data['EditSeq'])) { unset($data['EditSeq']); }

      $save_result = $m_model->getInsert($data);
    } catch (\Exception $e) {
      $result = ['result' => 'error', 'message' => $e->getMessage()];
      return $this->respond($result);
    }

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
            //   $obj->UploadFile($data['oid'],'MT_Activity',$file,$data[$file],null,$data['ActivityTitleTh']);
            // }
            // elseif ($upload_result['data']['file_extension'] == 'xlsx' || $upload_result['data']['file_extension'] == 'xls')
            // {
            //   $obj = new UploadExcel();
            //   $obj->UploadFile($data['oid'],'MT_Activity',$file,$data[$file],null,$data['ActivityTitleTh']);
            // }            
            // elseif ($upload_result['data']['file_extension'] == 'pdf')
            // {
            //   $obj = new UploadPdf();
            //   $obj->UploadFile($data['oid'],'MT_Activity',$file,$data[$file],null,$data['ActivityTitleTh']);
            // }           
          }
        }
      }
    }    

    $m_model = new MT_Activity_Model;
    $u_model = new Utils_Model;
    $oid = $data['Oid'];

    //Save Data
    try {
      if (isset($data['Oid'])) { unset($data['Oid']); }
      if (isset($data['CreateTime'])) { unset($data['CreateTime']); }
      if (isset($data['CreateUserCode'])) { unset($data['CreateUserCode']); }
      if (isset($data['ActivityCode'])) { unset($data['ActivityCode']); }           

      if (! isset($data['EditSeq'])) { 
        $data['EditSeq'] = 0; }
      else {
        $data['EditSeq'] = $data['EditSeq'] + 1;
      }
      
      $data['EditTime'] = $u_model->getDateTime();
      $save_result = $m_model->getUpdate($key, $data);
    } catch (\Exception $e) {
      $result = ['result' => 'error', 'message' => $e->getMessage()];
      return $this->respond($result);
    }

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
  public function delete($key = null,$usercode = null)
  {
    $u_model = new Utils_Model;
    $m_model = new MT_Activity_Model;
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