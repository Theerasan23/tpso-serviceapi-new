<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Utils_Model;

class TXN_News_Model extends Model
{
  protected $DBGroup = 'default';
  protected $schema = 'dbo';
  protected $table = 'TXN_News';
  protected $primaryKey = 'TxnOid';
  protected $returnType = 'array';
  protected $useSoftDeletes = false;
  protected $useTimestamps = true;

  public function getList($NewsCode)
  {
    $builder = $this->db->table($this->table);
    $builder->where(['NewsCode' => $NewsCode]);
    $builder->orderBy('NewsCode');
    $builder->orderBy('NewsTxnType');
    $builder->orderBy('CreateTime');
    $builder->orderBy('EditTime');
    $query = $builder->get();
    return $query->getResultArray();
  }

  public function getNew($NewsCode = null, $isComments = true)
  {
    $u_model = new Utils_Model;
    $result = $u_model->getNewRecord($this->table, $this->schema);
    $result['NewsCode'] = $NewsCode;
    $result['NewsTxnType'] = ($isComments == true) ? 'COMMENT' : 'SCORE';
    if ($isComments) {
      unset($result['NewsScore']);
    } else {
      unset($result['Comments']);
    }
    $result['NewsScore'] = 0;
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

}
