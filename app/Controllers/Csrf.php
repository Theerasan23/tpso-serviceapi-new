<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class Csrf extends ResourceController
{

    public function __construct()
    {
        header('Content-Type: application/json; charset=utf-8');
        
        
    }

    
    public function generateCsrf()
    {
        return $this->response->setJSON([
            'csrf_token' => csrf_token()
        ]);
    }

    public function validateCsrf()
    {
        $header_token = $this->request->getHeader('X-CSRF-TOKEN');
        $session_token = session()->get('CSRFToken');

        if ($header_token === $session_token) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'CSRF token is valid']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid CSRF token']);
        }
    }
}


