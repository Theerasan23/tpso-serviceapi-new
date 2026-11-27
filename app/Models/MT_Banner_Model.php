<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Utils_Model;

class MT_Banner_Model extends Model
{
    protected $DBGroup = 'default';
    protected $schema = 'dbo';
    protected $table = 'MT_Banner';
    protected $primaryKey = 'BannerCode';
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $useTimestamps = true;

    public function getList()
    {
        // $col = [
        //     'Oid',
        //     //'CreateTime',
        //     // 'CreateUserCode',
        //     // 'EditTime',
        //     // 'EditUserCode',
        //     // 'EditSeq',
        //     'CategoryCode',
        //     'BannerCode',
        //     'BannerName',
        //     'ImgFile',
        //     'BannerLink',
        //     'DisplayOrder',
        //     'PublishStartTime',
        //     'PublishEndTime',
        //     'PublishUserCode',
        //     'PublishStatus'
        // ];
        // $col = implode(',', $col);


        $builder = $this->db->table($this->table);
        // $builder->select($col);
        $builder->orderBy($this->primaryKey);
        $query = $builder->get();
        return $query->getResultArray();
    }

    public function getFront($code=null)
    {
        $sql = "SELECT DISTINCT CategoryCode,CategoryName,CategoryNameEn FROM dbo.VW_MT_BannerPublish "
            . " WHERE ISNULL(CategoryCode,'') <> '' "
            . " ORDER BY CategoryCode";
            

        $query = $this->db->query($sql);
        $data = $query->getResultArray();
        for($i=0; $i<count($data); $i++){
            $sub = $this->getSubFront($data[$i]['CategoryCode']);
            if ($sub) {
                $data[$i]['Sub'] = $sub;
            }
        }
        return $data;

        // $tbl = 'VW_MT_BannerPublish';
        // $builder = $this->db->table($tbl);
        // if (!is_null($code)) {
        //     $builder->where($this->primaryKey, $code);
        // }           
        // $builder->orderBy('CategoryCode');        
        // $builder->orderBy($this->primaryKey);
        // $query = $builder->get();
        // return $query->getResultArray();
    }

    private function getSubFront($categoryCode){
        $sql = "SELECT Oid,CreateTime,CreateUserCode,EditTime,EditUserCode, EditSeq,"
            . "BannerCode,BannerName,BannerNameEn,ImgFile,BannerLink,DisplayOrder,PublishStartTime,PublishEndTime,PublishUserCode,PublishStatus "
            . " FROM dbo.VW_MT_BannerPublish WHERE CategoryCode = :p1: ORDER BY DisplayOrder,BannerCode";
        $query = $this->db->query($sql,['p1'=>$categoryCode]);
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

    public function getView($key)
    {
        $builder = $this->db->table($this->table);
        $query = $builder->getWhere([$this->primaryKey => $key]);
        return $query->getRowArray();
    }

    public function getCountView($key)
    {
        //UPDATE mt_banner
        $sql = "UPDATE dbo.MT_Banner SET ViewCount=ISNULL(ViewCount,0)+1 WHERE BannerCode = :p1:";
        $this->db->query($sql,['p1'=>$key]);

        $builder = $this->db->table($this->table);
        $builder->limit(1);
        $query = $builder->getWhere([$this->primaryKey => $key]);        
        $out = $query->getRowArray();
        return $out['ViewCount'];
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
