<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Utils_Model;

class MT_NewsCategory_Model extends Model
{

  protected $DBGroup = 'default';
  protected $schema = 'dbo';
  protected $table = 'MT_NewsCategory';
  protected $primaryKey = 'NewsCategoryCode';
  protected $returnType = 'array';
  protected $useSoftDeletes = false;
  protected $useTimestamps = true;

  public function getList()
  {
    $tbl = 'VW_MT_NewsCategory';
    $builder = $this->db->table($tbl);
    $builder->orderBy($this->primaryKey);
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
          $key = array_search($parentCode, array_column($arr, 'NewsCategoryCode'));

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

  public function getView($key)
  {
    $builder = $this->db->table($this->table);
    $builder->limit(1);
    $query = $builder->getWhere([$this->primaryKey => $key]);   
    $data = $query->getRowArray();    
    $line = $this->getViewSubScribe($key);
    if ($line){
      $data['SubScribe'] = $line;
    }
    return $data;
  }

  private function getViewSubScribe($key)
  {
    $builder = $this->db->table('MT_NewsCategorySubscribe');
    $builder->select('lineoid,createtime,GuestEmail,IsActive');
    $builder->orderBy('CreateTime','DESC');
    $query = $builder->getWhere([$this->primaryKey => $key]);  
    return $query->getResultArray();
  }

  public function getNew()
  {
    $u_model = new Utils_Model;
    $result = $u_model->getNewRecord($this->table, $this->schema);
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
    if (($data['CategoryType']=='')  || (is_null($data['CategoryType'])))
    {
      $data['CategoryType'] = 'CATEGORY';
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

  public function getInsertSubScribe($data)
  {
    $arr = $data['NewsCategoryCode'];
    $builder = $this->db->table("MT_NewsCategorySubscribe");
    $builder->delete(['GuestEmail' => $data['GuestEmail']]);
    $result = 0;

    foreach($arr AS $code)
    {
      $value = ['NewsCategoryCode'=>$code,'GuestEmail'=>$data['GuestEmail']];
      $save_result = $builder->insert($value);
      if ($save_result) {$result += 1;}
    }
    return $result;    
  }

  public function getGuestSubScribe($email)
  {
    $sql = "SELECT 0 AS is_check,
        a.NewsCategoryCode,
        a.NewsCategoryName,
        a.CategoryType,
        b.FGName AS CategoryTypeName
      FROM dbo.MT_NewsCategory a
      LEFT JOIN dbo.FG_NewsCategoryType b ON a.CategoryType=b.FGCode
      WHERE (a.PublishStatus='PUBLISH')
      AND (GETDATE() BETWEEN a.PublishStartTime and a.PublishEndTime)
      AND (a.IsActive=1)
      ORDER BY b.Seq,a.NewsCategoryCode";
    $qry = $this->db->query($sql);
    $result = $qry->getResultArray();
    // return $result;

    $builder = $this->db->table("MT_NewsCategorySubscribe");
    $builder->where(['GuestEmail' => $email]);
    $qry2 = $builder->get();
    $data = $qry2->getResultArray();

    if ($data)
    {
      foreach($data AS $value)
      {
        $code = $value['NewsCategoryCode'];
        $key = array_search($code, array_column($result,'NewsCategoryCode') );
        if ($key !== false)
        {
          $result[$key]['is_check'] = 1;
        }
      }
    }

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