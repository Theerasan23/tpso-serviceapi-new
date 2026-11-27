<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Utils_Model;

class MT_NewsLineTag_Model extends Model
{

  protected $DBGroup = 'default';
  protected $schema = 'dbo';
  protected $table = 'MT_NewsLineTag';
  protected $primaryKey = 'LineOid';
  protected $headKey = 'HeadCode';
  protected $SeqKey = 'NewsTagCode';
  protected $returnType = 'array';
  protected $useSoftDeletes = false;
  protected $useTimestamps = true;

  public function getList($key=null)
  {
    // $col = [];
    // $col = implode(',', $col);

    $builder = $this->db->table($this->table);
    // $builder->select($col);
    $builder->orderBy($this->headKey);
    $builder->orderBy($this->SeqKey);
    if (!is_null($key)){
      $builder->where($this->headKey,$key);
    }    
    $query = $builder->get();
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

  public function getSaveBatch($headCode,$tag)
  {
    $sql = "DELETE FROM dbo.MT_NewsLineTag WHERE HeadCode = :p1:";
    $this->db->query($sql, ['p1' => $headCode]);
    $tag = str_replace(" ","",$tag);
    $arr_data = explode("#", $tag);
    $seq = 1;
    foreach($arr_data AS $value)
    {
      if ($value !== '')
      {
        $data = ['HeadCode'=>$headCode,'NewsTagCode'=>$value,'Seq'=>$seq];
        $this->getInsert($data);
        $seq += 1;  
      }
    }

    $sql = "INSERT INTO dbo.MT_NewsTag(NewsTagCode) "
      . " SELECT NewsTagCode FROM dbo.MT_NewsLineTag WHERE HeadCode = :p1: "
      . " AND ISNULL(NewsTagCode,'') <> '' "
      . " AND NOT NewsTagCode IN (SELECT DISTINCT NewsTagCode FROM dbo.MT_NewsTag);";
    $this->db->query($sql, ['p1' => $headCode]);      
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