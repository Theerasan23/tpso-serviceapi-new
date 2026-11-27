<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Utils_Model;

class LOG_Count extends Model
{
  protected $DBGroup = 'default';
  protected $schema = 'dbo';
  protected $table = 'LOG_Count';
  protected $primaryKey = 'LogID';
  protected $returnType = 'array';
  protected $useSoftDeletes = false;
  protected $useTimestamps = true;

  public function getList()
  {
    $col_array = [
        'LogID',
        'Cookie',
        'LogDate',
    ];
    $col = implode(',', $col_array);

    $builder = $this->db->table($this->table);
    $builder->select($col);
    $builder->orderBy($this->primaryKey);
    $query = $builder->get();
    return $query->getResultArray();
  }
}
