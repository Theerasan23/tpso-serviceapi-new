<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\MT_Survey_Model;
use App\Models\Utils_Model;

class Survey extends ResourceController
{
    protected $format = 'json';
    protected $schema = 'dbo';
    protected $table = 'MT_Survey';

    public function __construct()
    {
        header('Content-Type: application/json; charset=utf-8');
        
        
    }

    public function index()
    {
        $m_model = new MT_Survey_Model;
        $data = $m_model->getList();
        $cnt = count($data);
        $u_model = new Utils_Model;
        $label = $u_model->getLabel($this->table, $this->schema);
        $result['result'] = ['data' => $data, 'label' => $label, 'count' => $cnt];
        return $this->respond($result);
    }

  //GET
  public function new()
  {
    $m_model = new MT_Survey_Model;
    $data = $m_model->getNew();
    $u_model = new Utils_Model;
    $label = $u_model->getLabel($this->table, $this->schema);
    $action = ['add' => true, 'edit' => true, 'delete' => true, 'view' => true];
    $result = ['data' => $data, 'label' => $label, 'action' => $action];
    $output = ['result' => $result];
    return $this->respond($output);
  }

  //GET
  public function show($code = null)
  {
    $m_model = new MT_Survey_Model;
    $data = $m_model->getView($code);

    $u_model = new Utils_Model;
    $label = $u_model->getLabel($this->table, $this->schema);
    $action = ['add' => true, 'edit' => true, 'delete' => true, 'view' => true];

    $result = ['data' => $data, 'label' => $label, 'action' => $action];
    $output = ['result' => $result];
    return $this->respond($output);
  }

  //POST
  public function create()
  {
    $value = json_decode(file_get_contents('php://input'), true);

    /**** Save ข้อมูลลง Table หลัก ****/
    $data = $value;
    $m_model = new MT_Survey_Model;
    $u_model = new Utils_Model;
    $oid = $data['Oid'];
    $key = $data['SurveyCode'];
    // print_r($data);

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
    $m_model = new MT_Survey_Model;
    $u_model = new Utils_Model;
    $oid = $data['Oid'];
    $key = $data['SurveyCode'];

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

    //SaveOK
    $result = ['result' => 'success'];
    return $this->respond($result);
  }  

  //DELETE
  public function delete($key = null)
  {
    $m_model = new MT_Survey_Model;
    $delete_result = $m_model->getDelete($key);
    if ($delete_result) {
      $result = ['result' => 'success'];
      return $this->respond($result);
    }    
  }  




    public function user_list()
    {
        $result = [];
        $data = [];
        for ($i = 1; $i < 100; $i++) {
            $data[] = [
                "id"   => $i,
                "name" => "ชื่อแบบสอบถาม ".$i,
                "num_do" => rand(1, 100),
                "num_question" => rand(1, 100),
                "dateTimeEnd" => date('Y-m-d H:i:s' , strtotime('+'.rand(1, 100).' days')),
                "public" => "1",
                "status" => "1",
            ];
        }

        $result['result'] = [
            "data" => [
                'label' => [
                    'name'          => 'ชื่อแบบสอบถาม',
                    'num_do'        => 'จำนวนผู้ตอบแบบสอบถาม',
                    'num_question'        => 'จำนวนคำถาม',
                    'dateTimeEnd'   => 'วันที่สิ้นสุด',
                ],
                'data' => $data,
                "action" => [
                    "add" => false,
                    "edit" => false,
                    "delete" => false , 
                    "view" => true
                ]
            ]
        ];
        return $this->respond($result);



    }



    public function user_details()
    {

    }





    public function admin()
    {
        $result = [];
        $data = [];
        for ($i = 1; $i < 100; $i++) {
            $data[] = [
                "id"   => $i,
                "name" => "ชื่อแบบสอบถาม ".$i,
                "num_do" => rand(1, 100),
                "num_question" => rand(1, 100),
                "dateTimeEnd" => date('Y-m-d H:i:s' , strtotime('+'.rand(1, 100).' days')),
                "public" => "1",
                "status" => "1",
            ];
        }

        $result['result'] = [
            "data" => [
                'label' => [
                    'name'          => 'ชื่อแบบสอบถาม',
                    'num_do'        => 'จำนวนผู้ตอบแบบสอบถาม',
                    'num_question'        => 'จำนวนคำถาม',

                    'dateTimeEnd'   => 'วันที่สิ้นสุด',
                    "public"        => "เปิด/ปิด การมองเห็น",
                    "status"        => "เปิด/ปิด สถานะ",
                ],
                'data' => $data,
                "action" => [
                    "add" => true,
                    "edit" => true,
                    "delete" => true,
                    "view" => true
                ]
            ]
        ];
        return $this->respond($result);
    }
}
