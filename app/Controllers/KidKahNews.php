<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\Utils_Model;
use App\Models\MT_KidKahNews_Model;
use App\Models\MT_NewsLineCategory2_Model;
use App\Models\MT_NewsLineDisplayOpt_Model;
use App\Models\MT_NewsLineImage_Model;
use App\Models\MT_NewsLineTag_Model;
use App\Models\MT_NewsLineAttach_Model;
use App\Models\MT_NewsLineLink_Model;
use App\Models\MT_NewsLineDimension_Model;
use App\Models\MT_NewsLineArea_Model;
use App\Models\MT_NewsLinePersonType_Model;
use App\Models\MT_NewsLineHotIssue_Model;
use App\Models\MT_NewsLineFormat_Model;
use App\Models\MT_NewsLineTIG_Model;

class KidKahNews extends ResourceController
{

  public function __construct()
  {
    header('Content-Type: application/json; charset=utf-8');
  }


  protected $format = 'json';
  protected $schema = 'dbo';
  protected $table = 'VW_MT_NewsKidKah';

  //GET
  public function index()
  {
    header('Content-Type: text/html; charset=utf-8');
    //show Error
    // ini_set('display_errors', 1);


    $input = $this->request->getGet();

    if (empty($input)) {
      //ถ้า 
      $value = json_decode(file_get_contents('php://input'), true);
      //   {
      //     "from_date":"2023-04-18",
      //     "to_date":"2023-04-30"
      //  }  
      $date1 = isset($value['from_date']) ? $value['from_date'] : null;
      $date2 = isset($value['to_date']) ? $value['to_date'] : null;
      $limit = isset($value['limit']) ? $value['limit'] : null;
      $page  = isset($value['page']) ? $value['page']   : null;
    } else {
      //https://serviceapi.tpso.go.th/KidKahNews?from_date=2023-04-18&to_date=2022-04-19 
      $date1 = isset($input['from_date']) ? $input['from_date'] : null;
      $date2 = isset($input['to_date']) ? $input['to_date'] : null;
      $limit = isset($input['limit']) ? $input['limit'] : null;
      $page  = isset($input['page']) ? $input['page']   : null;
    }


    $m_model = new MT_KidKahNews_Model;
    $data = $this->LoadList($m_model->getList($date1, $date2, $limit, $page));
    // $cnt = count($data);
    // $u_model = new Utils_Model;
    // $label = $u_model->getLabel($this->table, $this->schema);
    // $result = ['data' => $data];

    return $this->respond($data);

    /*
    // ต้องการใช้ Json ออกมาเป็นแบบนี้
      {
        'news_title_th'     : "ดัชนีราคาผู้บริโภคของไทย เดือนพฤศจิกายน 2565",
        'news_detail_th'    : "นายพูนพงษ",
        'kk_cover'          : "http://tpso.go.th/new/resource/news/6b4262ca2b2d4526d30018a65b4f6b0b.jpg",
        'kk_owner'          : "สำนักงานนโยบายและยุทธศาสตร์การค้า กระทรวงพาณิชย์",
        'kk_dimensions'     : "สถานการณ์ภาพรวม, ดัชนีและตัวชี้วัด",
        'kk_area'           : "ในประเทศ",
        'kk_type_people'    : "ผู้บริโภค, ผู้ประกอบการ, เจ้าหน้าที่รัฐ",
        'kk_group'          : "Trade Insight, เศรษฐกิจจังหวัด, ดัชนีเศรษฐกิจการค้า",
        'kk_data_type'      : "ข่าว, บทวิเคราะห์",
        'kk_display'        : "Post, Trade insight",
      }
    */
  }

  private function LoadList($arr)
  {
    $dataArr = $arr["data"];
    $data = [];
    foreach ($dataArr as $value) {
      $v = $this->LoadValue($value);
      array_push($data, $v);
    }
    $result = ["data" => $data,"page_count" => $arr["page_count"]];

    return $result;
  }

  private function LoadValue($value)
  {
    $code = $value['NewsCode'];

    //LoadLineCategory
    $m_obj = new \App\Models\MT_NewsLineCategory_Model();
    $data_line = $m_obj->getListValue($code, '%', '1');
    $sDimension = '';
    $sArea = '';
    $sPersonType = '';
    $sCategory = '';
    $sFormat = '';
    $sDisplayOpt = '';
    foreach ($data_line as $data) {
      if ($data['CategoryType'] == 'DIMENSION') {
        if (!empty($sDimension)) {
          $sDimension = $sDimension . ',';
        }
        $sDimension = $sDimension . $data['NewsCategoryName'];
      } elseif ($data['CategoryType'] == 'AREA') {
        if (!empty($sArea)) {
          $sArea = $sArea . ',';
        }
        $sArea = $sArea . $data['NewsCategoryName'];
      } elseif ($data['CategoryType'] == 'PERSONTYPE') {
        if (!empty($sPersonType)) {
          $sPersonType = $sPersonType . ',';
        }
        $sPersonType = $sPersonType . $data['NewsCategoryName'];
      } elseif ($data['CategoryType'] == 'CATEGORY2') {
        if (!empty($sCategory)) {
          $sCategory = $sCategory . ',';
        }
        $sCategory = $sCategory . $data['NewsCategoryName'];
      } elseif ($data['CategoryType'] == 'FORMAT') {
        if (!empty($sFormat)) {
          $sFormat = $sFormat . ',';
        }
        $sFormat = $sFormat . $data['NewsCategoryName'];
      } elseif ($data['CategoryType'] == 'DISPLAYOPT') {
        if (!empty($sDisplayOpt)) {
          $sDisplayOpt = $sDisplayOpt . ',';
        }
        $sDisplayOpt = $sDisplayOpt . $data['NewsCategoryName'];
      }
    }
    $value['kk_dimensions'] = $sDimension;
    $value['kk_area'] = $sArea;
    $value['kk_type_people'] = $sPersonType;
    $value['kk_group'] = $sCategory;
    $value['kk_data_type'] = $sFormat;
    $value['kk_display'] = $sDisplayOpt;


    // //Dimension
    // $s = '';
    // $m_lineDimension = new MT_NewsLineDimension_Model;
    // $data_line = $m_lineDimension->getList($code);
    // foreach ($data_line AS $data)
    // {
    //   if (! empty($s)){
    //     $s = $s . ',';
    //   }
    //   $s = $s . $data['NewsDimensionName'];
    // }
    // $value['kk_dimensions'] = $s;

    // //Area
    // $s = '';
    // $m_lineArea = new MT_NewsLineArea_Model;
    // $data_line = $m_lineArea->getList($code);
    // foreach ($data_line AS $data)
    // {
    //   if (! empty($s)){
    //     $s = $s . ',';
    //   }
    //   $s = $s . $data['NewsAreaName'];
    // }
    // $value['kk_area'] = $s;

    // //PersonType
    // $s = '';
    // $m_personType = new MT_NewsLinePersonType_Model;
    // $data_line = $m_personType->getList($code);
    // foreach ($data_line AS $data)
    // {
    //   if (! empty($s)){
    //     $s = $s . ',';
    //   }
    //   $s = $s . $data['NewsPersonTypeName'];
    // }
    // $value['kk_type_people'] = $s;    


    // //Category
    // $s = '';
    // $m_lineCate = new MT_NewsLineCategory2_Model;
    // $data_line = $m_lineCate->getList($code);
    // foreach ($data_line AS $data)
    // {
    //   if (! empty($s)){
    //     $s = $s . ',';
    //   }
    //   $s = $s . $data['NewsCategoryName'];
    // }
    // $value['kk_group'] = $s;

    // //Format
    // $s = '';
    // $m_lineFmt = new MT_NewsLineFormat_Model;
    // $data_line = $m_lineFmt->getList($code);
    // foreach ($data_line AS $data)
    // {
    //   if (! empty($s)){
    //     $s = $s . ',';
    //   }
    //   $s = $s . $data['NewsFormatName'];
    // }
    // $value['kk_data_type'] = $s;

    // //Display
    // $s = '';
    // $m_lineDisplay = new MT_NewsLineDisplayOpt_Model;
    // $data_line = $m_lineDisplay->getList($code);
    // foreach ($data_line AS $data)
    // {
    //   if (! empty($s)){
    //     $s = $s . ',';
    //   }
    //   $s = $s . $data['NewsDisplayOptName'];
    // }
    // $value['kk_display'] = $s;    

    unset($value['NewsCode']);
    return $value;
  }
}
