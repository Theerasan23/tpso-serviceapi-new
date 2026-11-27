<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Utils_Model;
use \Firebase\JWT\JWT;

class MT_GuestUser_Model extends Model
{
    protected $DBGroup = 'default';
    protected $schema = 'dbo';
    protected $table = 'MT_GuestUser';
    protected $primaryKey = 'GuestEmail';
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $useTimestamps = true;

    public function getList()
    {
        $builder = $this->db->table($this->table);
        $builder->orderBy($this->primaryKey);
        $query = $builder->get();
        return $query->getResultArray();
    }

    public function getNew($isCategory=false)
    {
        $u_model = new Utils_Model;
        $result = $u_model->getNewRecord($this->table, $this->schema);
        return $result;
    }

    public function getInsert($data)
    {
        $u_model = new Utils_Model();
        // if ($data[$this->primaryKey] == '(Auto)') {
        //     $data[$this->primaryKey] = $u_model->getGenCode($this->table);
        // }
        $data = $u_model->getSetArrayForSave($data,$this->table,$this->primaryKey); 
        if (isset($data['GuestPwd'])){
            $data['GuestPwd'] = md5($data['GuestPwd']);
        } 
        $this->getDelete($data[$this->primaryKey]);                       
        $builder = $this->db->table($this->table);
        return $builder->insert($data);
    }

    // public function getUpdate($key, $data)
    // {
    //     $u_model = new Utils_Model();
    //     $data = $u_model->getSetArrayForSave($data,$this->table,$this->primaryKey);        
    //     if (isset($data['GuestPwd'])){
    //         if (is_null($data['GuestPwd']))
    //         {
    //             unset($data['GuestPwd']);
    //         }
    //         elseif (empty($data['GuestPwd'])){
    //             unset($data['GuestPwd']);
    //         }
    //         else{
    //             $data['GuestPwd'] = md5($data['GuestPwd']);
    //         }
    //     }       
    //     $builder = $this->db->table($this->table);
    //     return $builder->update($data, [$this->primaryKey => $key]);
    // }

    public function getDelete($key)
    {
        $builder = $this->db->table($this->table);
        return $builder->delete([$this->primaryKey => $key]);
    }

    public function getView($key)
    {
        // $col = 'Oid,CreateTime,CreateUserCode,EditTime,EditUserCode,EditSeq,GuestEmail,GuestName,IsActive';
        $builder = $this->db->table($this->table);
        // $builder->select($col);
        $query = $builder->getWhere([$this->primaryKey => $key]);
        return $query->getRowArray();
    }

    public function getLogin($usrcode, $password)
    {
        $u_model = new Utils_Model;
        $logid = $u_model->getGuid();
        $sql = "EXEC dbo.SP_GuestLogin :p1:,:p2:,:p3:;";
        $this->db->query($sql,['p1'=>$logid,'p2'=>$usrcode,'p3'=>md5($password)]);

        $sql = "SELECT TOP 1 LogID,LogTime,ExpTime,UserCode FROM dbo.LOG_GuestUser WHERE LogID=:p1:  AND IsCurrent=1;";
        $query = $this->db->query($sql,['p1'=>$logid]);
        $out = $query->getRowArray();
        $result = [];
        if ($out){            
            $key = getenv('JWT_SECRET');
            $payload = array(
                "UserCode" => $out['UserCode'],
                "LogTime" => date( 'Y-m-d H:i:s' ,strtotime($out['LogTime'])), //Time the JWT issued at
                "ExpTime" => date( 'Y-m-d H:i:s' ,strtotime($out['ExpTime'])), // Expiration time of token
                "LogID" => $out['LogID']
            );
            $token = JWT::encode($payload, $key, 'HS512');            
            $sql = "UPDATE dbo.LOG_GuestUser SET accessToken = :token: WHERE LogID=:p1:";
            $query = $this->db->query($sql,['p1'=>$logid,'token'=>$token]);

            $sql = "SELECT TOP 1 accessToken,UserName AS name,UserCode AS email FROM dbo.LOG_GuestUser WHERE LogID=:p1:  AND IsCurrent=1;";
            $query = $this->db->query($sql,['p1'=>$logid]);
            $result = $query->getRowArray();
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
