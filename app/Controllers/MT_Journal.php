<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\Utils_Model;
use App\Models\MT_Journal_Model;

class MT_Journal extends ResourceController
{

  public function __construct()
  {
    header('Content-Type: application/json; charset=utf-8');
  }

  protected $format = 'json';
  protected $schema = 'dbo';
  protected $table = 'MT_Journal';

  //GET
  public function index()
  {
    $tbl = 'VW_MT_Journal';
    $m_model = new MT_Journal_Model;
    $data = $m_model->getList();
    $cnt = count($data);
    $u_model = new Utils_Model;
    $label = $u_model->getLabel($tbl, $this->schema);
    $action = ['add' => true, 'edit' => true, 'delete' => true, 'view' => true];
    $result['result'] = ['data' => $data, 'label' => $label, 'count' => $cnt, 'action' => $action];
    return $this->respond($result);
  }

  //GET
  public function getFront($slug = null)
  {
    $tbl = 'VW_MT_JournalFront';
    $m_model = new MT_Journal_Model;
    $data = $m_model->getFront($slug);
    $cnt = count($data);
    $u_model = new Utils_Model;
    $label = $u_model->getLabel($tbl, $this->schema);
    $action = ['add' => true, 'edit' => true, 'delete' => true, 'view' => true];
    $result = ['data' => $data, 'label' => $label, 'action' => $action];
    $output = ['result' => $result];
    return $this->respond($output);
  }

  //GET
  public function new($isCategory = false)
  {
    $m_model = new MT_Journal_Model;
    $data = $m_model->getNew($isCategory);
    $u_model = new Utils_Model;
    $label = $u_model->getLabel($this->table, $this->schema);
    $action = ['add' => true, 'edit' => true, 'delete' => true, 'view' => true];
    $result = ['data' => $data, 'label' => $label, 'action' => $action];
    $output = ['result' => $result];
    return $this->respond($output);
  }

  //GET
  public function show($code = null)
  {
    $m_model = new MT_Journal_Model;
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
            //   $obj->UploadFile($data['oid'],'MT_Journal',$file,$data[$file],null,$data['JournalTitle']);
            // }
            // elseif ($upload_result['data']['file_extension'] == 'xlsx' || $upload_result['data']['file_extension'] == 'xls')
            // {
            //   $obj = new UploadExcel();
            //   $obj->UploadFile($data['oid'],'MT_Journal',$file,$data[$file],null,$data['JournalTitle']);
            // }            
            // elseif ($upload_result['data']['file_extension'] == 'pdf')
            // {
            //   $obj = new UploadPdf();
            //   $obj->UploadFile($data['oid'],'MT_Journal',$file,$data[$file],null,$data['JournalTitle']);
            // }           
          }
        }
      }
    }  


    $m_model = new MT_Journal_Model;
    $u_model = new Utils_Model;
    $oid = $data['Oid'];
    $key = $data['JournalCode'];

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


  // PUT / POST
  public function update($key = null)
  {
      $rawInput = file_get_contents('php://input');
      $data     = json_decode($rawInput, true);
      if (is_string($data)) { $data = json_decode($data, true); }
      if (!is_array($data)) {
          return $this->respond(['result' => 'error', 'message' => 'Invalid Data Format'], 400);
      }

      // จัดการไฟล์
      $files = ['ImgFile', 'AttachFile'];
      foreach ($files as $file) {
          if (isset($data[$file]) && !empty($data[$file])) {
              $isBase64 = (
                  strpos($data[$file], 'data:')    !== false &&
                  strpos($data[$file], ';base64,') !== false
              );
              if ($isBase64) {
                  $upload_result = upload_file_function($data[$file]);
                  if (isset($upload_result['status']) && $upload_result['status'] == '1') {
                      $data[$file] = $upload_result['data']['file_path'];
                  }
              }
          }
      }

      // ─────────────────────────────────────────────────
      // แปลง datetime จาก HTML input (ISO 8601 มี T)
      // → SQL Server datetime format (มีช่องว่าง ไม่มี T)
      // ตัวอย่าง: "2025-12-03T11:45"     → "2025-12-03 11:45:00"
      //           "2990-12-31T23:59:59"   → "2990-12-31 23:59:59"
      // ─────────────────────────────────────────────────
      $datetimeFields = ['PublishStartTime', 'PublishEndTime'];
      foreach ($datetimeFields as $field) {
          if (!empty($data[$field])) {
              // แทนที่ T ด้วย space
              $val = str_replace('T', ' ', $data[$field]);
              // เติม :00 ถ้าไม่มี seconds (length = 16 คือ "YYYY-MM-DD HH:MM")
              if (strlen($val) === 16) {
                  $val .= ':00';
              }
              $data[$field] = $val;
          }
      }

      $m_model   = new MT_Journal_Model;
      $u_model   = new Utils_Model;
      $journalKey = $data['JournalCode'] ?? $key;
      $editSeq    = isset($data['EditSeq']) ? (int)$data['EditSeq'] : 0;
      $editUser   = $data['EditUserCode'] ?? null;

      // ลบ fields ที่ไม่มีในตาราง MT_Journal
      $exclude = [
          'Oid', 'JournalCode', 'CreateTime', 'CreateUserCode', 'UserCode',
      ];
      foreach ($exclude as $f) {
          unset($data[$f]);
      }

      // เตรียมข้อมูลอัปเดตระบบ
      $data['EditTime'] = $u_model->getDateTime();
      $data['EditSeq']  = $editSeq + 1;

      try {
          $save_result = $m_model->getUpdate($journalKey, $data);
          if ($save_result) {
              $u_model->getLogUserUpdate($editUser, 'UPDATE', $this->table, $journalKey);
              return $this->respond(['result' => 'success']);
          }
          return $this->respond(['result' => 'error', 'message' => 'Update failed'], 500);
      } catch (\Exception $e) {
          return $this->respond(['result' => 'error', 'message' => $e->getMessage()], 500);
      }
  }

/*
 //PUT หรือ POST 
 public function update($key = null)
{
    $rawInput = file_get_contents('php://input');
    $data = json_decode($rawInput, true);
    if (is_string($data)) { $data = json_decode($data, true); }

    if (!is_array($data)) {
        return $this->respond(['result' => 'error', 'message' => 'Invalid Data Format'], 400);
    }

    // จัดการไฟล์
    $files = ['ImgFile','AttachFile'];
    foreach ($files as $file) {
      if(isset($data[$file]) && !empty($data[$file])){
          $isBase64 = (strpos($data[$file], 'data:') !== false && strpos($data[$file], ';base64,') !== false);
          if ($isBase64) {
              $upload_result = upload_file_function($data[$file]);
              if (isset($upload_result["status"]) && $upload_result["status"] == "1") {
                  $data[$file] = $upload_result['data']['file_path'];
              }
          }
      }
    }  
    
    $m_model = new MT_Journal_Model;
    $u_model = new Utils_Model;

    $journalKey = $data['JournalCode'] ?? $key; 
    $editSeq = isset($data['EditSeq']) ? (int)$data['EditSeq'] : 0;
    $editUser = $data['EditUserCode'] ?? null;

    // --- [จุดสำคัญ] ลบฟิลด์ที่ไม่ได้อยู่ในตาราง MT_Journal จริงๆ ---
    // UserCode คือตัวปัญหาที่ทำให้เกิด Error 500 รอบล่าสุด
    $exclude = [
        'Oid', 'JournalCode', 'CreateTime', 'CreateUserCode', 'UserCode'//,    
        // // ลบออกเพราะ SQL แจ้งว่าไม่มีคอลัมน์นี้
        //'ApiStatus',   // ถ้า Error ตัวนี้ต่อ ให้เก็บไว้ใน list นี้
        //'JournalAuthor'// ถ้า Error ตัวนี้ต่อ ให้เก็บไว้ใน list นี้
    ];

    foreach ($exclude as $f) {
        unset($data[$f]);
    }

    // เตรียมข้อมูลอัปเดตระบบ
    $data['EditTime'] = $u_model->getDateTime();
    $data['EditSeq'] = $editSeq + 1;

    try {
        $save_result = $m_model->getUpdate($journalKey, $data);
        
        if ($save_result) {
            $u_model->getLogUserUpdate($editUser, 'UPDATE', $this->table, $journalKey);
            return $this->respond(['result' => 'success']);
        }
        return $this->respond(['result' => 'error', 'message' => 'Update failed'], 500);

    } catch (\Exception $e) {
        return $this->respond(['result' => 'error', 'message' => $e->getMessage()], 500);
    }
}
*/

/*
  public function update($key = null)
  {
    $rawInput = file_get_contents('php://input');
    $data = json_decode($rawInput, true);
    if (is_string($data)) { $data = json_decode($data, true); }

    if (!is_array($data)) {
        return $this->respond(['result' => 'error', 'message' => 'Invalid Data Format'], 400);
    }

    // --- [DEBUG 1] ดูข้อมูลดิบที่รับมาจากหน้าบ้าน ---
    // ปลดคอมเมนต์บรรทัดล่างเพื่อดูค่าใน Network Tab -> Preview
    //return $this->respond(['debug_raw_input' => $data]);

    // จัดการไฟล์
    $files = ['ImgFile','AttachFile'];
    foreach ($files as $file) {
      if(isset($data[$file]) && !empty($data[$file])){
          $isBase64 = (strpos($data[$file], 'data:') !== false && strpos($data[$file], ';base64,') !== false);
          if ($isBase64) {
              $upload_result = upload_file_function($data[$file]);
              if (isset($upload_result["status"]) && $upload_result["status"] == "1") {
                  $data[$file] = $upload_result['data']['file_path'];
              }
          }
      }
    }  
    
    $m_model = new MT_Journal_Model;
    $u_model = new Utils_Model;

    $journalKey = $data['JournalCode'] ?? $key; 
    $editSeq = isset($data['EditSeq']) ? (int)$data['EditSeq'] : 0;
    $editUser = $data['EditUserCode'] ?? null;

    // --- [จุดที่แนะนำให้แก้] ลบฟิลด์ขยะที่ไม่ได้อยู่ในตารางจริง ---
    $exclude = ['Oid', 'JournalCode', 'CreateTime', 'CreateUserCode', 'UserCode'];
    foreach ($exclude as $f) {
        unset($data[$f]);
    }

    // เตรียมข้อมูลอัปเดตระบบ
    $data['EditTime'] = $u_model->getDateTime();
    $data['EditSeq'] = $editSeq + 1;

    // --- [DEBUG 2] ดูข้อมูลสุดท้าย "ก่อน" สั่ง Update ลง DB ---
    // ปลดคอมเมนต์บรรทัดล่างเพื่อตรวจสอบว่า Array ว่างเปล่าหรือไม่
    //return $this->respond(['debug_final_data' => $data, 'target_key' => $journalKey]);

    try {
        // เช็คก่อนว่า $data ว่างไหม ถ้าว่าง Error 500 "set method" จะเกิดทันที
        if (empty($data)) {
            return $this->respond(['result' => 'error', 'message' => 'No fields to update'], 400);
        }

        $save_result = $m_model->getUpdate($journalKey, $data);
        
        if ($save_result) {
            $u_model->getLogUserUpdate($editUser, 'UPDATE', $this->table, $journalKey);
            return $this->respond(['result' => 'success']);
        }
        return $this->respond(['result' => 'error', 'message' => 'Update failed'], 500);

    } catch (\Exception $e) {
        // หากเกิด Error จะถูกส่งกลับไปแสดงใน Console ของ Browser ผ่าน fetch_function.js
        return $this->respond([
            'result' => 'error', 
            'message' => $e->getMessage(),
            'debug_data' => $data // ส่งข้อมูลที่พยายามจะเซฟกลับไปด้วยเพื่อดูว่าตัวไหนพัง
        ], 500);
    }
}
    */
  /*
  public function update($key = null)
  {
    $value = json_decode(file_get_contents('php://input'), true);  //$this->request->getRawInput();

    // Save ข้อมูลลง Table หลัก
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
            //   $obj->UploadFile($data['oid'],'MT_Journal',$file,$data[$file],null,$data['JournalTitle']);
            // }
            // elseif ($upload_result['data']['file_extension'] == 'xlsx' || $upload_result['data']['file_extension'] == 'xls')
            // {
            //   $obj = new UploadExcel();
            //   $obj->UploadFile($data['oid'],'MT_Journal',$file,$data[$file],null,$data['JournalTitle']);
            // }            
            // elseif ($upload_result['data']['file_extension'] == 'pdf')
            // {
            //   $obj = new UploadPdf();
            //   $obj->UploadFile($data['oid'],'MT_Journal',$file,$data[$file],null,$data['JournalTitle']);
            // }           
          }
        }
      }
    }  
    
    $m_model = new MT_Journal_Model;
    $u_model = new Utils_Model;
    $oid = $data['Oid'];
    $key = $data['JournalCode'];

    //Save Data
    try {
      unset($data['Oid']);
      unset($data['CreateTime']);
      unset($data['CreateUserCode']);
      unset($data['JournalCode']);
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
 */

  //DELETE
  public function delete($key = null,$usercode = null)
  {
    $u_model = new Utils_Model;
    $m_model = new MT_Journal_Model;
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
}
