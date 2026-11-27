<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Utils_Model;

class SYS_IPAddress_Model extends Model
{
    protected $DBGroup = 'default';
    protected $schema = 'dbo';
    protected $table = 'SYS_IPAddress';
    protected $primaryKey = 'Oid';
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $useTimestamps = true;

    public function getList()
    {
        $sql = "SELECT TOP 1000 oid,createtime,ip,city,region,country FROM dbo.SYS_IPAddress ORDER BY createtime DESC";
        // $sql = "SELECT dbo.FN_NewsPageLimit() AS f_value;";
        $qry = $this->db->query($sql);
        $data = $qry->getResultArray();
        return $data;
    }

    public function getInsert($data)
    {
        $u_model = new Utils_Model();
        $data = $u_model->getSetArrayForSave($data,$this->table);        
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
}
