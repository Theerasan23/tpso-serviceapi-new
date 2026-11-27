<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\Utils_Model;
use App\Models\MT_Document_Model;

class MT_Document extends ResourceController
{

  public function __construct()
  {
    header('Content-Type: application/json; charset=utf-8');
  }

  protected $format = 'json';
  protected $schema = 'dbo';
  protected $table = 'MT_Document';

  //GET
  // public function index($offset=0,$rows=10)
  public function index()
  {
    $tbl = 'VW_MT_Document';
    $m_model = new MT_Document_Model;
    // $data = $m_model->getList($offset,$rows);
    $data = $m_model->getList();
    $cnt = count($data);
    $u_model = new Utils_Model;
    $label = $u_model->getLabel($tbl, $this->schema);
    $action = ['add' => true, 'edit' => true, 'delete' => true, 'view' => true];
    $result['result'] = ['data' => $data, 'label' => $label, 'count' => $cnt, 'action' => $action];
    return $this->respond($result);
  } 

  //GET
  public function new($isCategory=false)
  {
    $m_model = new MT_Document_Model;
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
    $m_model = new MT_Document_Model;
    $u_model = new Utils_Model;
    $label = $u_model->getLabel($this->table, $this->schema);
    $data = $m_model->getView($code);
    //  เปลี่ยนข้อความ ใน  data { Detail :  }    จาก  http://  เปลี่ยนเป็น https:// 

    $data['Detail'] = str_replace('http://','https://',$data['Detail']);  
    
    $result = ['data' => $data, 'label' => $label];
    return $this->respond($result);
  }

  //POST
  public function create()
  {
    $value = json_decode(file_get_contents('php://input'), true);

    $data = $value;

    $files = ['ImgFile','AttachFile','ImgFileEn'];
    foreach ($files as $file) { // วนลูปเพื่อตรวจสอบว่ามีการ upload file หรือไม่
      if(isset($data[$file])){
        if ($data[$file] != null) {
          $upload_result = (!empty($data[$file]) && strpos($data[$file], 'data:;base64,') === false) ? upload_file_function($data[$file]) : [];  // ถ้ามีการ upload file ให้ upload แล้วเก็บ path ลง database

          if ($upload_result["status"] == "1") {
            $data[$file] = $upload_result['data']['file_path'];

            // if ($upload_result['data']['file_extension'] == 'docx' || $upload_result['data']['file_extension'] == 'doc')
            // {
            //   $obj = new UploadDocx();
            //   $obj->UploadFile($data['oid'],'MT_Document',$file,$data[$file],null,$data['DocumentName']);
            // }
            // elseif ($upload_result['data']['file_extension'] == 'xlsx' || $upload_result['data']['file_extension'] == 'xls')
            // {
            //   $obj = new UploadExcel();
            //   $obj->UploadFile($data['oid'],'MT_Document',$file,$data[$file],null,$data['DocumentName']);
            // }            
            // elseif ($upload_result['data']['file_extension'] == 'pdf')
            // {
            //   $obj = new UploadPdf();
            //   $obj->UploadFile($data['oid'],'MT_Document',$file,$data[$file],null,$data['DocumentName']);
            // }           
          }
        }
      }
    }  

    

    /**** Save ข้อมูลลง Table หลัก ****/
    $m_model = new MT_Document_Model;
    $u_model = new Utils_Model;
    // $oid = $data['Oid'];
    // $key = $data['DocumentCode'];

    //Save Data
    try {
      if (isset($data['CreateTime']))
      {
        unset($data['CreateTime']);
      }
      if (isset($data['EditTime']))
      {
        unset($data['EditTime']);
      }
      if (isset($data['EditSeq']))
      {
        unset($data['EditSeq']);
      }      

      // unset($data['EditTime']);
      // unset($data['EditSeq']);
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
    $this->response->setStatusCode(200);
    return $this->respond($result);
  }

  // PUT / POST
    public function update($key = null)
    {
        $value = json_decode(file_get_contents('php://input'), true);
        $data  = $value;

        // จัดการไฟล์
        $files = ['ImgFile', 'AttachFile', 'ImgFileEn'];
        foreach ($files as $file) {
            if (isset($data[$file]) && !empty($data[$file])) {
                if (
                    strpos($data[$file], 'data:')    !== false &&
                    strpos($data[$file], ';base64,') !== false
                ) {
                    $upload_result = upload_file_function($data[$file]);
                    if ($upload_result['status'] == '1') {
                        $data[$file] = $upload_result['data']['file_path'];
                    }
                }
            }
        }

        // ─────────────────────────────────────────────────
        // แปลง datetime จาก HTML input (ISO 8601 มี T)
        // → SQL Server datetime format (มีช่องว่าง ไม่มี T)
        // ตัวอย่าง: "2025-12-03T11:45"   → "2025-12-03 11:45:00"
        //           "2990-12-31T23:59:59" → "2990-12-31 23:59:59"
        // ─────────────────────────────────────────────────
        $datetimeFields = ['PublishStartTime', 'PublishEndTime'];
        foreach ($datetimeFields as $field) {
            if (!empty($data[$field])) {
                $val = str_replace('T', ' ', $data[$field]);
                if (strlen($val) === 16) {
                    $val .= ':00';
                }
                $data[$field] = $val;
            }
        }

        $m_model   = new MT_Document_Model;
        $u_model   = new Utils_Model;
        $updateKey = $key;

        // Unset fields ที่ไม่มีในตาราง MT_Document
        $exclude = [
            'Oid',
            'DocumentCode',
            'CreateTime',
            'CreateUserCode',
            'ParentName',     // field จาก View
            'ParentLinkURL',  // field จาก View
            'UserCode',       // field ชั่วคราวจาก JS
        ];
        foreach ($exclude as $f) {
            if (isset($data[$f])) unset($data[$f]);
        }

        // เตรียมข้อมูลอัปเดตระบบ
        $data['EditTime'] = $u_model->getDateTime();
        $data['EditSeq']  = (isset($data['EditSeq']) && is_numeric($data['EditSeq']))
            ? (int)$data['EditSeq'] + 1
            : 1;

        // Save
        try {
            $save_result = $m_model->getUpdate($updateKey, $data);
        } catch (\Exception $e) {
            return $this->respond(['result' => 'error', 'message' => $e->getMessage()], 500);
        }

        // Log
        if ($save_result) {
            $ucode = $data['EditUserCode'] ?? null;
            $u_model->getLogUserUpdate($ucode, 'UPDATE', $this->table, $updateKey);
        }

        return $this->respond(['result' => 'success']);
    }

  /*
  public function update($key = null)
  {
    $value = json_decode(file_get_contents('php://input'), true);
    $data = $value;

    // --- ส่วนจัดการไฟล์ (คงไว้ตามเดิม) ---
    $files = ['ImgFile','AttachFile','ImgFileEn'];
    foreach ($files as $file) {
      if(isset($data[$file]) && !empty($data[$file])){
        // ตรวจสอบว่าเป็น Base64 ใหม่หรือไม่ (ถ้าเป็น URL เดิมไม่ต้องอัปโหลด)
        if (strpos($data[$file], 'data:') !== false && strpos($data[$file], ';base64,') !== false) {
          $upload_result = upload_file_function($data[$file]);
          if ($upload_result["status"] == "1") {
            $data[$file] = $upload_result['data']['file_path'];
          }
        }
      }
    }  

    $m_model = new MT_Document_Model;
    $u_model = new Utils_Model;
    
    // สำคัญ: ต้องใช้ $key ที่ส่งมาจาก URL parameter
    $updateKey = $key; 

    // --- 🚨 จุดแก้ไขสำคัญ: Unset ฟิลด์ที่ไม่มีในตาราง MT_Document ---
    $exclude = [
        'Oid', 
        'DocumentCode', 
        'CreateTime', 
        'CreateUserCode', 
        'ParentName',      // ฟิลด์จาก View
        'ParentLinkURL',   // ฟิลด์จาก View
         'UserCode'         // ฟิลด์ชั่วคราวจาก JS
    ];

    foreach ($exclude as $f) {
        if (isset($data[$f])) unset($data[$f]);
    }

    // --- แก้ไข EditSeq เพื่อป้องกัน Error 500 ---
    $data['EditTime'] = $u_model->getDateTime();
    $data['EditSeq'] = (isset($data['EditSeq']) && is_numeric($data['EditSeq'])) ? (int)$data['EditSeq'] + 1 : 1;

    // Save Data
    try {
      $save_result = $m_model->getUpdate($updateKey, $data);
    } catch (\Exception $e) {
      $result = ['result' => 'error', 'message' => $e->getMessage()];
      return $this->respond($result, 500); // ส่ง Error message กลับไป debug
    }

    // LOG UPDATE
    if ($save_result) {
      $ucode = isset($data['EditUserCode']) ? $data['EditUserCode'] : null;
      $u_model->getLogUserUpdate($ucode, 'UPDATE', $this->table, $updateKey);
    }      

    return $this->respond(['result' => 'success']);
  }
  */ 
  


  /*
  public function update($key = null)
  {
    $value = json_decode(file_get_contents('php://input'), true);  //$this->request->getRawInput();

    //Save ข้อมูลลง Table หลัก 
    $data = $value;

    $files = ['ImgFile','AttachFile','ImgFileEn'];
    foreach ($files as $file) { // วนลูปเพื่อตรวจสอบว่ามีการ upload file หรือไม่
      if(isset($data[$file])){
        if ($data[$file] != null) {
          $upload_result = (!empty($data[$file]) && strpos($data[$file], 'data:;base64,') === false) ? upload_file_function($data[$file]) : [];  // ถ้ามีการ upload file ให้ upload แล้วเก็บ path ลง database

          if ($upload_result["status"] == "1") {
            $data[$file] = $upload_result['data']['file_path'];

            // if ($upload_result['data']['file_extension'] == 'docx' || $upload_result['data']['file_extension'] == 'doc')
            // {
            //   $obj = new UploadDocx();
            //   $obj->UploadFile($data['oid'],'MT_Document',$file,$data[$file],null,$data['DocumentName']);
            // }
            // elseif ($upload_result['data']['file_extension'] == 'xlsx' || $upload_result['data']['file_extension'] == 'xls')
            // {
            //   $obj = new UploadExcel();
            //   $obj->UploadFile($data['oid'],'MT_Document',$file,$data[$file],null,$data['DocumentName']);
            // }            
            // elseif ($upload_result['data']['file_extension'] == 'pdf')
            // {
            //   $obj = new UploadPdf();
            //   $obj->UploadFile($data['oid'],'MT_Document',$file,$data[$file],null,$data['DocumentName']);
            // }           
          }
        }
      }
    }  


    $m_model = new MT_Document_Model;
    $u_model = new Utils_Model;
    $oid = $data['Oid'];
    $key = $data['DocumentCode'];

    //Save Data
    try {
      unset($data['Oid']);
      unset($data['CreateTime']);
      unset($data['CreateUserCode']);
      unset($data['DocumentCode']);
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
  public function delete($key = null,$usercode=null)
  {
    $u_model = new Utils_Model;
    $m_model = new MT_Document_Model;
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

  //GET
  public function getFront($find=null)
  {
    /*
    $tbl = 'VW_MT_DocumentPublish';
    $col = 'Oid,CreateTime,DocumentCode,DocumentName,Detail,ParentCode,ImgFile,AttachFile,IsActive,'
    . 'PublishStatus,PublishStartTime,PublishEndTime,CTE_Level,CTE_Order'; 
    */
    $m_model = new MT_Document_Model;
    $data = $m_model->getFront($find);
    $cnt = count($data);
    $u_model = new Utils_Model;
    //$label = $u_model->getLabel($tbl, $this->schema,$col);
    $result['result'] = ['data' => $data, 'count' => $cnt];
    return $this->respond($result);
  }
}
