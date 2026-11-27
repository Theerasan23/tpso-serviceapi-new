<?php 

namespace App\Controllers; 

use CodeIgniter\RESTful\ResourceController;
use App\Models\Utils_Model;
use PhpParser\Node\Stmt\Return_;

class Utils extends ResourceController 
{
  protected $format = 'json';

  //GET
  public function getGuid(){
    $m_model = new Utils_Model;
    $result = ['result' => $m_model->getGuid()];
    return $this->respond($result);
  }

  //GET
  public function getDateTime(){
    $m_model = new Utils_Model;
    $result = ['result' => $m_model->getDateTime()];
    return $this->respond($result);
  }
  
  //GET
  public function getDate(){
    $m_model = new Utils_Model;
    $result = ['result' => $m_model->getDate()];
    return $this->respond($result);
  }   

  //GET //public function getNewArray($tbl,$schema=null)
  public function getNewRecord(){
    $data = $this->request->getGet();
    $tbl = null;
    if (isset($data['table'])){
      $tbl = $data['table'];
    }
    $schema = null;
    if (isset($data['schema'])){
      $schema = $data['schema'];
    }
    if (is_null($schema)){
      $schema = 'dbo';
    }
    $m_model = new Utils_Model;
    return $this->respond($m_model->getNewRecord($tbl,$schema));  
  }

  //GET
  public function getLabel(){
    $data = $this->request->getGet();
    $tbl = null;
    if (isset($data['table'])){
      $tbl = $data['table'];
    }
    $schema = null;
    if (isset($data['schema'])){
      $schema = $data['schema'];
    }
    if (is_null($schema)){
      $schema = 'dbo';
    }    
    $m_model = new Utils_Model;
    $result = ['result' => $m_model->getLabel($tbl,$schema)];
    return $this->respond($result);
  }

  //GET
  public function getFlagTable(){
    $data = $this->request->getGet();
    $tbl = null;
    if (isset($data['table'])){
      $tbl = $data['table'];
    }
    $schema = null;
    if (isset($data['schema'])){
      $schema = $data['schema'];
    }
    if (is_null($schema)){
      $schema = 'dbo';
    }    
    $m_model = new Utils_Model;
    $result = ['result' => $m_model->getFlagTable($tbl,$schema)];
    return $this->respond($result);
  }  

  //GET
  public function getMessage($code=null){            
    $m_model = new Utils_Model;
    $result = ['result' => $m_model->getMessage($code)];
    return $this->respond($result);
  }

  //GET
  public function getGenCode($key)
  {
    // echo $key;
    $u_model = new Utils_Model();
    $value = $u_model->getGenCode($key);
    $result = ['result' => $value];
    return $this->respond($result);
  }



}