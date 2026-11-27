<?php

namespace App\Models;

use CodeIgniter\Model;

class MT_MenuFront_Model extends Model
{

  protected $DBGroup = 'default';
  protected $schema = 'dbo';
  protected $table = 'VW_MT_MenuFront';
  protected $primaryKey = 'MenuCode';
  protected $returnType = 'array';
  protected $useSoftDeletes = false;
  protected $useTimestamps = true;

  public function getList()
  {
    $col =[
      'Oid',
      'MenuCode',
      'MenuNameTh',
      'MenuNameEn',
      'MenuLink',
      'ParentCode',
      'IsSysMenu',
      'CTE_Level',
      'CTE_Order',
      'CTE_Seq'
    ];
    $col = implode(',', $col);
    $builder = $this->db->table($this->table);
    $builder->select($col);
    $builder->orderBy("CTE_Seq");
    $builder->orderBy("CTE_Order");
    $query = $builder->get();
    return $this->createCteArray($query->getResultArray());    
  }

  private function createCteArray($arr)
  {
    $max_level = 0;
    foreach ($arr as $value){
      if ($value["CTE_Level"] > $max_level){
        $max_level =  $value["CTE_Level"];
      }
    }
    $level = $max_level;

    do {
      foreach($arr as $value) {
        $cte_level = $value['CTE_Level'];
        $parentCode = $value['ParentCode'];

        if (($cte_level == $level) && ($level != 0)) {
          $key = array_search($parentCode, array_column($arr, 'MenuCode'));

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
    foreach($arr as $value){
      $cte_level = $value['CTE_Level'];
      if ($cte_level==0){
        array_push($result,$value);
      }
    }

    unset($arr);
    return $result;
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