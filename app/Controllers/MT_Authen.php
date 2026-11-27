<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\MT_User_Model;

class MT_Authen extends ResourceController
{
    public function __construct()
    {
        header('Content-Type: application/json; charset=utf-8');
        
        
    }

    protected $format = 'json';
    protected $schema = 'dbo';

    //POST
    public function login()
    {
        $data = json_decode(file_get_contents('php://input'), true);

        $m_model = new MT_User_Model;
        $res = $m_model->login($data['email'], $data['password']);

        if ($res != '') {
            return $this->respond(['result' => 'success']);
        } else {
            return $this->respond(['result' => 'fail']);
        }

        //return $this->respond($res);
    }

    public function register()
    {
        $data = json_decode(file_get_contents('php://input'), true);

        try {
            $m_model = new MT_User_Model;
            $m_model->getInsert($data);
        } catch (\Exception $e) {
            $result = ['result' => 'error', 'message' => $e->getMessage()];
            return $this->respond($result);
        }

        $result = ['result' => 'success'];
        return $this->respond($result);
    }

    public function fotgotpassword()
    {
        $data = json_decode(file_get_contents('php://input'), true);

        return $this->respond($data);
    }
}
