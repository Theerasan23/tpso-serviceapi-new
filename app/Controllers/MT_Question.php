<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\Utils_Model;
use App\Models\MT_Question_Model;
use Symfony\Component\Console\Question\Question;

class MT_Question extends ResourceController
{

  public function __construct()
  {
    header('Content-Type: application/json; charset=utf-8');
  }

  protected $format = 'json';
  protected $schema = 'dbo';
  protected $table = 'MT_Question';

  //GET
  public function index()
  {
    $m_model = new MT_Question_Model();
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
    $m_model = new MT_Question_Model();
    $data = $m_model->getNew();
    $data['Anwser'] = [];
    $u_model = new Utils_Model;
    $label = $u_model->getLabel($this->table, $this->schema);
    $result = ['data' => $data, 'label' => $label];
    $output = ['result' => $result];
    return $this->respond($output);
  }

  //GET
  public function show($code = null)
  {
    $m_model = new MT_Question_Model();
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
    $m_model = new MT_Question_Model();
    $u_model = new Utils_Model;
    $oid = $data['Oid'];
    $key = $data['QuestionCode'];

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

  //PUT
  public function update($key = null)
  {
    $value = json_decode(file_get_contents('php://input'), true);  //$this->request->getRawInput();

    /**** Save ข้อมูลลง Table หลัก ****/
    $data = $value;
    $m_model = new MT_Question_Model();
    $u_model = new Utils_Model;
    $oid = $data['Oid'];
    $key = $data['QuestionCode'];

    //Save Data
    try {
      unset($data['Oid']);
      unset($data['CreateTime']);
      unset($data['CreateUserCode']);
      unset($data['QuestionCode']);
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
  public function delete($key = null,$usercode = null)
  {
    $u_model = new Utils_Model;
    $m_model = new MT_Question_Model();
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

  public function NewAnswer()
  {
    $m_model = new MT_Question_Model();
    $data = $m_model->getNewAnswer();
    $u_model = new Utils_Model;
    $label = $u_model->getLabel("MT_QuestionAnswer", $this->schema);
    $result = ['data' => $data, 'label' => $label];
    $output = ['result' => $result];
    return $this->respond($output);    

  }

  public function getFront()
  {
    $m_model = new MT_Question_Model();
    $data = $m_model->getViewFront();
    return $this->respond($data);
  }

  public function getFrontAll()
  {
    $m_model = new MT_Question_Model();
    $data = $m_model->getViewFrontAll();
    return $this->respond($data);
  }

  public function getFrontOld()
  {
    $m_model = new MT_Question_Model();
    $data = $m_model->getViewFrontOld();
    return $this->respond($data);
  }  

  public function getFrontVote()
  {
    $m_model = new MT_Question_Model();
    $data = $m_model->getViewFrontVote();
    return $this->respond($data);
  }   

  public function AnswerGuest()
  {
    // {
    //   "QuestionCode":"2305-0000000003",
    //   "Answer":1,
    //   "GuestEmail":"xxx@hotmail.com"
    // }
    $data = json_decode(file_get_contents('php://input'), true);
    $m_model = new MT_Question_Model();
    $save_result = $m_model->getAnswerGuest($data);
    if ($save_result) {
      $result = ['result' => 'success'];
      return $this->respond($result);
    }    
  }
  

  
}
