<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Utils_Model;

class MT_Role_Model extends Model
{
    protected $DBGroup = 'default';
    protected $schema = 'dbo';
    protected $table = 'MT_Role';
    protected $primaryKey = 'RoleCode';
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $useTimestamps = true;

    public function getList()
    {
      // $col = "Oid,RoleCode,RoleName";
      // $col = [
      //   'Oid',          
      //   'RoleCode',     
      //   'RoleName'
      // ];
      // $col = implode(',', $col);
      
      $builder = $this->db->table($this->table);
      // $builder->select($col);
      $builder->orderBy($this->primaryKey);
      $query = $builder->get();
      return $query->getResultArray();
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
      if ($data[$this->primaryKey] == '(Auto)')
      {
        $data[$this->primaryKey] = $u_model->getGenCode($this->table);
      }  
      $data = $u_model->getSetArrayForSave($data,$this->table,$this->primaryKey);      
      $builder = $this->db->table($this->table);
      $result = $builder->insert($data);
      if ($result){
        $sql = "EXEC dbo.SP_AddPermission :p1:;";
        $this->db->query($sql,['p1'=>$data['RoleCode']]);
      }
      return $result;
    }
  
    public function getUpdate($key, $data)
    {
      $u_model = new Utils_Model();
      $data = $u_model->getSetArrayForSave($data,$this->table,$this->primaryKey);      
      $builder = $this->db->table($this->table);
      $result = $builder->update($data, [$this->primaryKey => $key]);
      if ($result){
        $sql = "EXEC dbo.SP_AddPermission :p1:;";
        $this->db->query($sql,['p1'=>$key]);
      }
      return $result;
    }
  
    public function getDelete($key)
    {
      $builder = $this->db->table($this->table);
      $result = $builder->delete([$this->primaryKey => $key]);
      if ($result){
        $sql = "DELETE FROM dbo.MT_Permission WHERE RoleCode=:p1:;";
        $this->db->query($sql,['p1'=>$key]);

        $sql = "UPDATE dbo.MT_User SET RoleCode = NULL WHERE RoleCode = :p1:";
        $this->db->query($sql,['p1'=>$key]);
      }      
      return $result;
    }
    
    public function getView($key)
    {
        $builder = $this->db->table($this->table);
        $query = $builder->getWhere([$this->primaryKey => $key]);
        $data = $query->getRowArray();

        $usrLine = $this->getUser($key);
        if ($usrLine){
          $data['user'] = $usrLine;
        }
        $permisLine = $this->getPermission($key);
        if ($permisLine){
          $data['permission'] = $permisLine;
        }        
        return $data;
    }    


    private function getUser($key)
    {
      $sql = "SELECT UserCode,UserName FROM dbo.MT_User WHERE RoleCode=:p1: ORDER BY UserCode;";
      $query = $this->db->query($sql,['p1'=>$key]);
      return $query->getResultArray();
    }

    private function getPermission($key)
    {
      $sql = "SELECT * FROM dbo.VW_MT_Permission WHERE RoleCode=:p1: ORDER BY MenuCode;";
      $query = $this->db->query($sql,['p1'=>$key]);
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