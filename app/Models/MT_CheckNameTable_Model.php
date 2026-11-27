<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Utils_Model;

class MT_CheckNameTable_Model extends Model
{
  protected $DBGroup = 'default';
  protected $schema = 'dbo';
  protected $returnType = 'array';
  protected $primaryKey = 'Oid';
  protected $useSoftDeletes = false;
  protected $useTimestamps = true;

  public function getNameModel($value)
  {
    $Oid = $value["oid"];
    $TableName = $value["tablename"];
    $builder = $this->db->table($TableName);

    if ($TableName == "MT_Activity") {

    } else if ($TableName == "MT_ActivityCategory") {

    } else if ($TableName == "MT_ActivityImage") {

    }

    return "success";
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
