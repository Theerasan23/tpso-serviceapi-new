<?php
//Jack 2022-02-16
namespace App\Models;

use CodeIgniter\Model;
use App\Models\Utils_Model;

class MT_KidKahNews_Model extends Model
{
    
  protected $DBGroup = 'default';
  protected $schema = 'dbo';
  protected $table = 'MT_FileUpload';
  protected $primaryKey = 'NewsCode';
  protected $returnType = 'array';
  protected $useSoftDeletes = false;
  protected $useTimestamps = true;

  public function getList()
  {

    // $col = [
    // ];
    // $col = implode(',', $col);



    $builder = $this->db->table($this->table);
    // $builder->select($col);
    $builder->orderBy($this->primaryKey);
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
    $builder = $this->db->table($this->table);
    return $builder->insert($data);
  }

  public function getUpdate($key, $data)
  {
    $builder = $this->db->table($this->table);
    return $builder->update($data, [$this->primaryKey => $key]);
  }

  public function getDelete($key)
  {
    $builder = $this->db->table($this->table);
    return $builder->delete([$this->primaryKey => $key]);
  }

}