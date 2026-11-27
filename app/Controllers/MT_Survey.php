<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\Utils_Model;
use App\Models\MT_Survey_Model;

class MT_Survey extends ResourceController
{

  public function __construct()
  {
    header('Content-Type: application/json; charset=utf-8');
  }

  protected $format = 'json';
  protected $schema = 'dbo';
  protected $table = 'VW_MT_Survey';

  //GET
  public function index()
  {
    $m_model = new MT_Survey_Model();
    $data = $m_model->getList();
    $cnt = count($data);
    $u_model = new Utils_Model;
    //$label = $u_model->getLabel($this->table, $this->schema);
    $action = ['add' => true, 'edit' => true, 'delete' => true, 'view' => true];
    //$result['result'] = ['data' => $data, 'label' => $label, 'count' => $cnt, 'action' => $action];
    $result['result'] = ['data' => $data, 'count' => $cnt, 'action' => $action];
    return $this->respond($result);
  }

  //GET
  public function new($surveyType=1,$parentCode=null)
  {
    $m_model = new MT_Survey_Model;
    $data = $m_model->getNew($surveyType,$parentCode);
    $u_model = new Utils_Model;
    //$label = $u_model->getLabel($this->table, $this->schema);
    $result = ['data' => $data];
    return $this->respond($result);
  }

  //GET
  // public function newAnswer()
  // {
  //   $m_model = new MT_Survey_Model;
  //   $data = $m_model->getNewAnswer();
  //   // $u_model = new Utils_Model;
  //   // $label = $u_model->getLabel($this->table, $this->schema);
  //   $result = ['data' => $data];
  //   return $this->respond($result);
  // }

  //GET
  public function show($code = null)
  {
    $m_model = new MT_Survey_Model;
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

    $m_model = new MT_Survey_Model();
    $u_model = new Utils_Model;
    $oid = $data['Oid'];
    $key = $data['SurveyCode'];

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


    $m_model = new MT_Survey_Model();
    $u_model = new Utils_Model;
    $oid = $data['Oid'];
    $key = $data['SurveyCode'];
    // $data['PersonName'] = $data['PName'] . $data['FName'] . ' ' . $data['SName'];

    //Save Data
    try {
      unset($data['Oid']);
      unset($data['CreateTime']);
      unset($data['CreateUserCode']);
      unset($data['SurveyCode']);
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
    $m_model = new MT_Survey_Model();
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

  public function SaveAnswerGuest()
  {
    $m_model = new MT_Survey_Model();
    $value = json_decode(file_get_contents('php://input'), true);
    $data = $value['data'];
    // print_r($data);
    // return $this->respond($data);

    $save_result = $m_model->getSaveAnswerGuest($data);
    if ($save_result) {        
      $result = ['result' => 'success'];
      $this->sendEmail();
      return $this->respond($result);
    }
    else{
      $result = ['result' => 'fail'];
      return $this->respond($result);      
    }
  }

  public function sendEmail()
  {
    $m_model = new MT_Survey_Model();
    $data = $m_model->getAnswerGuestEmail();
    $count = 0;
    foreach($data AS $v)
    {
      $email = $v['GuestEmail'];
      $dest = ['email_name' => $email
        ,'email' => $email
        ,'subject' => 'TPSO respond message'
        ,'body' => 'Thank you for answering the questionnaire.'
        ];

      $result = fn_sendemail($dest);

      if ($result['result'] == 'success')
      {
        $m_model->getAnswerGuestEmailUpd($email);
        $count += 1;
      }
    }
    $result = ['SendEmail' => $count];
    return $this->respond($result);    

  }

  public function AnswerGuestValue($SurveyCode)
  {
    $m_model = new MT_Survey_Model();
    $result = $m_model->getAnswerGuestValue($SurveyCode);
    return $this->respond($result);
  }

  public function AnswerGuestValue2()
  {
    $m_model = new MT_Survey_Model();
    $result = $m_model->getAnswerGuestValue2();
    return $this->respond($result);
  }
}
