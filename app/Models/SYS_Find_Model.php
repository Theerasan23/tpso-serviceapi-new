<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Utils_Model;

class SYS_Find_Model extends Model
{
    protected $DBGroup = 'default';
    protected $schema = 'dbo';
    protected $table = 'SYS_FindDb';
    protected $primaryKey = 'Oid';
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $useTimestamps = true;

    public function getList($value = null,$findtype=null)
    {
        $u_model = new Utils_Model();
        $find_result = false;        
        $findkey = $u_model->getGuid();
        $value = is_null($value) ? '%' : $value;
        $findtype = is_null($findtype) ? '%' : $findtype;

        $sql = "DELETE FROM dbo.SYS_FindDb WHERE FindKey = :findkey:;";
        $this->db->query($sql,['findkey' => $findkey]);

        $sql = "DELETE FROM dbo.SYS_FindDb WHERE DATEDIFF(minute, createtime,GETDATE()) > 720";
        $this->db->query($sql);

        $sql = "SELECT IsNull(TableName,'') AS tblName 
            ,ISNULL(TableDescript,'NULL') AS tblDesc 
            ,ISNULL(ColumnKeyCode,'NULL') AS colKeyCode 
            ,ISNULL(ColumnKeyName,'NULL') AS colKeyName 
            FROM dbo.SYS_Table 
            WHERE (TableName LIKE :findtype:) 
            AND (IsFindCheck=1) ORDER BY IsNull(TableName,'')";

        $qry = $this->db->query($sql,['findtype' => $findtype]);
        $ds1 = $qry->getResultArray();   

        if ($ds1)
        {
            $find_result = 0;
            foreach($ds1 AS $rec)
            {
                $tblName = $rec['tblName'];
                $tblDesc = $rec['tblDesc'];
                $colKeyCode = $rec['colKeyCode'];
                $colKeyName = $rec['colKeyName'];

                $sql = "EXEC dbo.SP_FindDbCol :findkey:,:tblName:,:tblDesc:,:colKeyCode:,:colKeyName:,:value:;";
                $qry_result = $this->db->query($sql,
                    ['findkey'=>$findkey
                    ,'tblName'=>$tblName
                    ,'tblDesc'=>$tblDesc
                    ,'colKeyCode'=>$colKeyCode
                    ,'colKeyName'=>$colKeyName
                    ,'value'=>$value]);
                if ($qry_result){
                    $find_result += 1;
                }
            }
        }

        if ($find_result)
        {
            $cols = "oid,TableName,TableDescript,ColumnName,ColumnDescript,KeyCode,KeyName,FindValue";
            $builder = $this->db->table($this->table);
            $builder->select($cols)
                    ->orderBy('TableName')
                    ->orderBy('ColumnName')
                    ->where('FindKey',$findkey);
            $query = $builder->get();
            return $query->getResultArray();            
        }
        else {
            return [];
        }

    }
    

    public function getfindKeyword($value=null)
    {
        $builder = $this->db->table("VW_SYS_FindDbText");
        if (! is_null($value))
        {
            $builder->where("FindValue",$value);
        }
        $builder->orderBy("FindValue");
        $qry = $builder->get();
        return $qry->getResultArray();
    }

}
