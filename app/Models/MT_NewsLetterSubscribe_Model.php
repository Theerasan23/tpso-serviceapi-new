<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Utils_Model;

class MT_NewsLetterSubscribe_Model extends Model
{
  protected $DBGroup = 'default';
  protected $schema = 'dbo';
  protected $table = 'MT_NewsCategorySubscribe';
  protected $primaryKey = 'LineOid';
  protected $returnType = 'array';
  protected $useSoftDeletes = false;
  protected $useTimestamps = true;

  public function getList($code = null)
  {
    $col = [
      'LineOid',
      'NewsCategoryCode',
      'GuestEmail',
    ];
    $col = implode(',', $col);

    $builder = $this->db->table($this->table);
    $builder->select($col);
    $builder->orderBy($this->primaryKey);
    if($code != null){
      $query = $builder->getWhere([$this->primaryKey => $code]);
    }else{
      $query = $builder->get();
    }
    return $query->getResultArray();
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
    $data = $u_model->getSetArrayForSave($data, $this->table, $this->primaryKey);
    $builder = $this->db->table($this->table);
    return $builder->insert($data);
  }

  public function getUpdate($key, $data)
  {
    $u_model = new Utils_Model();
    $data = $u_model->getSetArrayForSave($data, $this->table, $this->primaryKey);
    $builder = $this->db->table($this->table);
    return $builder->update($data, [$this->primaryKey => $key]);
  }

  public function getDelete($key)
  {
    $builder = $this->db->table($this->table);
    return $builder->delete([$this->primaryKey => $key]);
  }

  public function getDeleteFromNewsLetter($NewsLetterCode)
  {
    $builder = $this->db->table($this->table);
    return $builder->delete(['NewsLetterCode' => $NewsLetterCode]);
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
