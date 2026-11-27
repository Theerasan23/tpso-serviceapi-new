<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Utils_Model;

class MT_User_Model extends Model
{
    protected $DBGroup = 'default';
    protected $schema = 'dbo';
    protected $table = 'MT_User';
    protected $primaryKey = 'UserCode';
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $useTimestamps = true;

    public function getList()
    {
        // $col = "Oid,UserCode,UserName,UserEmail,Phone,PositionName,ImgFile,UserPassword,IsActive,IsSuperUser";
        // $col = [
        //     'Oid',
        //     'UserCode',
        //     'UserName',
        //     'UserEmail',
        //     'Phone',
        //     'PositionName',
        //     'ImgFile',
        //     'UserPassword',
        //     'IsActive',
        //     'IsSuperUser'
        // ];
        // $col = implode(',', $col);

        $builder = $this->db->table($this->table);
        // $builder->select($col);
        $builder->orderBy($this->primaryKey);
        $query = $builder->get();
        $data = $query->getResultArray();
        if (isset($data['UserPassword'])){
            unset($data['UserPassword']);
        }
        return $data;
    }

    public function getNew()
    {
        $u_model = new Utils_Model;
        $result = $u_model->getNewRecord($this->table, $this->schema);
        $result[$this->primaryKey] = '(Auto)';
        $result['IsSuperUser'] = 0;
        return $result;
    }

    public function getInsert($data)
    {
        $u_model = new Utils_Model();
        
        // Prevent Mass Assignment
        if(isset($data['IsSuperUser'])) unset($data['IsSuperUser']);
        if(isset($data['IsActive'])) unset($data['IsActive']); // Optional: protect IsActive if needed, but definitely IsSuperUser

        if ($data[$this->primaryKey] == '(Auto)') {
            $data[$this->primaryKey] = $u_model->getGenCode($this->table);
        }
        $data = $u_model->getSetArrayForSave($data, $this->table, $this->primaryKey);
        if (isset($data['UserPassword'])){
            $data['UserPassword'] = md5($data['UserPassword']);
        }        
        
        $builder = $this->db->table($this->table);
        return $builder->insert($data);
    }

    public function getUpdate($key, $data)
    {
        $u_model = new Utils_Model();

        // Prevent Mass Assignment
        if(isset($data['IsSuperUser'])) unset($data['IsSuperUser']);

        $data = $u_model->getSetArrayForSave($data, $this->table, $this->primaryKey);
        if (is_null($data['UserPassword']))
        {
            unset($data['UserPassword']);
        }
        else if ($data['UserPassword'] == "")
        {
            unset($data['UserPassword']);
        }
        else {
            $data['UserPassword'] = md5($data['UserPassword']);
        }

        // unset($data['UserPassword']);
        // print_r($data);
        $builder = $this->db->table($this->table);    
        return $builder->update($data, [$this->primaryKey => $key]);
    }

    public function getDelete($key)
    {
        $builder = $this->db->table($this->table);
        return $builder->delete([$this->primaryKey => $key]);
    }

    public function getView($key)
    {
        $builder = $this->db->table($this->table);
        $query = $builder->getWhere([$this->primaryKey => $key]);
        $data = $query->getRowArray();
        if (isset($data['UserPassword'])){
            $data['UserPassword'] = null;
        }
        return $data;
    }

    public function getLogin($usrcode, $password, $ip=null)
    {
        $u_model = new Utils_Model;
        $logid = $u_model->getGuid();
        $sql = "EXEC dbo.SP_Login :p1:,:p2:,:p3:,:p4: ;";
        $query = $this->db->query($sql,['p1'=>$logid,'p2'=>$usrcode,'p3'=>md5($password),'p4'=>$ip]);

        $sql = "SELECT TOP 1 LogID,LogTime,UserCode FROM dbo.LOG_User WHERE LogID=:p1: AND IsCurrent=1;";
        $query = $this->db->query($sql,['p1'=>$logid]);
        $data= $query->getRowArray();
        return $data;
    }

    public function getLogOut($user)
    {
        $sql = "EXEC dbo.SP_LogOut :p1: ";
        return $this->db->query($sql,['p1' => $user]);
    }

    public function getLogUser($sttTime="1900-01-01 00:00:00",$endTime="2999-12-31 23:59:59")
    {
        $u_model = new Utils_Model;
        $sql = "SELECT * FROM dbo.VW_LOG_User a
            WHERE a.LogTime BETWEEN :sttTime: AND :endTime:
            ORDER BY a.LogTime DESC";

        $qry = $this->db->query($sql,['sttTime'=>$u_model->getJSonDateTimeToDate($sttTime)
            ,'endTime'=>$u_model->getJSonDateTimeToDate($endTime)]);
        $data = $qry->getResultArray();
        return $data;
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
