<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\Utils_Model;
use App\Models\MT_User_Model;

class MT_User extends ResourceController
{

  public function __construct()
  {
    header('Content-Type: application/json; charset=utf-8');
  }

  protected $format = 'json';
  protected $schema = 'dbo';
  protected $table = 'MT_User';

  //GET
  public function index()
  {
    // $col = "Oid,UserCode,UserName,UserEmail,Phone,PositionName,ImgFile,UserPassword,IsActive,IsSuperUsers";
    $m_model = new MT_User_Model;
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
    $m_model = new MT_User_Model;
    $data = $m_model->getNew();
    $u_model = new Utils_Model;
    $label = $u_model->getLabel($this->table, $this->schema);
    $result = ['data' => $data, 'label' => $label];
    return $this->respond($result);
  }

  //GET
  public function show($code = null)
  {
    $m_model = new MT_User_Model;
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
    $files = ['ImgFile'];
    foreach ($files as $file) { // วนลูปเพื่อตรวจสอบว่ามีการ upload file หรือไม่
      if (isset($data[$file])) {
        if ($data[$file] != null) {
          $upload_result = (!empty($data[$file]) && strpos($data[$file], 'data:;base64,') === false) ? upload_file_function($data[$file]) : [];  // ถ้ามีการ upload file ให้ upload แล้วเก็บ path ลง database

          if ($upload_result["status"] == "1") {
            $data[$file] = $upload_result['data']['file_path'];

            // if ($upload_result['data']['file_extension'] == 'docx' || $upload_result['data']['file_extension'] == 'doc')
            // {
            //   $obj = new UploadDocx();
            //   $obj->UploadFile($data['oid'],'MT_User',$file,$data[$file],null,$data['UserName']);
            // }
            // elseif ($upload_result['data']['file_extension'] == 'xlsx' || $upload_result['data']['file_extension'] == 'xls')
            // {
            //   $obj = new UploadExcel();
            //   $obj->UploadFile($data['oid'],'MT_User',$file,$data[$file],null,$data['UserName']);
            // }            
            // elseif ($upload_result['data']['file_extension'] == 'pdf')
            // {
            //   $obj = new UploadPdf();
            //   $obj->UploadFile($data['oid'],'MT_User',$file,$data[$file],null,$data['UserName']);
            // }           
          }
        }
      }
    }

    $m_model = new MT_User_Model;
    $u_model = new Utils_Model;
    $oid = $data['Oid'];
    $key = $data['UserCode'];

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
    if ($save_result) {
      $ucode = isset($data['EditUserCode']) ? $data['EditUserCode'] : null;
      $logtype = 'INSERT';
      $table = $this->table;
      $keyCode = isset($key) ? $key : null;
      $u_model->getLogUserUpdate($ucode, $logtype, $table, $keyCode);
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
    $files = ['ImgFile'];
    foreach ($files as $file) { // วนลูปเพื่อตรวจสอบว่ามีการ upload file หรือไม่
      if (isset($data[$file])) {
        if ($data[$file] != null) {
          $upload_result = (!empty($data[$file]) && strpos($data[$file], 'data:;base64,') === false) ? upload_file_function($data[$file]) : [];  // ถ้ามีการ upload file ให้ upload แล้วเก็บ path ลง database

          if ($upload_result["status"] == "1") {
            $data[$file] = $upload_result['data']['file_path'];

            // if ($upload_result['data']['file_extension'] == 'docx' || $upload_result['data']['file_extension'] == 'doc')
            // {
            //   $obj = new UploadDocx();
            //   $obj->UploadFile($data['oid'],'MT_User',$file,$data[$file],null,$data['UserName']);
            // }
            // elseif ($upload_result['data']['file_extension'] == 'xlsx' || $upload_result['data']['file_extension'] == 'xls')
            // {
            //   $obj = new UploadExcel();
            //   $obj->UploadFile($data['oid'],'MT_User',$file,$data[$file],null,$data['UserName']);
            // }            
            // elseif ($upload_result['data']['file_extension'] == 'pdf')
            // {
            //   $obj = new UploadPdf();
            //   $obj->UploadFile($data['oid'],'MT_User',$file,$data[$file],null,$data['UserName']);
            // }           
          }
        }
      }
    }

    $m_model = new MT_User_Model;
    $u_model = new Utils_Model;
    $oid = $data['Oid'];
    $key = $data['UserCode'];

    //Save Data
    try {
      unset($data['Oid']);
      unset($data['CreateTime']);
      unset($data['CreateUserCode']);
      unset($data['UserCode']);
      $data['EditTime'] = $u_model->getDateTime();
      $data['EditSeq'] = $data['EditSeq'] + 1;
      $save_result = $m_model->getUpdate($key, $data);
    } catch (\Exception $e) {
      $result = ['result' => 'error', 'message' => $e->getMessage()];
      return $this->respond($result);
    }

    //LOG UPDATE
    if ($save_result) {
      $ucode = isset($data['EditUserCode']) ? $data['EditUserCode'] : null;
      $logtype = 'UPDATE';
      $table = $this->table;
      $keyCode = isset($key) ? $key : null;
      $u_model->getLogUserUpdate($ucode, $logtype, $table, $keyCode);
    }


    //SaveOK
    $result = ['result' => 'success'];
    return $this->respond($result);
  }

  //DELETE
  public function delete($key = null)
  {
    $u_model = new Utils_Model;
    $m_model = new MT_User_Model;
    $delete_result = $m_model->getDelete($key);
    if ($delete_result) {

      //LOG DELETE
      $ucode = isset($usercode) ? $usercode : null;
      $logtype = 'DELETE';
      $table = $this->table;
      $keyCode = isset($key) ? $key : null;
      $u_model->getLogUserUpdate($ucode, $logtype, $table, $keyCode);

      $result = ['result' => 'success'];
      return $this->respond($result);
    }
  }


  //LOGIN
  public function login()
  {
    // {
    //   "user":"su",
    //   "password":"1234"
    //   "ipadderss":"192.168.0.1"
    // }
    $value = json_decode(file_get_contents('php://input'), true);  //$this->request->getRawInput();
    $data = $value;

    if (!$data) {
      return $this->respond(['result' => 'error', 'message' => 'ข้อมูล JSON ไม่ถูกต้องหรือไม่พบข้อมูล']);
    }

    $user = isset($data['user']) ? $data['user'] : null;
    $pwd = isset($data['password']) ? $data['password'] : null;

    // Check for typo 'ipadderss' or correct 'ipaddress'
    $ip = isset($data['ipaddress']) ? $data['ipaddress'] : (isset($data['ipadderss']) ? $data['ipadderss'] : '');

    if (!$user || !$pwd) {
      return $this->respond(['result' => 'error', 'message' => 'กรุณาระบุ User และ Password']);
    }

    try {
      $m_model = new MT_User_Model;
      $data = $m_model->getLogin($user, $pwd, $ip);
      if ($data) {
        $result = ['result' => 'success', 'login' => $data];
      } else {
        $result = ['result' => 'fail', 'message' => 'ชื่อผู้ใช้งานหรือรหัสผ่านไม่ถูกต้อง'];
      }
    } catch (\Throwable $e) {
      $result = ['result' => 'error', 'message' => $e->getMessage()];
    }

    // --- DEBUG LOGGING ---
    try {
      $logMsg = date('Y-m-d H:i:s') . " | User: " . $user . " | PassMD5: " . md5($pwd) . " | IP: " . $ip . " | Result: " . ($result['result'] ?? 'unknown') . " | Message: " . ($result['message'] ?? 'none') . "\n";
      file_put_contents('../uploads/login_debug.txt', $logMsg, FILE_APPEND);
    } catch (\Throwable $ex) {
      // Ignore logging errors
    }
    // ---------------------

    return $this->respond($result);
  }

  //LOGOUT
  public function LogOut()
  {
    $data = json_decode(file_get_contents('php://input'), true);  //$this->request->getRawInput();
    $user = $data['user'];
    $m_model = new MT_User_Model();
    $execute_result = $m_model->getLogOut($user);
    $result = ['result' => 'fail'];
    if ($execute_result) {
      $result = ['result' => 'success'];
    }
    return $this->respond($result);
  }

  public function getUserLog($sttTime = "1900-01-01 00:00:00", $endTime = "2999-12-31 23:59:59")
  {
    $m_model = new MT_User_Model;
    $data = $m_model->getLogUser($sttTime, $endTime);
    return $this->respond($data);
  }
}
