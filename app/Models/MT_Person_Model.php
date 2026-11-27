<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Utils_Model;

class MT_Person_Model extends Model
{
    protected $DBGroup = 'default';
    protected $schema = 'dbo';
    protected $table = 'MT_Person';
    protected $primaryKey = 'PersonCode';
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $useTimestamps = true;

    public function getList()
    {
        $tbl = "VW_MT_Person";
        $builder = $this->db->table($tbl);
        $builder->orderBy('PersonRowSeq');
        $builder->orderBy('PersonSeq');
        $builder->orderBy('IsManage', 'DESC');
        $builder->orderBy('PersonName');
        $builder->orderBy($this->primaryKey);
        $query = $builder->get();
        return $query->getResultArray();
    }

    public function getListDepartment($DepartmentCode)
    {
        $tbl = "VW_MT_PersonFront";
        $col = "Oid,PersonCode,PersonName,PersonNameEn,PName,FName,SName,Phone,Email,ImgFile,PositionName,PersonSeq,PersonRowSeq,IsManage";
        $builder = $this->db->table($tbl);
        $builder->select($col);
        $builder->where('DepartmentCode',$DepartmentCode);
        $builder->orderBy('PersonRowSeq');
        $builder->orderBy('PersonSeq');
        $builder->orderBy('IsManage', 'DESC');
        $builder->orderBy('PersonName');
        $builder->orderBy($this->primaryKey);
        $query = $builder->get();
        return $query->getResultArray();
    }    

    public function getNew($isManage=null)
    {
        if (is_null($isManage)){
            $isManage = 0;
        }
        else {
            $isManage = 1;
        }
        $u_model = new Utils_Model;
        $result = $u_model->getNewRecord($this->table, $this->schema);

        $result[$this->primaryKey] = '(Auto)';
        $result['IsManage'] = $isManage;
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
