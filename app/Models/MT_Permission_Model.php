<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Utils_Model;

class MT_Permission_Model extends Model
{
    protected $DBGroup = 'default';
    protected $schema = 'dbo';
    protected $table = 'MT_Permission';
    protected $primaryKey = 'LineOid';
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $useTimestamps = true;

    public function getList()
    {

      // $col = [
      //   'LineOid',          
      //   'RoleCode',     
      //   'MenuCode',
      //   'PermisView',
      //   'PermisCreate',
      //   'PermisEdit',
      //   'PermisDelete',
      //   'PermisPublish'
      // ];
      // $col = implode(',', $col);
      $tbl = 'VW_MT_Permission';
      $builder = $this->db->table($tbl);
      // $builder->select($col);
      $builder->orderBy('RoleCode');
      $builder->orderBy('MenuCode');
      $query = $builder->get();
      return $query->getResultArray();
    }    

    public function getView($key)
    {
      $sql = "SELECT * FROM dbo.VW_MT_Permission WHERE RoleCode=:p1: ORDER BY MenuCode;";
      $query = $this->db->query($sql,['p1'=>$key]);
      return $query->getResultArray();      
    }

    public function getSaveBatch($key,$arrData){
      $u_model = new Utils_Model();
      $sql = "UPDATE dbo.MT_Permission SET PermisView = 0,PermisCreate = 0,PermisEdit = 0,PermisDelete = 0,PermisPublish = 0"
        . " WHERE RoleCode = :p1:";
        $query = $this->db->query($sql,['p1'=>$key]);


      foreach($arrData AS $value){
        $value = $u_model->getSetArrayForSave($value,$this->table,$this->primaryKey);

        $value['RoleCode'] = $key;
        // print_r($value);
        $builder = $this->db->table($this->table);
        $save_result = $builder->update($value, [$this->primaryKey => $value['LineOid']]);
      }
    }

    public function getCheckUserPermission($userCode){
      $sql = "SELECT UserCode,MenuCode,MenuNameTh,PermisView,PermisCreate,PermisEdit,PermisDelete,PermisPublish 
        FROM dbo.VW_MT_UserPermission WHERE IsActive=1 AND UserCode=:p1: ORDER BY UserCode,MenuCode;";
      $query = $this->db->query($sql,['p1'=>$userCode]);
      return $query->getResultArray();
    }

    public function getCheckLogID($id)
    {
      $sql = "SELECT TOP 1 LogID,UserCode FROM dbo.LOG_User
        WHERE (IsCurrent=1)
        AND (DATEDIFF(minute, LogTime, getdate()) <= 1440)
        AND (LogID = :p1:)";
      $qry = $this->db->query($sql,['p1'=>$id]);
      $out = $qry->getRowArray();
      return $out;
    }

    // public function getNew()
    // {
    //   $u_model = new Utils_Model;
    //   $result = $u_model->getNewRecord($this->table, $this->schema);
    //   $result[$this->primaryKey] = '(Auto)';
    //   return $result;
    // }
  
    // public function getInsert($data)
    // {
    //   $u_model = new Utils_Model();
    //   if ($data[$this->primaryKey] == '(Auto)')
    //   {
    //     $data[$this->primaryKey] = $u_model->getGenCode($this->table);
    //   }
    //   $data = $u_model->getSetArrayForSave($data,$this->table,$this->primaryKey);              
    //   $builder = $this->db->table($this->table);
    //   return $builder->insert($data);
    // }
  
    // public function getUpdate($key, $data)
    // {
    //   $u_model = new Utils_Model();
    //   $data = $u_model->getSetArrayForSave($data,$this->table,$this->primaryKey);      
    //   $builder = $this->db->table($this->table);
    //   return $builder->update($data, [$this->primaryKey => $key]);
    // }
  
    // public function getDelete($key)
    // {
    //   $builder = $this->db->table($this->table);
    //   return $builder->delete([$this->primaryKey => $key]);
    // }    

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