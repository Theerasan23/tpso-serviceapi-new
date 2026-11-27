<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Utils_Model;

class MT_Infographic_Model extends Model
{
    protected $DBGroup = 'default';
    protected $schema = 'dbo';
    protected $table = 'MT_Infographic';
    protected $primaryKey = 'InfographicCode';
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $useTimestamps = true;

    public function getList()
    {
        $tbl = 'VW_MT_Infographic';
        $order = 'CTE_Order';
        $builder = $this->db->table($tbl);
        $builder->orderBy($order);
        $query = $builder->get();
        return $query->getResultArray();
    }

    public function getFront($key = null)
    {
        $tbl = 'VW_MT_InfographicFront';
        $builder = $this->db->table($tbl);
        if (!is_null($key)) {
            $builder->where([$this->primaryKey => $key]);
        }
        $builder->orderBy('PublishStartTime');
        $query = $builder->get();
        // return $this->createCteArray($query->getResultArray());
        return $query->getResultArray();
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

        do {
            foreach ($arr as $value) {
                $cte_level = $value['CTE_Level'];
                $parentCode = $value['ParentCode'];

                if (($cte_level == $level) && ($level != 0)) {
                    $key = array_search($parentCode, array_column($arr, 'InfographicCode'));

                    if ($key >= 0) {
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


    public function getNew($isCategory=false)
    {
        $u_model = new Utils_Model;
        $result = $u_model->getNewRecord($this->table, $this->schema);
        $result[$this->primaryKey] = '(Auto)';
        $result['InfographicType'] = $isCategory ? 'CATEGORY' : 'INFOGRAPHIC';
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
        $data = $query->getRowArray();
        if ($data) {
            $data['ParentName'] = null;
            $data['ParentNameEn'] = null;
            $sql = "SELECT TOP 1 InfographicName,InfographicNameEn FROM dbo.MT_Infographic WHERE InfographicCode = :p1:";
            $qry = $this->db->query($sql,['p1' => $data['ParentCode']]);
            $m = $qry->getRowArray();
            if ($m) {
                $data['ParentName'] = $m['InfographicName'];
                $data['ParentNameEn'] = $m['InfographicNameEn'];
            }
        }
        return $data;
    }


    public function getFrontCategory()
    {
        $tbl = "VW_MT_InfographicCategoryFront";
        $builder = $this->db->table($tbl);
        $builder->orderBy("InfographicName");
        $query = $builder->get();
        return $query->getResultArray();        
    }

    public function getFront2($Category = null)
    {
        $tbl = 'VW_MT_InfographicFront';
        $builder = $this->db->table($tbl);
        if (!is_null($Category)) {
            $builder->like('CTE_Order', $Category, 'after');
            // $builder->where([$this->primaryKey => $key]);
        }
        $builder->orderBy('PublishStartTime');
        $query = $builder->get();
        return $this->createCteArray($query->getResultArray());
        // return $query->getResultArray();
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
