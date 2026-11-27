<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\MT_Journal_Share_Model;
use App\Models\Utils_Model;

/**
 * Share_Journal — Public API สำหรับแชร์ข้อมูล MT_Journal
 *
 * ไม่ต้องการ JWT (ข้อมูลสาธารณะ) แต่ยังอยู่ภายใต้ ThrottleFilter
 *
 * Endpoints:
 *   GET  /share/journal                → รายการวารสารทั้งหมด (paginated)
 *   GET  /share/journal/list           → รายการทั้งหมด (ไม่ paginate)
 *   GET  /share/journal/detail/{code}  → รายละเอียดวารสารจาก JournalCode
 */
class Share_Journal extends ResourceController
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
    // GET /share/journal?page=0&limit=100&search=xxx
    // ─────────────────────────────────────────────────
    public function index()
    {
        $page   = (int)($this->request->getGet('page')   ?? 0);
        $limit  = (int)($this->request->getGet('limit')  ?? self::PER_PAGE);
        $search = $this->request->getGet('search') ?? null;

        $limit = min($limit, 100);

        $m_model = new MT_Journal_Share_Model;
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
    // GET /share/journal/list
    // ─────────────────────────────────────────────────
    public function list()
    {
        $m_model = new MT_Journal_Share_Model;
        $data    = $m_model->getListAll();

        $result = [
            'data'  => $data,
            'count' => count($data),
        ];

        return $this->respond(['result' => $result]);
    }

    // ─────────────────────────────────────────────────
    // GET /share/journal/detail/{code}
    // ─────────────────────────────────────────────────
    public function detail($code = null)
    {
        if (empty($code)) {
            return $this->respond([
                'result'  => 'error',
                'message' => 'JournalCode is required', 
            ], 400);
        }

        $m_model = new MT_Journal_Share_Model;
        $data    = $m_model->getDetail($code);

        if (empty($data)) {
            return $this->respond([
                'result'  => 'error',
                'message' => 'Journal not found',
            ], 404);
        }

        return $this->respond(['result' => $data]);
    }
}