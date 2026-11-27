<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Utils_Model;

class SYS_Config_Model extends Model
{
    protected $DBGroup = 'default';
    protected $schema = 'dbo';
    protected $table = 'SYS_Config';
    protected $primaryKey = 'ConfigCode';
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $useTimestamps = true;

    public function getList()
    {
        $tbl = "VW_SYS_Config";
        $builder = $this->db->table($tbl);
        $builder->orderBy($this->primaryKey);
        $query = $builder->get();
        return $query->getResultArray();
    }

    // public function getNew($isManage=null)
    // {
    //     if (is_null($isManage)){
    //         $isManage = 0;
    //     }
    //     else {
    //         $isManage = 1;
    //     }
    //     $u_model = new Utils_Model;
    //     $result = $u_model->getNewRecord($this->table, $this->schema);

    //     $result[$this->primaryKey] = '(Auto)';
    //     $result['IsManage'] = $isManage;
    //     return $result;
    // }

    // public function getInsert($data)
    // {
    //     $u_model = new Utils_Model();
    //     if ($data[$this->primaryKey] == '(Auto)') {
    //         $data[$this->primaryKey] = $u_model->getGenCode($this->table);
    //     }
    //     $data = $u_model->getSetArrayForSave($data,$this->table,$this->primaryKey);        
    //     $builder = $this->db->table($this->table);
    //     return $builder->insert($data);
    // }

    public function getUpdate($key, $data)
    {
        $u_model = new Utils_Model();
        $data = $u_model->getSetArrayForSave($data,$this->table,$this->primaryKey);        
        $builder = $this->db->table($this->table);
        return $builder->update($data, [$this->primaryKey => $key]);
    }

    // public function getDelete($key)
    // {
    //     $builder = $this->db->table($this->table);
    //     return $builder->delete([$this->primaryKey => $key]);
    // }

    public function getView($key)
    {
        $builder = $this->db->table($this->table);
        $builder->limit(1);
        $query = $builder->getWhere([$this->primaryKey => $key]);
        return $query->getRowArray();
    }
}
