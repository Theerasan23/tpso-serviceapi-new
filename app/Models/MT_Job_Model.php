<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Utils_Model;

class MT_Job_Model extends Model
{
    protected $DBGroup = 'default';
    protected $schema = 'dbo';
    protected $table = 'MT_Job';
    protected $primaryKey = 'JobCode';
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $useTimestamps = true;

    public function getList()
    {
        // $tbl = 'VW_MT_Job';
        // $order = 'CTE_Order';
        $builder = $this->db->table($this->table);
        $builder->orderBy($this->primaryKey);
        $query = $builder->get();
        return $query->getResultArray();
    }

    public function getNew($isCategory=false)
    {
        $u_model = new Utils_Model;
        $result = $u_model->getNewRecord($this->table, $this->schema);
        $result[$this->primaryKey] = '(Auto)';
        $result['JobType'] = $isCategory ? 'CATEGORY' : 'JOB';
        $result['IsActive'] = 1;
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
        $out = $query->getRowArray();
        $out['ParentName'] = null;
        $out['ParentNameEn'] = null;
        if ($out)
        {
            $sql = "SELECT TOP 1 JobName,JobNameEn FROM dbo.MT_Job WHERE JobCode=:p1:";
            $qry = $this->db->query($sql,['p1' => $out['ParentCode']]);
            $ds = $qry->getRowArray();
            if ($ds)
            {
                $out['ParentName'] = $ds['JobName'];
                $out['ParentNameEn'] = $ds['JobNameEn'];
            }
        }
        return $out;
    }

    public function getFront($key=null)
    {
        $tbl = 'VW_MT_JobFront';
        // $order = 'CTE_Order';
        $builder = $this->db->table($tbl);
        if (! is_null($key)){
            $builder->where($this->primaryKey,$key);
        }
        $builder->orderBy($this->primaryKey);
        $query = $builder->get();
        return $query->getResultArray();        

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
