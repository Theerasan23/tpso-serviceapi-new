<?php

namespace App\Models\FlagTable;

use CodeIgniter\Model;

class FG_NewsCategoryType_Model extends Model
{
    protected $DBGroup = 'default';
    protected $schema = 'dbo';
    protected $table = 'FG_NewsCategoryType';
    protected $primaryKey = 'FGCode';
    protected $orderKey = 'Seq';
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $useTimestamps = true;

    public function getList()
    {
      $col = "FGCode,FGName,Seq";
      $builder = $this->db->table($this->table);
      $builder->select($col);
      $builder->orderBy($this->orderKey);
      $builder->orderBy($this->primaryKey);
      $query = $builder->get();
      return $query->getResultArray();
    }
}