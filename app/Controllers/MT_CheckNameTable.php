<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\MT_CheckNameTable_Model;

class MT_CheckNameTable extends ResourceController
{

  public function __construct()
  {
    header('Content-Type: application/json; charset=utf-8');
  }

  protected $format = 'json';
  protected $schema = 'dbo';

  public function getName()
  {
    $value = json_decode(file_get_contents('php://input'), true);
    $model = new MT_CheckNameTable_Model;
    $data = $model->getNameModel($value);

    return $this->respond(['status' => 'success', 'data' => $data], 200);
  }
}
