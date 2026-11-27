<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\Utils_Model;
use App\Models\SYS_Find_Model;
use App\Models\SYS_Config_Model;

class SYS_Find extends ResourceController
{
  protected $format = 'json';
  protected $schema = 'dbo';
  protected $table = 'SYS_Config';

  public function __construct()
  {
    header('Content-Type: application/json; charset=utf-8');    
  }

  public function index($value=null,$type=null)
  {
    $m_model = new SYS_Find_Model();
    $result = $m_model->getList($value,$type);
    return $this->respond($result);
  }

  public function findKeyword($value=null)
  {
    $m_model = new SYS_Find_Model();
    $result = $m_model->getfindKeyword($value);
    return $this->respond($result);
  }

}
