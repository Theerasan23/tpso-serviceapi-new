<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Utils_Model;
use App\Models\MT_Person_Model;

class MT_Department_Model extends Model
{

  protected $DBGroup = 'default';
  protected $schema = 'dbo';
  protected $table = 'MT_Department';
  protected $primaryKey = 'DepartmentCode';
  protected $returnType = 'array';
  protected $useSoftDeletes = false;
  protected $useTimestamps = true;

  public function getList()
  {
    $tbl = "VW_MT_Department";
    $colOrder = "CTE_Order";
    $builder = $this->db->table($tbl);
    $builder->orderBy($colOrder);
    $query = $builder->get();
    // echo $tbl;
    return $query->getResultArray();
  }

  public function getFront()
  {
    $ps_model = new MT_Person_Model();

    $tbl = "VW_MT_Department";
    $colOrder = "CTE_Order";
    $builder = $this->db->table($tbl);
    $builder->orderBy($colOrder);
    $query = $builder->get();
    $out = $query->getResultArray();
    $result = [];
    foreach ($out AS $value)
    {
      $ps = $ps_model->getListDepartment($value['DepartmentCode']);
      if ($ps) {
        $value['Person'] = $ps;
      }
      array_push($result,$value);
    }
    return $this->createCteArray($result);
    // return $query->getResultArray();
  }

  private function createCteArray($arr)
  {
      $max_level = 0;
      foreach ($arr as $value) {
          if ($value["CTE_Level"] > $max_level) {
              $max_level =  $value["CTE_Level"];
          }
      }
      $level = $max_level;

      do {
          foreach ($arr as $value) {
              $cte_level = $value['CTE_Level'];
              $parentCode = $value['ParentCode'];

              if (($cte_level == $level) && ($level != 0)) {
                  $key = array_search($parentCode, array_column($arr, 'DepartmentCode'));

                  if ($key >= 0) {
                      if (isset($arr[$key]['Sub'])) {
                          array_push($arr[$key]['Sub'], $value);
                      } else {
                          $arr[$key]['Sub'] = [$value];
                      }
                  }
              }
          }

          $level -= 1;
      } while ($level > 0);

      $result = [];
      foreach ($arr as $value) {
          $cte_level = $value['CTE_Level'];
          if ($cte_level == 0) {
              array_push($result, $value);
          }
      }

      unset($arr);
      return $result;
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
    // $result['DocumentType'] = 'DOCUMENT';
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
    return $builder->insert($data);
  }

  public function getUpdate($key, $data)
  {
    $u_model = new Utils_Model();
    $builder = $this->db->table($this->table);
    $data = $u_model->getSetArrayForSave($data,$this->table,$this->primaryKey);
    return $builder->update($data, [$this->primaryKey => $key]);
  }

  public function getDelete($key)
  {
    $builder = $this->db->table($this->table);
    return $builder->delete([$this->primaryKey => $key]);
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
