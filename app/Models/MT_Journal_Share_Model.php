<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Utils_Model;

/**
 * MT_Journal_Share_Model — Methods สำหรับ Share API
 *
 * Methods:
 *   getList($page, $limit, $search)  → paginated list (ApiStatus = ON)
 *   count($search)                   → total count สำหรับ pagination
 *   getListAll()                     → all (no pagination)
 *   getDetail($journalCode)          → detail by JournalCode
 */
class MT_Journal_Share_Model extends Model
{
    protected $DBGroup    = 'default';
    protected $schema     = 'dbo';
    protected $table      = 'MT_Journal';
    protected $primaryKey = 'JournalCode';
    protected $returnType = 'array';

    // ─────────────────────────────────────────────────
    // รายการวารสาร (paginated) — ApiStatus = ON
    // ─────────────────────────────────────────────────
    public function getList(int $page = 0, int $limit = 100, ?string $search = null): array
    {
        $tbl    = 'VW_MT_Journal';
        $offset = $page * $limit;

        $cols = implode(', ', [
            'JournalCode',
            'JournalType',      
            'JournalSlug',
            'JournalTitle',
            'JournalDetail',
            'JournalTitleEn',
            'JournalDetailEn',
            'JournalAuthor',
            'PublishStatus',
            'PublishStartTime',
            'PublishEndTime',
            'ParentCode',
        ]);

        if (!empty($search)) {
            $searchParam = '%' . $search . '%';
            $sql = "
                SELECT {$cols}
                FROM dbo.VW_MT_Journal
                WHERE ApiStatus = 'ON'
                  AND (
                      JournalTitle   LIKE ?
                   OR JournalTitleEn LIKE ?
                   OR EXISTS (
                          SELECT 1 FROM STRING_SPLIT(JournalAuthor, ',') AS _a
                          WHERE TRIM(_a.value) LIKE ?
                      )
                  )
                ORDER BY PublishStartTime DESC
                OFFSET ? ROWS FETCH NEXT ? ROWS ONLY
            ";
            return $this->db->query($sql, [
                $searchParam, $searchParam, $searchParam, $offset, $limit,
            ])->getResultArray();
        }

        $builder = $this->db->table($tbl);
        $builder->select($cols);
        $builder->where('ApiStatus', 'ON');
        $builder->orderBy('PublishStartTime', 'DESC');
        $builder->limit($limit, $offset);

        return $builder->get()->getResultArray();
    }

    // ─────────────────────────────────────────────────
    // นับจำนวนทั้งหมด (สำหรับ pagination)
    // ─────────────────────────────────────────────────
    public function count(?string $search = null): int
    {
        $tbl = 'dbo.VW_MT_Journal';

        if (!empty($search)) {
            $searchParam = '%' . $search . '%';
            $sql = "
                SELECT COUNT(*) AS cnt
                FROM {$tbl}
                WHERE ApiStatus = 'ON'
                  AND (
                      JournalTitle   LIKE ?
                   OR JournalTitleEn LIKE ?
                   OR EXISTS (
                          SELECT 1 FROM STRING_SPLIT(JournalAuthor, ',') AS _a
                          WHERE TRIM(_a.value) LIKE ?
                      )
                  )
            ";
            $row = $this->db->query($sql, [$searchParam, $searchParam, $searchParam])->getRowArray();
            return (int)($row['cnt'] ?? 0);
        }

        $builder = $this->db->table($tbl);
        $builder->where('ApiStatus', 'ON');
        return (int)$builder->countAllResults();
    }

    // ─────────────────────────────────────────────────
    // รายการทั้งหมดแบบ flat (ไม่ paginate)
    // ─────────────────────────────────────────────────
    public function getListAll(): array
    {
        $tbl  = 'VW_MT_Journal';
        $cols = implode(', ', [
            'JournalCode',
            'JournalType',      
            'JournalSlug',
            'JournalTitle',
            'JournalDetail',
            'JournalTitleEn',
            'JournalDetailEn',
            'JournalAuthor',
            'PublishStatus',
            'PublishStartTime',
            'PublishEndTime',
            'ParentCode',
        ]);

        $builder = $this->db->table($tbl);
        $builder->select($cols);
        $builder->where('ApiStatus', 'ON');
        $builder->orderBy('PublishStartTime', 'DESC');

        return $builder->get()->getResultArray();
    }

    // ─────────────────────────────────────────────────
    // รายละเอียดวารสารจาก JournalCode
    // ─────────────────────────────────────────────────
    public function getDetail(string $code): ?array
    {
        $tbl     = 'VW_MT_Journal';
        $builder = $this->db->table($tbl);
        $builder->where('JournalCode', $code);
        $builder->where('ApiStatus',   'ON');
        $builder->limit(1);

        $data = $builder->get()->getRowArray();
        return $data ?: null;
    }
}