<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Utils_Model;

class SYS_FindFile_Model extends Model
{
    protected $DBGroup = 'db_file';
    protected $schema = 'dbo';
    protected $table = 'SYS_file';
    protected $primaryKey = 'oid';
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $useTimestamps = true;

    public function getList($value=null,$type=null)
    {
        //Value
        if (is_null($value))
        {
            $value = "%";
        }
        else if ($value !== "%")
        {
            $value = "%" . $value . "%";
        }      

        //Type
        if (is_null($type))
        {
            $type = "%";
        } 
        
        $sql = "SELECT a.oid,
            a.table_name AS TableName,
            b.TableDescript,
            a.col_name AS ColumnName,
            c.ColumnLabelTh,
            a.file_upload_name,
            a.KeyCode,
            a.KeyName,
            a.file_data
          FROM dbo.SYS_file a
          LEFT JOIN dbo.SYS_Table b ON a.table_name=b.TableName
          LEFT JOIN dbo.SYS_TableColumn c ON a.col_name=c.ColumnName AND a.table_name=c.TableName
          WHERE (a.table_name LIKE :p1:) AND (a.file_data LIKE :p2:)
          ORDER BY a.keycode;";
        $qry = $this->db->query($sql,['p1'=>$type,'p2'=>$value]);
        $data = $qry->getResultArray();
        return $data;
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
    //   $result['DocumentType'] = 'DOCUMENT';
    //   $result[$this->primaryKey] = '(Auto)';
      return $result;
    }    
    
    public function getInsert($data)
    {
      $builder = $this->db->table($this->table);
      $builder->delete(['table_name' => $data['table_name']
        ,'keycode' => $data['keycode']]);
      return $builder->insert($data);
    }
  
    public function getUpdate($key, $data)
    {
      $u_model = new Utils_Model();
      $builder = $this->db->table($this->table);
      $data = $u_model->getSetArrayForSave($data,$this->table,$this->primaryKey);
      return $builder->update($data, [$this->primaryKey => $key]);
    }    

    public function getFind($findData = null)
    {
        if (is_null($findData))
        {
            $findData = "%";
        }
        else if ($findData !== "%")
        {
            $findData = "%" . $findData . "%";
        }

        $builder = $this->db->table($this->table);
        $builder->like('file_data',$findData)
            ->orderBy('table_name')
            ->orderBy('keycode');
        $qry = $builder->get();
        return $qry->getResultArray();
    }

    public function getDelete($key)
    {
      $builder = $this->db->table($this->table);
      return $builder->delete([$this->primaryKey => $key]);

    }
}
