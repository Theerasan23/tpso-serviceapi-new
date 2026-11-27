<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Utils_Model;

class MT_Journal_Model extends Model
{
    protected $DBGroup = 'default';
    protected $schema = 'dbo';
    protected $table = 'MT_Journal';
    protected $primaryKey = 'JournalCode';
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $useTimestamps = true;

    public function getList()
    {
        $tbl = 'VW_MT_Journal';
        $builder = $this->db->table($tbl);
        $builder->orderBy('CTE_Order');
        $query = $builder->get();
        return $query->getResultArray();
    }

    public function getFront($slug = null)
    {
        $tbl = 'VW_MT_JournalFront';
        $builder = $this->db->table($tbl);
        if (!is_null($slug)) {
            $builder->where(['JournalSlug' => $slug]);
        }
        $builder->orderBy('JournalSlug');
        $query = $builder->get();
        return $query->getResultArray();
    }

    public function getView($key)
    {
        $builder = $this->db->table($this->table);
        $query = $builder->getWhere([$this->primaryKey => $key]);
        return $query->getRowArray();
    }

    // private function createCteArray($arr)
    // {
    //     $max_level = 0;
    //     foreach ($arr as $value) {
    //         if ($value["CTE_Level"] > $max_level) {
    //             $max_level =  $value["CTE_Level"];
    //         }
    //     }
    //     $level = $max_level;

    //     do {
    //         foreach ($arr as $value) {
    //             $cte_level = $value['CTE_Level'];
    //             $parentCode = $value['ParentCode'];

    //             if (($cte_level == $level) && ($level != 0)) {
    //                 $key = array_search($parentCode, array_column($arr, 'JournalCode'));

    //                 if ($key >= 0) {
    //                     if (isset($arr[$key]['Sub'])) {
    //                         array_push($arr[$key]['Sub'], $value);
    //                     } else {
    //                         $arr[$key]['Sub'] = [$value];
    //                     }
    //                 }
    //             }
    //         }

    //         $level -= 1;
    //     } while ($level > 0);

    //     $result = [];
    //     foreach ($arr as $value) {
    //         $cte_level = $value['CTE_Level'];
    //         if ($cte_level == 0) {
    //             array_push($result, $value);
    //         }
    //     }

    //     unset($arr);
    //     return $result;
    // }

    public function getNew($isCategory=false)
    {
        $u_model = new Utils_Model;
        $result = $u_model->getNewRecord($this->table, $this->schema);
        $result[$this->primaryKey] = '(Auto)';
        $result['JournalType'] = $isCategory ? 'CATEGORY' : 'JOURNAL';
        return $result;
    }

    /**
     * คอลัมน์ที่เพิ่มทีหลัง (สำหรับ API share) ซึ่งยังไม่มี ColumnLabelTh ใน VW_SYS_TableColumn
     * getSetArrayForSave() จึงกรองทิ้งเงียบ ๆ ทำให้บันทึกไม่ได้ — ใส่กลับเข้าไปเองที่นี่
     */
    private function addUnlabeledColumns(array $filtered, array $raw): array
    {
        if (array_key_exists('ApiStatus', $raw)) {
            $status = strtoupper(trim((string) $raw['ApiStatus']));
            if (in_array($status, ['ON', 'OFF'], true)) {
                $filtered['ApiStatus'] = $status;
            }
        }

        if (array_key_exists('JournalAuthor', $raw)) {
            $authors = $raw['JournalAuthor'];
            if (is_array($authors)) {
                $authors = implode(',', $authors);
            }
            $authors = trim((string) $authors);
            $filtered['JournalAuthor'] = ($authors === '' || strtolower($authors) === 'null') ? null : $authors;
        }

        return $filtered;
    }

    public function getInsert($data)
    {
        $u_model = new Utils_Model();
        if ($data[$this->primaryKey] == '(Auto)')
        {
          $data[$this->primaryKey] = $u_model->getGenCode($this->table);
        }
        $raw  = $data;
        $data = $u_model->getSetArrayForSave($data,$this->table,$this->primaryKey);
        $data = $this->addUnlabeledColumns($data, $raw);
        $builder = $this->db->table($this->table);
        return $builder->insert($data);
    }

    /*
    public function getUpdate($key, $data)
    {
        $u_model = new Utils_Model();
        $data = $u_model->getSetArrayForSave($data,$this->table,$this->primaryKey);        
        $builder = $this->db->table($this->table);
        return $builder->update($data, [$this->primaryKey => $key]);
    }
    */

    public function getUpdate($key, $data)
    {
        $u_model = new Utils_Model();
        // กรองข้อมูลผ่าน Utils (ซึ่งตอนนี้เรารู้แล้วว่ามันอาจจะยอมให้ UserCode ผ่านมาได้)
        $filteredData = $u_model->getSetArrayForSave($data, $this->table, $this->primaryKey);      
        
        if (!empty($filteredData)) {
            $data = $this->addUnlabeledColumns($filteredData, $data);
        }

        // ตรวจสอบขั้นสุดท้ายก่อนส่งไป SQL Server
        // หาก Error ยังแจ้งชื่อ Column ไหนอีก ให้มาเช็คที่นี่หรือใน Controller ครับ
        unset($data['UserCode']); 

        $builder = $this->db->table($this->table);
        return $builder->update($data, [$this->primaryKey => $key]);
    }



    public function getDelete($key)
    {
        $builder = $this->db->table($this->table);
        return $builder->delete([$this->primaryKey => $key]);
    }

    public function getName($key, $colname)
    {
        $builder = $this->db->table($this->table);
        $data = $builder->select($colname)
                        ->where($this->primaryKey, $key)
                        ->get()
                        ->getRowArray();
        
        if ($data && isset($data[$colname])) {
            return $data[$colname];
        }
        return null;
    }
}
