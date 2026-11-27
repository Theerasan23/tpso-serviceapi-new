<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Utils_Model;

class MT_Forum_Model extends Model
{
    protected $DBGroup = 'default';
    protected $schema = 'dbo';
    protected $table = 'MT_Forum';
    protected $primaryKey = 'ForumCode';
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $useTimestamps = true;

    public function getList()
    {
        $builder = $this->db->table($this->table);
        $builder->orderBy($this->primaryKey);
        $query = $builder->get();
        $data = $query->getResultArray();

        if ($data)
        {
            for($i=0; $i<count($data); $i++)
            {
                $code = $data[$i]['ForumCode'];
                $line = $this->getListReply($code);
                if ($line)
                {
                    $data[$i]['reply'] = $line;
                }            
            }
        }

        return $data;
    }

    public function getListReply($key)
    {
        $sql = "SELECT * FROM dbo.MT_ForumReply WHERE ForumCode = :p1: ORDER BY EditTime DESC;";
        $qry = $this->db->query($sql,['p1'=>$key]);
        return $qry->getResultArray();
    }

    public function getNew($isCategory=false)
    {
        $u_model = new Utils_Model;
        $result = $u_model->getNewRecord($this->table, $this->schema);
        $result[$this->primaryKey] = '(Auto)';
        $result['ForumType'] = $isCategory ? 'CATEGORY' : 'FORUM';
        $result['VisitorQty'] = 0;
        $result['ReplyQty'] = 0;
        $result['IsActive'] = 1;
        $result['PublishStartTime'] = $u_model->getDateTime();
        $result['PublishEndTime'] = '2099-12-31 23:59:59';
        $result['PublishStatus'] = 'PUBLISH';
        return $result;
    }
    
    public function getNewForum($parentCode=null,$guestEmail=null,$guestName=null)
    {
        $data = $this->getNew(false);
        $data['ParentCode'] = $parentCode;
        $data['GuestEmail'] = $guestEmail;
        $data['GuestName'] = $guestName;
        return $data;
    }

    public function getInsert($data)
    {
        $u_model = new Utils_Model();
        if ($data[$this->primaryKey] == '(Auto)') {
            $data[$this->primaryKey] = $u_model->getGenCode($this->table);
        }
        if  (! isset($data['Oid'])) { $data['Oid'] = $u_model->getGuid(); }
        if  (! isset($data['PublishStartTime'])) { $data['PublishStartTime'] = $u_model->getDateTime(); }
        if  (! isset($data['PublishEndTime'])) { $data['PublishEndTime'] = '2099-12-31 23:59:59'; }
        if  (! isset($data['PublishStatus'])) { $data['PublishStatus'] = 'PUBLISH'; }

        // $result['PublishStartTime'] = $u_model->getDateTime();
        // $result['PublishEndTime'] = '2099-12-31 23:59:59';
        // $result['PublishStatus'] = 'PUBLISH';

        $data = $u_model->getSetArrayForSave($data,$this->table,$this->primaryKey);        
        if (isset($data['VisitorQty'])) {unset($data['VisitorQty']);}
        if (isset($data['ReplyLastTime'])) {unset($data['ReplyLastTime']);}
        if (isset($data['ReplyLastName'])) {unset($data['ReplyLastName']);}
        if (isset($data['ReplyQty'])) {unset($data['ReplyQty']);}

        

        $builder = $this->db->table($this->table);
        return $builder->insert($data);
    }

    public function getUpdate($key, $data)
    {
        $u_model = new Utils_Model();
        $data = $u_model->getSetArrayForSave($data,$this->table,$this->primaryKey);        
        if (isset($data['VisitorQty'])) {unset($data['VisitorQty']);}
        if (isset($data['ReplyLastTime'])) {unset($data['ReplyLastTime']);}
        if (isset($data['ReplyLastName'])) {unset($data['ReplyLastName']);}
        if (isset($data['ReplyQty'])) {unset($data['ReplyQty']);}

        $builder = $this->db->table($this->table);
        return $builder->update($data, [$this->primaryKey => $key]);
    }

    public function getDelete($key)
    {
        $builder = $this->db->table("MT_ForumReply");
        $builder->delete([$this->primaryKey => $key]);

        $builder = $this->db->table($this->table);
        return $builder->delete([$this->primaryKey => $key]);
    }

    public function getView($key)
    {
        $builder = $this->db->table($this->table);
        $query = $builder->getWhere([$this->primaryKey => $key]);
        return $query->getRowArray();
    }

    private function getUpdateReply($key)
    {
        $u_model = new Utils_Model();
        $sql = "SELECT count(LineOid) as cnt FROM dbo.MT_ForumReply WHERE ForumCode = :p1: AND IsActive=1; ";
        $query = $this->db->query($sql,['p1'=>$key]);
        $out = $query->getRowArray();
        $cnt = $out['cnt'];

        $sql = "SELECT TOP 1 CreateTime,GuestName FROM dbo.MT_ForumReply WHERE ForumCode = :p1: ORDER BY CreateTime DESC";
        $query = $this->db->query($sql,['p1'=>$key]);
        $out = $query->getRowArray();
        $ltime = $u_model->getJSonDateTimeToDate($out['CreateTime']);
        $lname = $out['GuestName'];
        // echo $ltime;

        // return true;

        $sql = "UPDATE dbo.MT_Forum SET ReplyQty = :cnt:,ReplyLastTime=:ltime:,ReplyLastName=:lname: WHERE ForumCode = :p1:";
        return $this->db->query($sql,['p1'=>$key,'cnt'=>$cnt,'ltime'=>$ltime,'lname'=>$lname]);
    }


    public function getInsertReply($data)
    {
        $u_model = new Utils_Model();
        $data = $u_model->getSetArrayForSave($data,'MT_ForumReply',null);        
        $code = $data['ForumCode'];
        $builder = $this->db->table('MT_ForumReply');
        $insert_result = $builder->insert($data);

        if ($insert_result)
        {
            $this->getUpdateReply($code);
        }
        return $insert_result;
    }

    private function getUpdateLike($key)
    {
        $u_model = new Utils_Model();
        $sql = "SELECT count(LineOid) as cnt FROM dbo.MT_ForumLike WHERE ForumCode = :p1: ; ";
        $query = $this->db->query($sql,['p1'=>$key]);
        $out = $query->getRowArray();
        $cnt = $out['cnt'];


        $sql = "UPDATE dbo.MT_Forum SET LikeQty = :cnt: WHERE ForumCode = :p1:";
        return $this->db->query($sql,['p1'=>$key,'cnt'=>$cnt]);
    }    

    public function getInsertLike($data)
    {
        $u_model = new Utils_Model();
        $data = $u_model->getSetArrayForSave($data,'MT_ForumLike',null);        
        $code = $data['ForumCode'];
        $builder = $this->db->table('MT_ForumLike');
        $insert_result = $builder->insert($data);

        if ($insert_result)
        {
            $this->getUpdateLike($code);
        }
        return $insert_result;
    } 

    public function getInsertForumScore($data)  
    {
        $u_model = new Utils_Model();
        $data = $u_model->getSetArrayForSave($data,'MT_ForumScore',null);        
        $code = $data['ForumCode'];
        $oid = $data['ReplyLineOid'];
        $builder = $this->db->table('MT_ForumScore');
        $insert_result = $builder->insert($data);

        if ($insert_result)
        {
            $this->getUpdateLike($code);
        }
        return $insert_result;        
    }

    public function getActiveReply($oid,$active=1)
    {
        $data = ['LineOid'=>$oid,'IsActive'=>$active];
        $builder = $this->db->table('MT_ForumReply');
        $save_result = $builder->update($data, ['LineOid' => $oid]);

        if ($save_result)
        {
            $builder->where('LineOid',$oid);
            $qry = $builder->get();
            $ds = $qry->getRowArray();
            if ($ds)
            {
                $code = $ds['ForumCode'];
                $this->getUpdateReply($code);

            }
        }
        return $save_result;
    }


    public function getDeleteReply($oid)
    {
        $builder = $this->db->table('MT_ForumReply');
        $builder->where('LineOid',$oid);
        $qry = $builder->get();
        $ds = $qry->getRowArray();
        $code = null;
        if ($ds)
        {
            $code = $ds['ForumCode'];
        }
        $del_result = $builder->delete(['LineOid' => $oid]);
        if ($code)
        {
            $this->getUpdateReply($code);
        }

        return $del_result;
    }

    private function getFrontView($key)
    {
        $data = $this->getView($key);

        //Reply
        $sql = "SELECT a.LineOid,
            a.CreateTime,
            a.GuestEmail,
            a.GuestName,
            a.Comments
            FROM dbo.MT_ForumReply a
            WHERE a.ForumCode = :p1: AND a.IsActive=1
            ORDER BY a.CreateTime DESC;";
        $query = $this->db->query($sql,['p1'=>$key]);
        $out = $query->getResultArray();
        if ($out){
            $data['Reply'] = $out;
        }
        else{
            $data['Reply'] = [];
        }

        $sql = "UPDATE dbo.MT_Forum SET VisitorQty = ISNULL(VisitorQty,0)+1 WHERE ForumCode=:p1:;";
        $update_query = $this->db->query($sql,['p1'=>$key]);

        return $data;
    }

    private function getFrontList($arr)
    {
        for($i=0; $i<count($arr); $i++)
        {
            $code = $arr[$i]['ForumCode'];
            $forumType = $arr[$i]['ForumType'];
            if ($forumType == 'CATEGORY')
            {
                $sql = "SELECT COUNT(Oid) AS f_count FROM dbo.MT_Forum
                    WHERE ParentCode=:p1: AND ForumType='FORUM';";
                $query = $this->db->query($sql,['p1' => $code]);
                $out = $query->getRowArray();
                if ($out){
                    $arr[$i]['ForumCount'] = $out['f_count'];
                }


                $sql = "SELECT TOP 1 EditTime
                    ,CASE WHEN ISNULL(EditUserCode,'')<>'' THEN EditUserCode 
                    ELSE ISNULL(GuestEmail,'') END AS EditUser
                    FROM dbo.MT_Forum
                    WHERE ParentCode=:p1:
                    AND ForumType='FORUM'
                    ORDER BY EditTime DESC;";
                $query = $this->db->query($sql,['p1' => $code]);
                $out = $query->getRowArray();
                if ($out){
                    $arr[$i]['LastEditTime'] = $out['EditTime'];
                    $arr[$i]['LastEditUser'] = $out['EditUser'];
                }
            }
        }
        return $arr;
    }

    private function getFrontTop()
    {
        $sql = "SELECT a.Oid,
            a.CreateTime,
            a.EditTime,
            a.EditSeq,
            a.ForumCode,
            a.ForumName,
            a.ForumType,
            a.ForumTypeName,
            a.ParentCode,
            a.VisitorQty,
            a.ReplyQty,
            a.IsActive,
            a.PublishStartTime,
            a.PublishEndTime,
            a.IconFont,
            a.GuestEmail,
            a.GuestName,
            a.CTE_Level,
            a.CTE_Order
        FROM dbo.VW_MT_ForumFront a
        WHERE a.CTE_Level = 0
        ORDER BY a.EditTime DESC,a.CreateTime DESC;";     
        $query = $this->db->query($sql);
        return $this->getFrontList($query->getResultArray());
    }

    public function getFront($key = null)
    {
        if (is_null($key))
        {
            return $this->getFrontTop();
        }
        else {
            $sql = "SELECT TOP 1 a.Oid,a.ForumType,a.ForumName FROM dbo.VW_MT_ForumFront a WHERE a.ForumCode = :p1:";
            $query = $this->db->query($sql,['p1'=>$key]);
            $out = $query->getRowArray();

            if ($out['ForumType'] == 'CATEGORY')
            {
                $sql = "SELECT a.Oid,
                    a.CreateTime,
                    a.EditTime,
                    a.EditSeq,
                    a.ForumCode,
                    a.ForumName,
                    a.ForumType,
                    a.ParentCode,
                    a.VisitorQty,
                    a.ReplyQty,
                    a.ReplyLastTime,
                    a.ReplyLastName,
                    a.IsActive,
                    a.PublishStartTime,
                    a.PublishEndTime,
                    a.IconFont,
                    a.GuestEmail,
                    a.GuestName,
                    a.CTE_Level,
                    a.CTE_Order
                FROM dbo.VW_MT_ForumFront a
                WHERE a.ParentCode = :p1:
                ORDER BY a.EditTime DESC,a.CreateTime DESC;";
                $query = $this->db->query($sql,['p1'=>$key]);

                $forumName = $out['ForumName'];
                $subForum = $this->getFrontList($query->getResultArray());
                $result['ForumName'] = $forumName;
                $result['SubForum'] = $subForum;
                return $result;
            }
            else{
                return $this->getFrontView($key);
            }
        }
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

    
    // private function createCteArray($arr)
    // {
    //     $max_level = 0;
    //     foreach ($arr as $value) {
    //         if ($value["CTE_Level"] > $max_level) {
    //             $max_level =  $value["CTE_Level"];
    //         }
    //     }
    //     $level = $max_level;

    //     do {
    //         foreach ($arr as $value) {
    //             $cte_level = $value['CTE_Level'];
    //             $parentCode = $value['ParentCode'];

    //             if (($cte_level == $level) && ($level != 0)) {
    //                 $key = array_search($parentCode, array_column($arr, 'ForumCode'));

    //                 if ($key >= 0) {
    //                     if (isset($arr[$key]['Sub'])) {
    //                         array_push($arr[$key]['Sub'], $value);
    //                     } else {
    //                         $arr[$key]['Sub'] = [$value];
    //                     }
    //                 }
    //             }
    //         }

    //         $level -= 1;
    //     } while ($level > 0);

    //     $result = [];
    //     foreach ($arr as $value) {
    //         $cte_level = $value['CTE_Level'];
    //         if ($cte_level == 0) {
    //             array_push($result, $value);
    //         }
    //     }

    //     unset($arr);
    //     return $result;
    // }    
}
