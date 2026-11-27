<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Utils_Model;

class MT_Slide_Model extends Model
{
  protected $DBGroup = 'default';
  protected $schema = 'dbo';
  protected $table = 'MT_Slide';
  protected $primaryKey = 'SlideCode';
  protected $returnType = 'array';
  protected $useSoftDeletes = false;
  protected $useTimestamps = true;

  public function getList()
  {
    $col_array = [
      'Oid',
      'CreateTime',           // เวลาที่สร้าง      
      'CreateUserCode',      // ผู้สร้าง
      'EditTime',              // เวลาที่แก้ไข
      'EditUserCode',         // ผู้แก้ไข  
      'EditSeq',
      'SlideCode',
      'CaptionTh',
      'CaptionEn',
      'Duration',
      'ImgFile',
      'SlideLink',
      'Seq',
      'PublishStartTime',
      'PublishEndTime',
      'PublishUserCode',
      'PublishStatus'
    ];
    $col = implode(',', $col_array);

    $builder = $this->db->table($this->table);
    $builder->select($col);
    $builder->orderBy($this->primaryKey);
    $query = $builder->get();
    return $query->getResultArray();
  }

  public function getFront($key = null)
  {
      $tbl = 'VW_MT_SlideFront';
      $builder = $this->db->table($tbl);
      if (!is_null($key)) {
          $builder->where(['SlideCode' => $key]);
      }
      $builder->orderBy('SlideCode');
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
    $result['Duration'] = 0;
    $result['Seq'] = 0;
    return $result;
  }

  // $datetime = date( 'Y-m-d H:i:s' ,strtotime(   json  )));
  public function getInsert($data)
  {
    $u_model = new Utils_Model();
    if ($data[$this->primaryKey] == '(Auto)') {
      $data[$this->primaryKey] = $u_model->getGenCode($this->table);
    }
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
