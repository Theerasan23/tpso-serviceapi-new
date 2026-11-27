<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\Utils_Model;
use App\Models\MT_MenuFront_Model;

class MT_MenuFront extends ResourceController
{

  public function __construct()
  {
    header('Content-Type: application/json; charset=utf-8');
  }

  protected $format = 'json';
  protected $schema = 'dbo';
  protected $table = 'VW_MT_MenuFront';

  // หน้าบ้าน
  public function index()
  {
    $m_model = new MT_MenuFront_Model;
    $data = $m_model->getList();

    // $resultData = [];
    // foreach ($data as $key => $value) {
    //   $resultData[] = $value;
    // } 
    $out['result'] = ['data' => $data];
    return $this->respond($out);
  }

}
