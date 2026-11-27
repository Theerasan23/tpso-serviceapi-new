<?php

namespace App\Models;

use CodeIgniter\Model;

class LOG_Session extends Model
{
  protected $DBGroup = 'default';
  protected $schema = 'dbo';
  protected $table = 'LOG_Session';
  protected $primaryKey = 'Session';
  protected $returnType = 'array';
  protected $useSoftDeletes = false;
  protected $useTimestamps = true;

  public function getList()
  {
    $col_array = [
        'Session',
        'SessionTime',
    ];
    $col = implode(',', $col_array);

    $builder = $this->db->table($this->table);
    $builder->select($col);
    $builder->orderBy($this->primaryKey);
    $query = $builder->get();
    return $query->getResultArray();
  }
}
