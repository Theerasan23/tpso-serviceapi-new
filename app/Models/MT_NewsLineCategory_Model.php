<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Utils_Model;

class MT_NewsLineCategory_Model extends Model
{

  protected $DBGroup = 'default';
  protected $schema = 'dbo';
  protected $table = 'MT_NewsLineCategory';
  protected $primaryKey = 'LineOid';
  protected $headKey = 'HeadCode';
  protected $SeqKey = 'NewsCategoryCode';
  protected $returnType = 'array';
  protected $useSoftDeletes = false;
  protected $useTimestamps = true;

  public function getList($key=null,$is_check=true)
  {
    // $col = "LineOid,
    // HeadCode,
    // CategoryType,
    // CategoryTypeName,
    // CategoryTypeOrder,
    // IsCheck,
    // NewsCategoryCode,
    // NewsCategoryName,
    // CTE_Order";
    $col="IsCheck,NewsCategoryName";
    $tbl = 'VW_MT_NewsLineCategory';
    $builder = $this->db->table($tbl);
    $builder->select($col);
    $builder->orderBy($this->headKey);
    $builder->orderBy($this->SeqKey);
    if (!is_null($key)){
      $builder->where($this->headKey,$key);
    }  
    if ($is_check)
    {
      $builder->where('IsCheck',$is_check);
    }
    $query = $builder->get();
    return $query->getResultArray();
  }

  public function getListNew()
  {
    $sql = "SELECT NEWID() AS LineOid,"
      . "GETDATE() AS CreateTime,"
      . "NULL AS CreateUserCode,"
      . "GETDATE() AS EditTime,"
      . "NULL AS EditUserCode,"
      . "0 EditSeq,"
      . "NULL AS HeadCode,"
      . "a.CategoryType,"
      . "a.CategoryTypeName,"
      . "a.CategoryTypeOrder,"
      . "0 AS IsCheck,"
      . "a.NewsCategoryCode,"
      . "a.NewsCategoryName,"
      . "a.CTE_Order "
      . "FROM dbo.VW_MT_NewsCategory a "
      . "WHERE (a.IsActive=1) "
      // . "AND (GETDATE() BETWEEN a.PublishStartTime AND a.PublishEndTime) "
      . "AND (a.PublishStatus = 'PUBLISH') "
      . "ORDER BY a.CategoryTypeOrder,a.CTE_Order ";    
    // echo $sql;
    $query = $this->db->query($sql);
    return $query->getResultArray();      
  }
  
  public function getListValue($headCode,$categoryType='%',$check='%')
  {
    $sql = "SELECT * FROM dbo.VW_MT_NewsLineCategory WHERE HeadCode = :p1: AND CategoryType LIKE :p2: AND isCheck LIKE :p3: ORDER BY HeadCode,CategoryTypeOrder,CTE_Order";
    $query = $this->db->query($sql,['p1'=>$headCode,'p2'=>$categoryType,'p3'=>$check]);
    return $query->getResultArray();
  }

  public function getListValue2($headCode,$categoryType='%',$check='%')
  {
    $sql = "SELECT * FROM dbo.VW_MT_NewsLineCategory 
      WHERE HeadCode = :p1: 
      AND CategoryType LIKE :p2: 
      AND isCheck LIKE :p3: 
      AND CategoryType <> 'NC08'
      ORDER BY HeadCode,CategoryTypeOrder,CTE_Order";
    $query = $this->db->query($sql,['p1'=>$headCode,'p2'=>$categoryType,'p3'=>$check]);
    return $query->getResultArray();
  } 

  public function getView($key)
  {
    $builder = $this->db->table($this->table);
    $builder->limit(1);
    $query = $builder->getWhere([$this->primaryKey => $key]);   
    return $query->getRowArray();    
}

  public function getNew()
  {
    $u_model = new Utils_Model;
    $result = $u_model->getNewRecord($this->table, $this->schema);
    return $result;
  }

  public function getInsert($data)
  {
    $u_model = new Utils_Model();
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

  public function getSaveBatch($headCode,$arr_data)
  {
    $sql = "DELETE FROM MT_NewsLineCategory WHERE HeadCode = :p1:";
    $this->db->query($sql, ['p1' => $headCode]);
    foreach($arr_data AS $value)
    {
      $this->getInsert($value);
    }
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