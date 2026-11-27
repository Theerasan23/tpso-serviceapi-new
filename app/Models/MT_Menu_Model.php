<?php

namespace App\Models;

use CodeIgniter\Model;

class MT_Menu_Model extends Model
{

  protected $DBGroup = 'default';
  protected $schema = 'dbo';
  protected $table = 'MT_Menu';
  protected $primaryKey = 'MenuCode';
  protected $returnType = 'array';
  protected $useSoftDeletes = false;
  protected $useTimestamps = true;

  public function getList()
  {
    $builder = $this->db->table($this->table);
    $builder->orderBy($this->primaryKey);
    $query = $builder->get();
    return $query->getResultArray();
  }

  public function getView($key)
  {
      $builder = $this->db->table($this->table);
      $query = $builder->getWhere([$this->primaryKey => $key]);
      return $query->getRowArray();
  }

  public function getNew()
  {
      $u_model = new Utils_Model;
      $result = $u_model->getNewRecord($this->table, $this->schema);
      $result[$this->primaryKey] = '(Auto)';
      $result['IsActive'] = 0;
      $result['ShowView'] = 0;
      $result['ShowCreate'] = 0;
      $result['ShowEdit'] = 0;
      $result['ShowDelete'] = 0;
      $result['ShowPublish'] = 0;
      $result['IsSysMenu'] = 1;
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
    $data = $u_model->getSetArrayForSave($data,$this->table,$this->primaryKey);    
    $builder = $this->db->table($this->table);
    return $builder->update($data, [$this->primaryKey => $key]);
  }

  public function getDelete($key)
  {
    $builder = $this->db->table($this->table);
    return $builder->delete([$this->primaryKey => $key]);
  }  


  // private function createCteArray($arr)
  // {
  //   $max_level = 0;
  //   foreach ($arr as $value){
  //     if ($value["CTE_Level"] > $max_level){
  //       $max_level =  $value["CTE_Level"];
  //     }
  //   }
  //   $level = $max_level;
  //   do {
  //     foreach($arr as $value) {
  //       $cte_level = $value['CTE_Level'];
  //       $parentCode = $value['ParentCode'];

  //       if (($cte_level == $level) && ($level != 0)) {
  //         $key = array_search($parentCode, array_column($arr, 'MenuCode'));
  //         if ($key) {
  //           if (isset($arr[$key]['Sub'])) {
  //             array_push($arr[$key]['Sub'], $value);
  //           } else {
  //             $arr[$key]['Sub'] = [$value];
  //           }
  //         }
  //       }        
  //     }

  //     $level -= 1;
  //   } while ($level > 0);

  //   $result = [];
  //   foreach($arr as $value){
  //     $cte_level = $value['CTE_Level'];
  //     if ($cte_level==0){
  //       array_push($result,$value);
  //     }
  //   }

  //   unset($arr);
  //   return $result;
  // }

  // public function getListFront()
  // {
  //   $tbl = "VW_MT_MenuFront";
  //   $col = "Oid,MenuCode,MenuNameTh,MenuNameEn,MenuLink,ParentCode,IsSysMenu,CTE_Level,CTE_Order";
  //   $builder = $this->db->table($tbl);
  //   $builder->select($col);
  //   $builder->orderBy("CTE_Order");
  //   $query = $builder->get();
  //   $result = $this->createCteArray($query->getResultArray());
  //   return $result;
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