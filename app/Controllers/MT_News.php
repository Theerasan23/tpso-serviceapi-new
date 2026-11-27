<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\Utils_Model;
use App\Models\MT_News_Model;
use App\Models\MT_NewsCategory_Model;
use App\Models\MT_NewsLineCategory_Model;
use App\Models\MT_NewsTag_Model;
use App\Models\MT_NewsLineTag_Model;
// use App\Models\MT_NewsLineCategory_Model;
use App\Models\SYS_FindFile_Model;
use App\Models\SYS_Config_Model;
use App\Controllers\UploadDocx;
use App\Controllers\UploadExcel;
use App\Controllers\UploadPdf;
use Config\App;
use CodeIgniter\Config\ForeignCharacters;

class MT_News extends ResourceController
{
  public function __construct()
  {
    header('Content-Type: application/json; charset=utf-8');
  }

  protected $format = 'json';
  protected $schema = 'dbo';
  protected $table = 'MT_News';

  # หน้า user 
  public function user()
  {
    $m_model = new MT_News_Model;
    // $data = $m_model->getList();
    $data = $this->LoadList($m_model->getList());
    $cnt = count($data);
    $u_model = new Utils_Model;
    $label = $u_model->getLabel($this->table, $this->schema);
    $action = ['add' => true, 'edit' => true, 'delete' => true, 'view' => true];
    $result['result'] = ['data' => $data, 'label' => $label, 'count' => $cnt, 'action' => $action];
    return $this->respond($result);
  }

  //GET
  public function index()
  {
    if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
      // $token = $_SERVER['HTTP_AUTHORIZATION'];
      // $token = str_replace('Bearer ', '', $token);
      $AUTHORIZATION = "1";
    } else {
      $AUTHORIZATION = "0";
    }
    // echo $AUTHORIZATION ;


    $m_model = new MT_News_Model();
    $sys_model = new SYS_Config_Model();

    // $data = $m_model->getList();
    // $data = $this->LoadList($m_model->getList());
    // return $this->respond($data);
    $data = $m_model->getList();

    $sys_data = $sys_model->getView("1");
    $cnt = count($data);
    $u_model = new Utils_Model;

    $label = $u_model->getLabel($this->table, $this->schema);
    $action = ['add' => true, 'edit' => true, 'delete' => true, 'view' => true];
    $result['result'] = [
      'newsperrow' => $sys_data['NewsPerRow'], 
      'newsperpage' => $sys_data['NewsPerPage'], 
      'data' => $data, 
      'label' => $label, 
      'count' => $cnt, 
      'action' => $action
    ];
    return $this->respond($result);
  }

  public function Publish($page=0)
  {
    $sys_model = new SYS_Config_Model();
    $m_obj = new MT_NewsLineCategory_Model();
    $m_model = new MT_News_Model();


    $offset = $page;
    $data = $m_model->getListPublish($offset);
    $limit = $m_model->getNewsPageLimit();
    
    $sys_data = $sys_model->getView("1");
    if ($data) {
      for ($x = 0; $x < count($data); $x++) {
        $key = $data[$x]['NewsCode'];
        $data_line = $m_obj->getListValue($key, 'CATEGORY', "1");
        $data[$x]['Line'] = $data_line;
      }
    }

    $cnt = count($data);
    $result['result'] = [
      'newsperrow' => $sys_data['NewsPerRow'], 
      'newsperpage' => $sys_data['NewsPerPage'], 
      'limitpage' => $limit,
      'data' => $data, 
      'count' => $cnt,

    ];
    return $this->respond($result);
  }

  public function Publish2()
  {
    $m_model = new MT_News_Model();
    // $sys_model = new \App\Models\SYS_Config_Model();
    $sys_model = new SYS_Config_Model();
    $m_obj = new \App\Models\MT_NewsLineCategory_Model();
    $data = $m_model->getListPublish();
    $sys_data = $sys_model->getView("1");
    if ($data) {
      for ($x = 0; $x < count($data); $x++) {
        $key = $data[$x]['NewsCode'];
        $data_line = $m_obj->getListValue2($key, 'CATEGORY', "1");
        $data[$x]['Line'] = $data_line;
      }
    }

    $cnt = count($data);
    // $u_model = new Utils_Model;
    // $label = $u_model->getLabel($this->table, $this->schema);
    $result['result'] = [
      'newsperrow' => $sys_data['NewsPerRow'], 'newsperpage' => $sys_data['NewsPerPage'], 'data' => $data, 'count' => $cnt
    ];
    return $this->respond($result);
  }  

  public function Publish3()
  {
    $m_model = new MT_News_Model();
    $result = $m_model->getListPublish2();
    return $this->respond($result);
  }

  public function PublishCategory($page=0,$value = null)
  {
    $m_model = new MT_News_Model;
    $sys_model = new SYS_Config_Model();

    $m_obj = new \App\Models\MT_NewsLineCategory_Model();
    $sys_data = $sys_model->getView("1");
    
    $data = $m_model->getListPublishCategory($page,$value);
    $cnt = $m_model->getListPublishCategoryCount($value);
    $page_count = (int)($cnt/$sys_data['NewsPerPage']);
    if (fmod($cnt, $sys_data['NewsPerPage']))
    {
      $page_count += 1;
    }
    // $u_model = new Utils_Model;
    // $label = $u_model->getLabel($this->table, $this->schema);
    $result['result'] = [
      'newsperrow' => $sys_data['NewsPerRow'], 
      'newsperpage' => $sys_data['NewsPerPage'], 
      'pagecount' => $page_count,
      'data' => $data, 
    ];
    return $this->respond($result);
  }

  public function PublishTag($page=0,$value = null)
  {
    $m_model = new MT_News_Model;
    $sys_model = new SYS_Config_Model();

    $sys_data = $sys_model->getView("1");
    $data = $m_model->getListPublishTag($page,$value);
    $cnt = $m_model->getListPublishTagCount($value);
    $page_count = (int)($cnt/$sys_data['NewsPerPage']);
    if (fmod($cnt, $sys_data['NewsPerPage']))
    {
      $page_count += 1;
    }       

    // $u_model = new Utils_Model;
    // $label = $u_model->getLabel($this->table, $this->schema);

    $result['result'] = [
      'newsperrow' => $sys_data['NewsPerRow'], 
      'newsperpage' => $sys_data['NewsPerPage'], 
      'pagecount' => $page_count,
      'data' => $data, 
    ];    


    // $result['result'] = [
    //   'newsperrow' => $sys_data['NewsPerRow'], 
    //   'newsperpage' => $sys_data['NewsPerPage'], 
    //   'data' => $data, 
    //   'count' => $cnt
    // ];
    return $this->respond($result);
  }

  public function rss()
  {
    $m_model = new MT_News_Model;
    // $data = $m_model->getList();
    $data = $this->LoadList($m_model->getList());
    $cnt = count($data);
    $u_model = new Utils_Model;
    $label = $u_model->getLabel($this->table, $this->schema);
    $result = ['data' => $data, 'label' => $label, 'count' => $cnt];

    // เปลี่ยน $result['data'] เป็น XML


    // Convert data to XML
    // $xml = new SimpleXMLElement('<data/>');
    // array_walk_recursive($data, array($xml, 'addChild'));

    // $result = [
    //   'data' => $xml->asXML(),
    //   'label' => $label,
    //   'count' => $cnt
    // ];

    // return $this->respond($result);
  }


  private function LoadList($arr)
  {
    $result = [];
    foreach ($arr as $value) {
      $v = $this->LoadValue($value);
      array_push($result, $v);
    }
    return $result;
  }

  private function LoadValue($value)
  {
    $code = $value['NewsCode'];

    //Category
    $m_lineCate = new MT_NewsLineCategory_Model;
    $data_line = $m_lineCate->getList($code);
    if ($data_line) {
      $value['Category'] = $data_line;
    }

    //Tag    
    // $m_lineTag = new MT_NewsLineTag_Model;
    // $data_line = $m_lineTag->getList($code);
    // if ($data_line) {
    //   $value['Tag'] = $data_line;
    // }

    return $value;
  }

  //GET
  public function new()
  {
    $m_model = new MT_News_Model;
    $data = $m_model->getNew();
    $m_obj = new \App\Models\MT_NewsLineCategory_Model();
    $data_line = $m_obj->getListNew();
    $data['Line'] = $data_line;

    $u_model = new Utils_Model;
    $label = $u_model->getLabel($this->table, $this->schema);
    // print_r($label);
    $action = ['add' => true, 'edit' => true, 'delete' => true, 'view' => true];
    $result = ['data' => $data, 'label' => $label, 'action' => $action];
    $output = ['result' => $result];
    return $this->respond($output);
  }

  //GET
  public function show($key = null)
  {
    $m_model = new MT_News_Model;
    $data = $m_model->getView($key);
    $m_obj = new \App\Models\MT_NewsLineCategory_Model();
    $data_line = $m_obj->getListValue($key);
    $data['Line'] = $data_line;

    $u_model = new Utils_Model;
    $label = $u_model->getLabel($this->table, $this->schema);
    $result = ['data' => $data, 'label' => $label];
    return $this->respond($result);
  }

  public function showPublish($slug = null)
  {
    $m_model = new MT_News_Model;
    $data = $m_model->getViewPublish($slug);
    if ($data) {
      $key = $data['NewsCode'];
      $m_model->getUpdateVisit($key);

      $m_obj = new \App\Models\MT_NewsLineCategory_Model();
      $data_line = $m_obj->getListValue($key, 'CATEGORY', "1");
      $data['Line'] = $data_line;
    }


    $u_model = new Utils_Model;
    $label = $u_model->getLabel($this->table, $this->schema);
    $result = ['data' => $data, 'label' => $label];
    return $this->respond($result);
  }

  private function saveMTTag($arr_tag)
  {
    $m_tag_model = new MT_NewsTag_Model;
    foreach ($arr_tag as $value) {
      $value = trim($value);    // ลบช่องว่าง
      $value = str_replace("#", "", $value); // ลบคำว่า # ออก
      if (!empty($value)) {
        if (!$m_tag_model->getView($value)) {
          $m_tag_model->getInsert($value);
        }
      }
    }
  }

  private function saveLineBatch($headCode, $arr_line)
  {
    //echo $headCode;
    for ($x = 0; $x < count($arr_line); $x++) {
      $arr_line[$x]['HeadCode'] = $headCode;
      unset($arr_line[$x]['CreateTime']);
      unset($arr_line[$x]['EditTime']);
      unset($arr_line[$x]['EditSeq']);
      unset($arr_line[$x]['CategoryTypeOrder']);
      unset($arr_line[$x]['NewsCategoryDetail']);
      unset($arr_line[$x]['CTE_Order']);
    }
    $m_obj = new \App\Models\MT_NewsLineCategory_Model();
    $m_obj->getSaveBatch($headCode, $arr_line);
  }

  private function saveLineTag($headCode, $tag)
  {
    $m_obj = new \App\Models\MT_NewsLineTag_Model();
    $m_obj->getSaveBatch($headCode, $tag);
  }

  //POST
  public function create()
  {

    //แสดงข้อความ   $result = ['result' => 'success']; ก่อน ค่อยทำรายการ
    
    $result = ['result' => 'success']; 
    echo json_encode($result);
    
    
    
    
    $data = json_decode(file_get_contents('php://input'), true);

    /**** Save ข้อมูลลง Table หลัก ****/

    $files = ['ImgFileTh', 'ImgFileEn','LinkPDF'];
    foreach ($files as $file) { // วนลูปเพื่อตรวจสอบว่ามีการ upload file หรือไม่
      if(isset($data[$file])){
        if ($data[$file] != null) {
          $upload_result = (!empty($data[$file]) && strpos($data[$file], 'data:;base64,') === false) ? upload_file_function($data[$file]) : [];  // ถ้ามีการ upload file ให้ upload แล้วเก็บ path ลง database

          if ($upload_result["status"] == "1") {
            $data[$file] = $upload_result['data']['file_path'];

            // if ($upload_result['data']['file_extension'] == 'docx' || $upload_result['data']['file_extension'] == 'doc')
            // {
            //   $obj = new UploadDocx();
            //   $obj->UploadFile($data['oid'],'MT_News',$file,$data[$file],null,$data['NewsTitleTh']);
            // }
            // elseif ($upload_result['data']['file_extension'] == 'xlsx' || $upload_result['data']['file_extension'] == 'xls')
            // {
            //   $obj = new UploadExcel();
            //   $obj->UploadFile($data['oid'],'MT_News',$file,$data[$file],null,$data['NewsTitleTh']);
            // }            
            // elseif ($upload_result['data']['file_extension'] == 'pdf')
            // {
            //   $obj = new UploadPdf();
            //   $obj->UploadFile($data['oid'],'MT_News',$file,$data[$file],null,$data['NewsTitleTh']);
            // }           
          }
        }
      }
    }  

    //เพิ่ม TAG
    // แยก  #ออกจากข้อความ  Loop
    //$tag = explode("#", $value['NewsTag']);
    //$this->saveMTTag($tag); //Save ลง MT_NewsTag

    // a4101ffc36a681485353bd7c1604d26cbe5f779f1ec5dad597811235307f3848

    $Authorization = "1";
    if ($Authorization  = "1") {
      // $PublishStatus = "all";
      //
    } else {
      $data['PublishStatus'] = 'PUBLISH';
      // $PublishStatus = "publish";
    }

    /**** Save ข้อมูลลง Table หลัก ****/
    // $data = $value;
    $data2 = $data;
    if (isset($data['Line'])) { unset($data['Line']); }

    $m_model = new MT_News_Model;
    // $m_linetag_model = new MT_NewsLineTag_Model;
    $u_model = new Utils_Model;
    $oid = $data['Oid'];
    $key = $data['NewsCode'];

    //Save Data
    try {
      if (isset($data['CreateTime'])) { unset($data['CreateTime']); }
      if (isset($data['EditTime'])) { unset($data['EditTime']); }
      if (isset($data['EditSeq'])) { unset($data['EditSeq']); }

      // unset($data['CreateTime']);
      // unset($data['EditTime']);
      // unset($data['EditSeq']);
      $save_result = $m_model->getInsert($data);

      if ($save_result) {
        $key = $m_model->getLastCode();
        if (isset($data2['Line'])) { $this->saveLineBatch($key, $data2['Line']); }
        if (isset($data['NewsTag'])) { $this->saveLineTag($key, $data['NewsTag']); }        
        $m_model->getSendEmail($key);
        $this->sendEmail();
      }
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
    // $result = ['result' => 'success'];
    // return $this->respond($result);
    return ;
  }

  //PUT
  public function update($key = null)
  {
    $sys_file = new SYS_FindFile_Model();  

    $data = json_decode(file_get_contents('php://input'), true);  //$this->request->getRawInput();

    $files = ['ImgFileTh', 'ImgFileEn','LinkPDF'];
    foreach ($files as $file) { // วนลูปเพื่อตรวจสอบว่ามีการ upload file หรือไม่
      if(isset($data[$file])){
        if ($data[$file] != null) {
          $upload_result = (!empty($data[$file]) && strpos($data[$file], 'data:;base64,') === false) ? upload_file_function($data[$file]) : [];  // ถ้ามีการ upload file ให้ upload แล้วเก็บ path ลง database

          if ($upload_result["status"] == "1") {
            $data[$file] = $upload_result['data']['file_path'];
            

            // if ($upload_result['data']['file_extension'] == 'docx' || $upload_result['data']['file_extension'] == 'doc')
            // {
            //   $obj = new UploadDocx();
            //   $obj->UploadFile($data['oid'],'MT_News',$file,$data[$file],null,$data['NewsTitleTh']);
            // }
            // elseif ($upload_result['data']['file_extension'] == 'xlsx' || $upload_result['data']['file_extension'] == 'xls')
            // {
            //   $obj = new UploadExcel();
            //   $obj->UploadFile($data['oid'],'MT_News',$file,$data[$file],null,$data['NewsTitleTh']);
            // }            
            // elseif ($upload_result['data']['file_extension'] == 'pdf')
            // {
            //   $obj = new UploadPdf();
            //   $obj->UploadFile($data['oid'],'MT_News',$file,$data[$file],null,$data['NewsTitleTh']);
            // }           
          }
        }
      }
    }  

    /**** Save ข้อมูลลง Table หลัก ****/
    // $data = $value;
    $m_model = new MT_News_Model;
    $u_model = new Utils_Model;
    $oid = $data['Oid'];
    // $key = $data['NewsCode'];
    

    $data2 = $data;
    if (isset($data['Line'])) { unset($data['Line']); }
    

    //Save Data
    try {
      if (isset($data['Oid'])) { unset($data['Oid']); }
      if (isset($data['CreateTime'])) { unset($data['CreateTime']); }
      if (isset($data['CreateUserCode'])) { unset($data['CreateUserCode']); }
      if (isset($data['NewsCode'])) { unset($data['NewsCode']); }
      if (isset($data['NewsScore'])) { unset($data['NewsScore']); }
      $data['EditTime'] = $u_model->getDateTime();
      $data['EditSeq'] = $data['EditSeq'] + 1;
      $save_result = $m_model->getUpdate($key, $data);

      if ($save_result) {
        if (isset($data2['Line'])) {
          $this->saveLineBatch($key, $data2['Line']);
        }

        if (isset($data['NewsTag']))
        {
          $this->saveLineTag($key, $data['NewsTag']);
        }        
        
      }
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
    $m_model = new MT_News_Model;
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

  //POST
  public function SaveReply()
  {
    // {
    //    "NewsCode": null,
    //    "NewsScore" 0,
    //    "GuestEmail": null,
    //    "GuestName": null,
    //    "Comments": null
    // }
    $data = json_decode(file_get_contents('php://input'), true);

    /**** Save ข้อมูลลง Table หลัก ****/
    $m_model = new MT_News_Model();
    $save_result = false;
    $result = [];

    
    //Save Data
    try {
      $save_result = $m_model->getInsertReply($data);
    } catch (\Exception $e) {
      $result = ['result' => 'error', 'message' => $e->getMessage()];
      return $this->respond($result);
    }    

    //SaveOK
    if ($save_result) {
      $result = ['result' => 'success'];      
    }
    else {
      $result = ['result' => 'fail','message'=>'ไม่สามารถให้คะแนนได้เนื่องจาก IP Address ซ้ำ'];
    }
    return $this->respond($result);    
  }    

  public function sendEmail()
  {
    $sys_model = new SYS_Config_Model();
    $m_model = new MT_News_Model();

    $data = $m_model->getSendEmailResult();
    $sys_data = $sys_model->getView("1");
    $tbody = $sys_data['EmailNewsBody'];

    $count = 0;
    foreach($data AS $value)
    {
      //$url = "https://uat.tpso.go.th/news/" . $value["NewsCode"];

      $body = str_replace('%newscode%',$value["NewsCode"],$tbody);
      $dest = ['email_name' => $value['GuestEmail']
        ,'email' => $value['GuestEmail']
        ,'subject' => $sys_data['EmailNewsSubject']
        ,'body' => $body
        ];
      // print_r($dest);
      // $dest = [];

      // print_r($dest);
      $result = fn_sendemail($dest);
      if ($result['result'] == 'success')
      {
        $m_model->getSendEmailUpdate($value['LineOid']);
        $count += 1;
      }
    }
    $result = ['SendEmail' => $count];
    return $this->respond($result);    

  }

}