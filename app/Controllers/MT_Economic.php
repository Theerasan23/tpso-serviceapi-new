<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\Utils_Model;
use App\Models\MT_Economic_Model;

class MT_Economic extends ResourceController
{

  public function __construct()
  {
    header('Content-Type: application/json; charset=utf-8');
  }

  protected $format = 'json';
  protected $schema = 'dbo';
  protected $table = 'MT_Economic';

  //GET
  // public function index($offset=0,$rows=10)
  public function index()
  {
    $tbl = 'VW_MT_Economic';
    $m_model = new MT_Economic_Model;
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
    $m_model = new MT_Economic_Model;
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
    $m_model = new MT_Economic_Model;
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
    
    switch ($data['Province']) {
      case "ส่วนกลาง":
        $codeprovince = "00";
        break;
      case "กรุงเทพมหานคร":
        $codeprovince = "10";
        break;
      case "สมุทรปราการ":
        $codeprovince = "11";
        break;
      case "นนทบุรี":
        $codeprovince = "12";
        break;
      case "ปทุมธานี":
        $codeprovince = "13";
        break;
      case "พระนครศรีอยุธยา":
        $codeprovince = "14";
        break;
      case "อ่างทอง":
        $codeprovince = "15";
        break;
      case "ลพบุรี":
        $codeprovince = "16";
        break;
      case "สิงห์บุรี":
        $codeprovince = "17";
        break;
      case "ชัยนาท":
        $codeprovince = "18";
        break;
      case "สระบุรี":
        $codeprovince = "19";
        break;
      case "ชลบุรี":
        $codeprovince = "20";
        break;
      case "ระยอง":
        $codeprovince = "21";
        break;
      case "จันทบุรี":
        $codeprovince = "22";
        break;
      case "ตราด":
        $codeprovince = "23";
        break;
      case "ฉะเชิงเทรา":
        $codeprovince = "24";
        break;
      case "ปราจีนบุรี":
        $codeprovince = "25";
        break;
      case "นครนายก":
        $codeprovince = "26";
        break;
      case "สระแก้ว":
        $codeprovince = "27";
        break;
      case "นครราชสีมา":
        $codeprovince = "30";
        break;
      case "บุรีรัมย์":
        $codeprovince = "31";
        break;
      case "สุรินทร์":
        $codeprovince = "32";
        break;
      case "ศรีสะเกษ":
        $codeprovince = "33";
        break;
      case "อุบลราชธานี":
        $codeprovince = "34";
        break;
      case "ยโสธร":
        $codeprovince = "35";
        break;
      case "ชัยภูมิ":
        $codeprovince = "36";
        break;
      case "อำนาจเจริญ":
        $codeprovince = "37";
        break;
      case "บึงกาฬ":
        $codeprovince = "38";
        break;
      case "หนองบัวลำภู":
        $codeprovince = "39";
        break;
      case "ขอนแก่น":
        $codeprovince = "40";
        break;
      case "อุดรธานี":
        $codeprovince = "41";
        break;
      case "เลย":
        $codeprovince = "42";
        break;
      case "หนองคาย":
        $codeprovince = "43";
        break;
      case "มหาสารคาม":
        $codeprovince = "44";
        break;
      case "ร้อยเอ็ด":
        $codeprovince = "45";
        break;
      case "กาฬสินธุ์":
        $codeprovince = "46";
        break;
      case "สกลนคร":
        $codeprovince = "47";
        break;
      case "นครพนม":
        $codeprovince = "48";
        break;
      case "มุกดาหาร":
        $codeprovince = "49";
        break;
      case "เชียงใหม่":
        $codeprovince = "50";
        break;
      case "ลำพูน":
        $codeprovince = "51";
        break;
      case "ลำปาง":
        $codeprovince = "52";
        break;
      case "อุตรดิตถ์":
        $codeprovince = "53";
        break;
      case "แพร่":
        $codeprovince = "54";
        break;
      case "น่าน":
        $codeprovince = "55";
        break;
      case "พะเยา":
        $codeprovince = "56";
        break;
      case "เชียงราย":
        $codeprovince = "57";
        break;
      case "แม่ฮ่องสอน":
        $codeprovince = "58";
        break;
      case "นครสวรรค์":
        $codeprovince = "60";
        break;
      case "อุทัยธานี":
        $codeprovince = "61";
        break;
      case "กำแพงเพชร":
        $codeprovince = "62";
        break;
      case "ตาก":
        $codeprovince = "63";
        break;
      case "สุโขทัย":
        $codeprovince = "64";
        break;
      case "พิษณุโลก":
        $codeprovince = "65";
        break;
      case "พิจิตร":
        $codeprovince = "66";
        break;
      case "เพชรบูรณ์":
        $codeprovince = "67";
        break;
      case "ราชบุรี":
        $codeprovince = "70";
        break;
      case "กาญจนบุรี":
        $codeprovince = "71";
        break;
      case "สุพรรณบุรี":
        $codeprovince = "72";
        break;
      case "นครปฐม":
        $codeprovince = "73";
        break;
      case "สมุทรสาคร":
        $codeprovince = "74";
        break;
      case "สมุทรสงคราม":
        $codeprovince = "75";
        break;
      case "เพชรบุรี":
        $codeprovince = "76";
        break;
      case "ประจวบคีรีขันธ์":
        $codeprovince = "77";
        break;
      case "นครศรีธรรมราช":
        $codeprovince = "80";
        break;
      case "กระบี่":
        $codeprovince = "81";
        break;
      case "พังงา":
        $codeprovince = "82";
        break;
      case "ภูเก็ต":
        $codeprovince = "83";
        break;
      case "สุราษฎร์ธานี":
        $codeprovince = "84";
        break;
      case "ระนอง":
        $codeprovince = "85";
        break;
      case "ชุมพร":
        $codeprovince = "86";
        break;
      case "สงขลา":
        $codeprovince = "90";
        break;
      case "สตูล":
        $codeprovince = "91";
        break;
      case "ตรัง":
        $codeprovince = "92";
        break;
      case "พัทลุง":
        $codeprovince = "93";
        break;
      case "ปัตตานี":
        $codeprovince = "94";
        break;
      case "ยะลา":
        $codeprovince = "95";
        break;
      case "นราธิวาส":
        $codeprovince = "96";
        break;
      default:
        $codeprovince = "";
    }

    switch ($data['ParentCode']) {
      case "2406-0000000004":
        $name = "Cpig";
        break;
      case "2406-0000000005":
        $name = "Cpil";
        break;
      case "2406-0000000006":
        $name = "Cpiu";
        break;
      case "2406-0000000007":
        $name = "Cpi".$codeprovince;
        break;
      case "2406-0000000008":
        $name = "Ppi";
        break;
      case "2406-0000000009":
        $name = "Csi";
        break;
      case "2406-00000000010":
        $name = "Rftiq";
        break;
      case "2406-0000000011":
        $name = "Exi";
        break;
      case "2406-0000000012":
        $name = "cci";
        break;
      case "2406-0000000013":
        $name = "ccs_q_";
        break;
      case "2406-0000000028":
        $name = "";
        break;
      default:
        $name = "";
    }

    $files = ['ImgFile','AttachFile','ImgFileEn'];
    foreach ($files as $file) { // วนลูปเพื่อตรวจสอบว่ามีการ upload file หรือไม่
      if(isset($data[$file])){
        if ($data[$file] != null) {
          $upload_result = (!empty($data[$file]) && strpos($data[$file], 'data:;base64,') === false) ? upload_file_function1($data[$file],"economic",$name) : [];  // ถ้ามีการ upload file ให้ upload แล้วเก็บ path ลง database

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
    $m_model = new MT_Economic_Model;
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

  //PUT
  public function update($key = null)
  {
    $value = json_decode(file_get_contents('php://input'), true);  //$this->request->getRawInput();

    /**** Save ข้อมูลลง Table หลัก ****/
    $data = $value;


    switch ($data['Province']) {
      case "ส่วนกลาง":
        $codeprovince = "00";
        break;
      case "กรุงเทพมหานคร":
        $codeprovince = "10";
        break;
      case "สมุทรปราการ":
        $codeprovince = "11";
        break;
      case "นนทบุรี":
        $codeprovince = "12";
        break;
      case "ปทุมธานี":
        $codeprovince = "13";
        break;
      case "พระนครศรีอยุธยา":
        $codeprovince = "14";
        break;
      case "อ่างทอง":
        $codeprovince = "15";
        break;
      case "ลพบุรี":
        $codeprovince = "16";
        break;
      case "สิงห์บุรี":
        $codeprovince = "17";
        break;
      case "ชัยนาท":
        $codeprovince = "18";
        break;
      case "สระบุรี":
        $codeprovince = "19";
        break;
      case "ชลบุรี":
        $codeprovince = "20";
        break;
      case "ระยอง":
        $codeprovince = "21";
        break;
      case "จันทบุรี":
        $codeprovince = "22";
        break;
      case "ตราด":
        $codeprovince = "23";
        break;
      case "ฉะเชิงเทรา":
        $codeprovince = "24";
        break;
      case "ปราจีนบุรี":
        $codeprovince = "25";
        break;
      case "นครนายก":
        $codeprovince = "26";
        break;
      case "สระแก้ว":
        $codeprovince = "27";
        break;
      case "นครราชสีมา":
        $codeprovince = "30";
        break;
      case "บุรีรัมย์":
        $codeprovince = "31";
        break;
      case "สุรินทร์":
        $codeprovince = "32";
        break;
      case "ศรีสะเกษ":
        $codeprovince = "33";
        break;
      case "อุบลราชธานี":
        $codeprovince = "34";
        break;
      case "ยโสธร":
        $codeprovince = "35";
        break;
      case "ชัยภูมิ":
        $codeprovince = "36";
        break;
      case "อำนาจเจริญ":
        $codeprovince = "37";
        break;
      case "บึงกาฬ":
        $codeprovince = "38";
        break;
      case "หนองบัวลำภู":
        $codeprovince = "39";
        break;
      case "ขอนแก่น":
        $codeprovince = "40";
        break;
      case "อุดรธานี":
        $codeprovince = "41";
        break;
      case "เลย":
        $codeprovince = "42";
        break;
      case "หนองคาย":
        $codeprovince = "43";
        break;
      case "มหาสารคาม":
        $codeprovince = "44";
        break;
      case "ร้อยเอ็ด":
        $codeprovince = "45";
        break;
      case "กาฬสินธุ์":
        $codeprovince = "46";
        break;
      case "สกลนคร":
        $codeprovince = "47";
        break;
      case "นครพนม":
        $codeprovince = "48";
        break;
      case "มุกดาหาร":
        $codeprovince = "49";
        break;
      case "เชียงใหม่":
        $codeprovince = "50";
        break;
      case "ลำพูน":
        $codeprovince = "51";
        break;
      case "ลำปาง":
        $codeprovince = "52";
        break;
      case "อุตรดิตถ์":
        $codeprovince = "53";
        break;
      case "แพร่":
        $codeprovince = "54";
        break;
      case "น่าน":
        $codeprovince = "55";
        break;
      case "พะเยา":
        $codeprovince = "56";
        break;
      case "เชียงราย":
        $codeprovince = "57";
        break;
      case "แม่ฮ่องสอน":
        $codeprovince = "58";
        break;
      case "นครสวรรค์":
        $codeprovince = "60";
        break;
      case "อุทัยธานี":
        $codeprovince = "61";
        break;
      case "กำแพงเพชร":
        $codeprovince = "62";
        break;
      case "ตาก":
        $codeprovince = "63";
        break;
      case "สุโขทัย":
        $codeprovince = "64";
        break;
      case "พิษณุโลก":
        $codeprovince = "65";
        break;
      case "พิจิตร":
        $codeprovince = "66";
        break;
      case "เพชรบูรณ์":
        $codeprovince = "67";
        break;
      case "ราชบุรี":
        $codeprovince = "70";
        break;
      case "กาญจนบุรี":
        $codeprovince = "71";
        break;
      case "สุพรรณบุรี":
        $codeprovince = "72";
        break;
      case "นครปฐม":
        $codeprovince = "73";
        break;
      case "สมุทรสาคร":
        $codeprovince = "74";
        break;
      case "สมุทรสงคราม":
        $codeprovince = "75";
        break;
      case "เพชรบุรี":
        $codeprovince = "76";
        break;
      case "ประจวบคีรีขันธ์":
        $codeprovince = "77";
        break;
      case "นครศรีธรรมราช":
        $codeprovince = "80";
        break;
      case "กระบี่":
        $codeprovince = "81";
        break;
      case "พังงา":
        $codeprovince = "82";
        break;
      case "ภูเก็ต":
        $codeprovince = "83";
        break;
      case "สุราษฎร์ธานี":
        $codeprovince = "84";
        break;
      case "ระนอง":
        $codeprovince = "85";
        break;
      case "ชุมพร":
        $codeprovince = "86";
        break;
      case "สงขลา":
        $codeprovince = "90";
        break;
      case "สตูล":
        $codeprovince = "91";
        break;
      case "ตรัง":
        $codeprovince = "92";
        break;
      case "พัทลุง":
        $codeprovince = "93";
        break;
      case "ปัตตานี":
        $codeprovince = "94";
        break;
      case "ยะลา":
        $codeprovince = "95";
        break;
      case "นราธิวาส":
        $codeprovince = "96";
        break;
      default:
        $codeprovince = "";
    }

    switch ($data['ParentCode']) {
      case "2406-0000000004":
        $name = "Cpig";
        break;
      case "2406-0000000005":
        $name = "Cpil";
        break;
      case "2406-0000000006":
        $name = "Cpiu";
        break;
      case "2406-0000000007":
        $name = "Cpi".$codeprovince;
        break;
      case "2406-0000000008":
        $name = "Ppi";
        break;
      case "2406-0000000009":
        $name = "Csi";
        break;
      case "2406-00000000010":
        $name = "Rftiq";
        break;
      case "2406-0000000011":
        $name = "Exi";
        break;
      case "2406-0000000012":
        $name = "cci";
        break;
      case "2406-0000000013":
        $name = "ccs_q_";
        break;
      case "2406-0000000028":
        $name = "";
        break;
      default:
        $name = "";
    }

    $files = ['ImgFile','AttachFile','ImgFileEn'];
    foreach ($files as $file) { // วนลูปเพื่อตรวจสอบว่ามีการ upload file หรือไม่
      if(isset($data[$file])){
        if ($data[$file] != null) {
          $upload_result = (!empty($data[$file]) && strpos($data[$file], 'data:;base64,') === false) ? upload_file_function1($data[$file],"economic",$name) : [];  // ถ้ามีการ upload file ให้ upload แล้วเก็บ path ลง database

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


    $m_model = new MT_Economic_Model;
    $u_model = new Utils_Model;
    $oid = $data['Oid'];
    $key = $data['EconomicCode'];

    //Save Data
    try {
      unset($data['Oid']);
      unset($data['CreateTime']);
      unset($data['CreateUserCode']);
      unset($data['EconomicCode']);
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
  public function delete($key = null,$usercode=null)
  {
    $u_model = new Utils_Model;
    $m_model = new MT_Economic_Model;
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
    $m_model = new MT_Economic_Model;
    $data = $m_model->getFront($find);
    $cnt = count($data);
    $u_model = new Utils_Model;
    //$label = $u_model->getLabel($tbl, $this->schema,$col);
    $result['result'] = ['data' => $data, 'count' => $cnt];
    return $this->respond($result);
  }
}
