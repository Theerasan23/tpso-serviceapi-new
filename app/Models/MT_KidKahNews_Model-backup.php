<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Utils_Model;

class MT_KidKahNews_Model extends Model
{

  protected $DBGroup = 'default';
  protected $schema = 'dbo';
  protected $table = 'VW_MT_NewsKidKah';
  // protected $primaryKey = 'NewsCode';
  protected $returnType = 'array';
  protected $useSoftDeletes = false;
  protected $useTimestamps = true;



  public function getList($date1=null,$date2=null)
  {
    $result = [];
    if (is_null($date1)){
      $date1 = '1901-01-01';  //date('Y-m-d'); //
    }

    if (is_null($date2)){
      $date2 = '2999-12-31';  //date('Y-m-d'); //;
    }

    if ($date1 > $date2){
      return $result;
    }

    // echo $date1;
    
    $sql = "SELECT NewsCode,publish_from,publish_to,news_title_th,news_detail_th,kk_cover,kk_owner,new_date FROM " . $this->schema . "." . $this->table 
      . " WHERE publish_from BETWEEN :p1: AND :p2: ORDER BY NewsCode;";
      
    // echo $sql;      
    $query = $this->db->query($sql, ['p1' => $date1,'p2' => $date2]);
    // $builder = $this->db->table($this->table);
    // $builder->orderBy($this->primaryKey);
    // $query = $builder->get();
    $result = $query->getResultArray();
    return $result;
  }

//   public function getView($key)
//   {
//     $builder = $this->db->table($this->table);
//     $builder->limit(1);
//     $query = $builder->getWhere([$this->primaryKey => $key]);   
//     return $query->getRowArray();    
//   }

//   public function getNew()
//   {
//     $u_model = new Utils_Model;
//     $result = $u_model->getNewRecord($this->table, $this->schema);
//     return $result;
//   }

//   public function getInsert($data)
//   {
//     $builder = $this->db->table($this->table);
//     return $builder->insert($data);
//   }

//   public function getUpdate($key, $data)
//   {
//     $builder = $this->db->table($this->table);
//     return $builder->update($data, [$this->primaryKey => $key]);
//   }

//   public function getDelete($key)
//   {
//     $builder = $this->db->table($this->table);
//     return $builder->delete([$this->primaryKey => $key]);
//   }
// 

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