<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\MT_Document_Share_Model;
use App\Models\Utils_Model;

/**
 * Share_Document — Public API สำหรับแชร์ข้อมูล MT_Document
 *
 * ไม่ต้องการ JWT (ข้อมูลสาธารณะ) แต่ยังอยู่ภายใต้ ThrottleFilter
 *
 * Endpoints:
 *   GET  /share/document               → รายการเอกสารทั้งหมด (paginated)
 *   GET  /share/document/list          → รายการทั้งหมด (ไม่ paginate)
 *   GET  /share/document/detail/{code} → รายละเอียดเอกสารจาก DocumentCode
 */
class Share_Document extends ResourceController
{
    protected $format = 'json';
    protected $schema = 'dbo';

    private const PER_PAGE = 100;   
    public function __construct()
    {
        header('Content-Type: application/json; charset=utf-8');

        /*
        $allowed = ['https://tpso.go.th', 'https://www.tpso.go.th'];
        $origin  = $_SERVER['HTTP_ORIGIN'] ?? '';
        if (in_array($origin, $allowed, true)) {
            header("Access-Control-Allow-Origin: {$origin}");
        }
        */
    }

    // ─────────────────────────────────────────────────
    // GET /share/document?page=0&limit=100&search=xxx
    // ─────────────────────────────────────────────────
    public function index()
    {
        $page   = (int)($this->request->getGet('page')   ?? 0);
        $limit  = (int)($this->request->getGet('limit')  ?? self::PER_PAGE);
        $search = $this->request->getGet('search') ?? null;

        $limit = min($limit, 100);

        $m_model = new MT_Document_Share_Model;
        $data    = $m_model->getList($page, $limit, $search);  
        $total   = $m_model->count($search);                 

        $totalPage = ($total > 0) ? (int)ceil($total / $limit) : 0;

        $result = [
            'data'       => $data,
            'pagination' => [
                'page'      => $page,
                'limit'     => $limit,
                'total'     => (int)$total,
                'totalPage' => $totalPage,
            ],
        ];

        return $this->respond(['result' => $result]);
    }

    // ─────────────────────────────────────────────────
    // GET /share/document/list
    // ─────────────────────────────────────────────────
    public function list()
    {
        $m_model = new MT_Document_Share_Model;
        $data    = $m_model->getListAll();

        $result = [
            'data'  => $data,
            'count' => count($data),
        ];

        return $this->respond(['result' => $result]);
    }

    // ─────────────────────────────────────────────────
    // GET /share/document/detail/{code}
    // ─────────────────────────────────────────────────
    public function detail($code = null)
    {
        if (empty($code)) {
            return $this->respond([
                'result'  => 'error',
                'message' => 'DocumentCode is required',
            ], 400);
        }

        $m_model = new MT_Document_Share_Model;
        $data    = $m_model->getDetail($code);

        if (empty($data)) {
            return $this->respond([
                'result'  => 'error',
                'message' => 'Document not found',
            ], 404);
        }

        // sanitize URL (http → https)
        if (!empty($data['Detail'])) {
            $data['Detail'] = str_replace('http://', 'https://', $data['Detail']);
        }
        if (!empty($data['LinkURL'])) {
            $data['LinkURL'] = str_replace('http://', 'https://', $data['LinkURL']);
        }

        return $this->respond(['result' => $data]);
    }
}