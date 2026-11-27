<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Utils_Model;

class MT_Page_Model extends Model
{
    protected $DBGroup = 'default';
    protected $schema = 'dbo';
    protected $table = 'MT_Page';
    protected $primaryKey = 'PageCode';
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $useTimestamps = true;

    public function getList()
    {
        $builder = $this->db->table($this->table);
        $builder->orderBy($this->primaryKey);
        $query = $builder->get();
        return $query->getResultArray();
    }

    public function getFront($slug = null)
    {
        // $tbl = 'VW_MT_PageFront';
        // $builder = $this->db->table($tbl);
        // if (!is_null($slug)) {
        //   $builder->where(['PageSlug' => $slug]);
        // }      
        // $builder->orderBy('PageSlug');
        // $query = $builder->get();
        $sql = "SELECT * FROM dbo.FT_MTPageFront(:p1:) ORDER BY CTE_Order;";
        $query = $this->db->query($sql, ['p1' => $slug]);
        return $this->createCteArray($query->getResultArray());
    }

    private function createCteArray($arr)
    {
        $max_level = 0;
        foreach ($arr as $value) {
            if ($value["CTE_Level"] > $max_level) {
                $max_level =  $value["CTE_Level"];
            }
        }
        $level = $max_level;
        // echo $max_level;

        do {
            foreach ($arr as $value) {
                $cte_level = $value['CTE_Level'];
                $parentCode = $value['ParentCode'];
                // echo $parentCode;

                if (($cte_level == $level) && ($level != 0)) {
                    $key = array_search($parentCode, array_column($arr, 'PageCode'));
                    // echo $key;
                    if ($key >= 0) {
                        unset($value['PageDetail']);
                        unset($value['ParentCode']);
                        unset($value['CTE_Level']);
                        unset($value['CTE_Order']);
                        unset($value['AttachFile']);

                        if (isset($arr[$key]['Sub'])) {
                            array_push($arr[$key]['Sub'], $value);
                        } else {
                            $arr[$key]['Sub'] = [$value];
                        }
                    }
                }
            }

            $level -= 1;
        } while ($level > 0);

        $result = [];
        foreach ($arr as $value) {
            $cte_level = $value['CTE_Level'];
            if ($cte_level == 0) {
                array_push($result, $value);
            }
        }

        unset($arr);
        return $result;
    }

    public function getNew()
    {
        $u_model = new Utils_Model;
        $result = $u_model->getNewRecord($this->table, $this->schema);
        $result[$this->primaryKey] = '(Auto)';
        return $result;
    }

    public function getInsert($data)
    {
        $u_model = new Utils_Model();
        if ($data[$this->primaryKey] == '(Auto)') {
            $data[$this->primaryKey] = $u_model->getGenCode($this->table);
        }
        $data = $u_model->getSetArrayForSave($data,$this->table,$this->primaryKey);        
        $builder = $this->db->table($this->table);
        return $builder->insert($data);
    }

    public function getUpdate($key, $data)
    {
        $u_model = new Utils_Model();
        $data = $u_model->getSetArrayForSave($data,$this->table,$this->primaryKey);        
        $builder = $this->db->table($this->table);
        return $builder->update($data, [$this->primaryKey => $key]);
    }

    public function getDelete($key)
    {
        $builder = $this->db->table($this->table);
        return $builder->delete([$this->primaryKey => $key]);
    }

    public function getView($key)
    {
        $builder = $this->db->table($this->table);
        $query = $builder->getWhere([$this->primaryKey => $key]);
        return $query->getRowArray();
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
