<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Utils_Model;
use App\Models\SYS_Config_Model;
use Predis\Command\Redis\SELECT;

class MT_News_Model extends Model
{
  private $last_code = '';
  protected $DBGroup = 'default';
  protected $schema = 'dbo';
  protected $table = 'MT_News';
  protected $primaryKey = 'NewsCode';
  protected $returnType = 'array';
  protected $useSoftDeletes = false;
  protected $useTimestamps = true;

  public function getList()
  {
    $sys_model = new SYS_Config_Model();
    $sys_data = $sys_model->getView("1");
    $order = $sys_data['NewsOrder'];
    // $col = "Oid,
    // CreateTime,
    // EditTime,
    // EditSeq,
    // NewsCode,
    // NewsSlug,
    // NewsTitleTh,
    // NewsTitleEn,
    // ImgFileTh,
    // ImgFileEn,
    // NewsLayoutType,
    // NewsOwner,
    // IsActive,
    // PublishStartTime,
    // PublishEndTime,
    // PublishUserCode,
    // PublishStatus,
    // IsKidkahNews,
    // NewsDate,
    // NewsTag,
    // NewsScore,
    // LinkPDF,
    // LinkYoutube,
    // NewsVisit";
    $col = "NewsCode,PublishStartTime,NewsTitleTh,PublishStatus";
    $builder = $this->db->table($this->table);
    //เรียงตามวันที่เพิ่มข่าวสาร->จากใหม่ไปเก่า
    // if ($order==1)
    // {
    //   $builder->orderBy('CreateTime','DESC');      
    // }
    // //เรียงตามวันที่เพิ่มข่าวสาร->จากเก่าไปใหม่
    // elseif ($order==2){
    //   $builder->orderBy('CreateTime');      
    // }
    // //เรียงตามวันที่เผยแพร่ข่าวสาร->จากเก่าไปใหม่
    // elseif ($order==3){
    //   $builder->orderBy('PublishStartTime');
    //   $builder->orderBy('PublishEndTime');
    // }    
    // //เรียงตามวันที่เผยแพร่ข่าวสาร->จากใหม่ไปเก่า
    // elseif ($order==4){
    //   $builder->orderBy('PublishStartTime','DESC');
    //   $builder->orderBy('PublishEndTime','DESC');
    // }    
    // //เรียงตามชื่อภาษาไทย
    // elseif ($order==5){
    //   $builder->orderBy('NewsTitleTh');
    // }        
    // //เรียงตามชื่อภาษาอังกฤษ
    // elseif ($order==6){
    //   $builder->orderBy('NewsTitleEn');
    // }  
    // //เรียงตามจำนวนผู้เข้าชม จากมากไปน้อย
    // elseif ($order==7){
    //   $builder->orderBy('NewsVisit','DESC');
    // }      
    // //เรียงตามจำนวนผู้เข้าชม จากน้อยไปมาก
    // elseif ($order==8){
    //   $builder->orderBy('NewsVisit');
    // }          

    $builder->select($col)
        //->limit(100)
        // ->orderBy('EditTime','DESC')
        ->orderBy('PublishStartTime','DESC')
        ->orderBy($this->primaryKey);
    $query = $builder->get();
    return $query->getResultArray();
  }

  public function getNewsPageLimit()
  {
    $sql = "SELECT dbo.FN_NewsPageLimit() AS f_value;";
    $qry = $this->db->query($sql);
    $data = $qry->getRowArray();
    return $data['f_value'];
  }

  public function getListPublish($offset=0,$value=null)
  {    
    $tbl = "VW_MT_PublishNews";

    $sys_model = new SYS_Config_Model();
    $sys_data = $sys_model->getView("1");    
    $order = $sys_data['NewsOrder'];
    $rows = $sys_data['NewsPerPage'];
    $offset = $offset * $rows;

    $builder = $this->db->table($tbl);
    if (! is_null($value))
    {
      $builder->like('NewsCode', $value);
      $builder->orLike('NewsSlug', $value);
      $builder->orLike('NewsTitleTh', $value);
      $builder->orLike('NewsTitleEn', $value);

      // $builder->where('NewsCode', $value);
      // $builder->orWhere('NewsSlug', $value);
      // $builder->orWhere('NewsTitleTh', $value);
      // $builder->orWhere('NewsTitleEn', $value);
    }
    
    //เรียงตามวันที่เพิ่มข่าวสาร->จากใหม่ไปเก่า
    if ($order==1)
    {
      $builder->orderBy('CreateTime','DESC');      
    }
    //เรียงตามวันที่เพิ่มข่าวสาร->จากเก่าไปใหม่
    elseif ($order==2){
      $builder->orderBy('CreateTime');      
    }
    //เรียงตามวันที่เผยแพร่ข่าวสาร->จากเก่าไปใหม่
    elseif ($order==3){
      $builder->orderBy('PublishStartTime');
      $builder->orderBy('PublishEndTime');
    }    
    //เรียงตามวันที่เผยแพร่ข่าวสาร->จากใหม่ไปเก่า
    elseif ($order==4){
      $builder->orderBy('PublishStartTime','DESC');
      $builder->orderBy('PublishEndTime','DESC');
    }        
    //เรียงตามชื่อภาษาไทย
    elseif ($order==5){
      $builder->orderBy('NewsTitleTh');
    }        
    //เรียงตามชื่อภาษาอังกฤษ
    elseif ($order==6){
      $builder->orderBy('NewsTitleEn');
    }  
    //เรียงตามจำนวนผู้เข้าชม จากมากไปน้อย
    elseif ($order==7){
      $builder->orderBy('NewsVisit','DESC');
    }      
    //เรียงตามจำนวนผู้เข้าชม จากน้อยไปมาก
    elseif ($order==8){
      $builder->orderBy('NewsVisit');
    }   

    // $builder->orderBy($this->primaryKey);
    $builder->limit($rows,$offset);
    $query = $builder->get();
    return $query->getResultArray();
  }

  public function getListPublishCategoryCount($value=null)
  {
    $tbl = "VW_MT_PublishNewsCategory";
    $builder = $this->db->table($tbl);
    $builder->select('Oid');
    if (! is_null($value))
    {
      $builder->like('NewsCategoryCode', $value);
      $builder->orLike('NewsCategoryName', $value);
    }
    $query = $builder->get();
    $data = $query->getResultArray();
    $result = 0;
    if ($data){
      $result = count($data);
    }     
    return $result;
  }

  public function getListPublishCategory($offset=0,$value = null)
  {
    $sys_model = new SYS_Config_Model();
    $sys_data = $sys_model->getView("1");    
    $order = $sys_data['NewsOrder'];
    $rows = $sys_data['NewsPerPage'];    
    $offset = $offset * $rows;    

    $tbl = "VW_MT_PublishNewsCategory";
    $builder = $this->db->table($tbl);
    if (! is_null($value))
    {
      $builder->like('NewsCategoryCode', $value);
      $builder->orLike('NewsCategoryName', $value);
    }

    $builder->orderBy('NewsCategoryCode');
    //เรียงตามวันที่เพิ่มข่าวสาร->จากใหม่ไปเก่า
    if ($order==1)
    {
      $builder->orderBy('CreateTime','DESC');      
    }
    //เรียงตามวันที่เพิ่มข่าวสาร->จากเก่าไปใหม่
    elseif ($order==2){
      $builder->orderBy('CreateTime');      
    }
    //เรียงตามวันที่เผยแพร่ข่าวสาร->จากเก่าไปใหม่
    elseif ($order==3){
      $builder->orderBy('PublishStartTime');
      $builder->orderBy('PublishEndTime');
    }    
    //เรียงตามวันที่เผยแพร่ข่าวสาร->จากใหม่ไปเก่า
    elseif ($order==4){
      $builder->orderBy('PublishStartTime','DESC');
      $builder->orderBy('PublishEndTime','DESC');
    }     
    //เรียงตามชื่อภาษาไทย
    elseif ($order==5){
      $builder->orderBy('NewsTitleTh');
    }        
    //เรียงตามชื่อภาษาอังกฤษ
    elseif ($order==6){
      $builder->orderBy('NewsTitleEn');
    }  
    //เรียงตามจำนวนผู้เข้าชม จากมากไปน้อย
    elseif ($order==7){
      $builder->orderBy('NewsVisit','DESC');
    }      
    //เรียงตามจำนวนผู้เข้าชม จากน้อยไปมาก
    elseif ($order==8){
      $builder->orderBy('NewsVisit');
    } 
         
    $builder->orderBy('NewsCode');
    $builder->limit($rows,$offset);
    // if (!is_null($value)) {
    // }
    $query = $builder->get();
    return $query->getResultArray();
  }

  public function getListPublishTagCount($value=null)
  { 
    $tbl = "VW_MT_PublishNewsTag";
    $builder = $this->db->table($tbl);
    $builder->select('LineOid');
    if (!is_null($value)) {
      $builder->where('NewsTagCode', $value);
    }
    $query = $builder->get();
    $data = $query->getResultArray();
    $result = 0;
    if ($data){
      $result = count($data);
    }     
    return $result;
  }

  public function getListPublishTag($offset=0,$value = null)
  {
    $sys_model = new SYS_Config_Model();
    $sys_data = $sys_model->getView("1");    
    $order = $sys_data['NewsOrder'];  
    $rows = $sys_data['NewsPerPage'];    
    $offset = $offset * $rows;   

    $tbl = "VW_MT_PublishNewsTag";
    $builder = $this->db->table($tbl);
    if (!is_null($value)) {
      $builder->where('NewsTagCode', $value);
    }

    $builder->orderBy('NewsTagCode');

    //เรียงตามวันที่เพิ่มข่าวสาร->จากใหม่ไปเก่า
    if ($order==1)
    {
      $builder->orderBy('CreateTime','DESC');      
    }
    //เรียงตามวันที่เพิ่มข่าวสาร->จากเก่าไปใหม่
    elseif ($order==2){
      $builder->orderBy('CreateTime');      
    }
    //เรียงตามวันที่เผยแพร่ข่าวสาร->จากเก่าไปใหม่
    elseif ($order==3){
      $builder->orderBy('PublishStartTime');
      $builder->orderBy('PublishEndTime');
    }    
    //เรียงตามวันที่เผยแพร่ข่าวสาร->จากใหม่ไปเก่า
    elseif ($order==4){
      $builder->orderBy('PublishStartTime','DESC');
      $builder->orderBy('PublishEndTime','DESC');
    }     
    //เรียงตามชื่อภาษาไทย
    elseif ($order==5){
      $builder->orderBy('NewsTitleTh');
    }        
    //เรียงตามชื่อภาษาอังกฤษ
    elseif ($order==6){
      $builder->orderBy('NewsTitleEn');
    }  
    //เรียงตามจำนวนผู้เข้าชม จากมากไปน้อย
    elseif ($order==7){
      $builder->orderBy('NewsVisit','DESC');
    }      
    //เรียงตามจำนวนผู้เข้าชม จากน้อยไปมาก
    elseif ($order==8){
      $builder->orderBy('NewsVisit');
    }    
    
    $builder->orderBy('NewsCode');
    $builder->limit($rows,$offset);    
    $query = $builder->get();
    return $query->getResultArray();
  }

  public function getView($key)
  {
    $builder = $this->db->table($this->table);
    $builder->limit(1);
    $query = $builder->getWhere([$this->primaryKey => $key]);
    $data = $query->getRowArray();
    $reply = $this->getSelectReply($key,null);
    if ($reply)
    {
      $data['reply'] = $reply;
    }
    return $data;
  }

  public function getViewPublish($slug)
  {
    $tbl = "VW_MT_PublishNews";
    $builder = $this->db->table($tbl);
    $builder->where(['NewsSlug'=>$slug]);
    $builder->orderBy($this->primaryKey);
    $builder->limit(1);
    $query = $builder->get();
    $data = $query->getRowArray();    
    $reply = $this->getSelectReply($data['NewsCode'],null);
    if ($reply)
    {
      $data['reply'] = $reply;
    }
    return $data;    
  }

  public function getNew()
  {
    $u_model = new Utils_Model;
    $result = $u_model->getNewRecord($this->table, $this->schema);
    $result[$this->primaryKey] = '(Auto)';
    $result['IsKidkahNews'] = 0;
    $result['IsComment'] = 1;
    $result['IsScore'] = 1;
    $result['NewsScore'] = 0;
    return $result;
  }

  public function getInsert($data)
  {
    $u_model = new Utils_Model();
    if ($data[$this->primaryKey] == '(Auto)') {
      $data[$this->primaryKey] = $u_model->getGenCode($this->table);
    }

    if (($data['NewsSlug'] == '') || (is_null($data['NewsSlug']))) {
      $data['NewsSlug'] = $data[$this->primaryKey];
    }
    $this->last_code = $data[$this->primaryKey];
    $data = $u_model->getSetArrayForSave($data, $this->table, $this->primaryKey);
    $data['NewsDate'] = $u_model->getJSonDateTimeToDate($data['NewsDate']);
    $builder = $this->db->table($this->table);
    
    // Use batch insert for better performance with large data
    return $builder->insertBatch([$data]);
  }

  public function getUpdate($key, $data)
  {
    $u_model = new Utils_Model();
    $data = $u_model->getSetArrayForSave($data, $this->table, $this->primaryKey);
    $data['NewsDate'] = $u_model->getJSonDateTimeToDate($data['NewsDate']);
    $builder = $this->db->table($this->table);
    return $builder->update($data, [$this->primaryKey => $key]);
  }

  public function getDelete($key)
  {
    $sql = "EXEC dbo.SP_DeleteNews :p1:";
    $this->db->query($sql, ['p1' => $key]);
    return ['result' => 'success'];
    //$builder = $this->db->table($this->table);
    //return $builder->delete([$this->primaryKey => $key]);
  }

  public function getLastCode()
  {
    return $this->last_code;
  }

  public function getUpdateVisit($key)
  {
    $sql = "UPDATE dbo.MT_News SET NewsVisit = ISNULL(NewsVisit,0) + 1 WHERE NewsCode = :code:";
    return $this->db->query($sql,['code'=>$key]);
  }

  public function getInsertReply($data)
  {
    $u_model = new Utils_Model();
    $code = $data['NewsCode'];
    $ip = null;
    $score = null;
    if (isset($data['GuestIP']))
    {
      $ip = $data['GuestIP'];
    }

    if (isset($data['NewsScore']))
    {
      $score = $data['NewsScore'];
    }
    
    

    //เช็ค IP ซ้ำ
    if (($ip) && ($score))
    {
      $sql = "SELECT TOP 1 LineOid FROM dbo.MT_NewsReply
        WHERE (NewsCode=:code:) AND (GuestIP=:ip:)
        AND isnull(NewsScore,0)<>0";
      $qry = $this->db->query($sql,['code'=>$code,'ip'=>$ip]);
      $out = $qry->getRowArray();
      if ($out){
        return false;
      }
    }



    // echo $code;
    // $data = $u_model->getSetArrayForSave($data,'MT_NewsReply',null); 
    // print_r($data);
    $builder = $this->db->table('MT_NewsReply');
    $insert_result = $builder->insert($data);
    
    // echo $code;    
    $sql = "SELECT AVG(ISNULL(NewsScore,0)) AS NewsScore FROM dbo.MT_NewsReply WHERE NewsCode = :p1:";
    $query = $this->db->query($sql,['p1'=>$code]);
    $out = $query->getRowArray();
    $score = $out['NewsScore'];
    $sql = "UPDATE dbo.MT_News SET NewsScore=:score: WHERE NewsCode=:code: AND IsScore=1; ";
    $query = $this->db->query($sql,['score'=>$score,'code'=>$code]);

    $sql = "UPDATE dbo.MT_News SET NewsScore=0 WHERE NewsCode=:code: AND IsScore=0; ";
    $query = $this->db->query($sql,['code'=>$code]);

    return $insert_result;    
  }

  public function getSelectReply($key,$active=null)
  {
    $builder = $this->db->table('MT_NewsReply');
    $builder->select('LineOid,CreateTime,NewsScore,Comments,GuestEmail,GuestName,IsActive');
    $builder->orderBy('CreateTime','DESC');
    $builder->Where($this->primaryKey,$key);
    if (! is_null($active))
    {
      $builder->Where("IsActive",$active);
    }
    $query = $builder->get();
    return $query->getResultArray();
  }

  public function getSendEmail($key)
  {
    $sql = "EXEC dbo.SP_NewsSendEmail :key:";
    $this->db->query($sql,['key'=>$key]);
  }

  public function getSendEmailResult()
  {
    $builder = $this->db->table('MT_NewsSendEmail');
    $builder->where('SendEmail',0)->orderBy('CreateTime')->orderBy('NewsCode','DESC');    
    $query = $builder->get();
    $data = $query->getResultArray();
    return $data;    
  }

  public function getSendEmailUpdate($oid)
  {
    $u_model = new Utils_Model();
    $sql = "UPDATE dbo.MT_NewsSendEmail SET SendEmail=1,SendEmailTime=getdate() WHERE LineOid = :p1:";
    return $this->db->query($sql,['p1'=>$oid]);
    // $builder = $this->db->table('MT_NewsSendEmail');
    // return $builder->update($data,['LineOid' => $oid]);
  }

  public function getListPublish2()
  {
    $sql = "SELECT DISTINCT a.NewsCategoryCode,
      a.NewsCategoryName
      FROM dbo.MT_NewsLineCategory a
      WHERE (IsCheck=1)
      AND (a.NewsCategoryCode IN (SELECT NewsCategoryCode FROM dbo.MT_NewsCategory WHERE (CategoryType='CATEGORY') AND (PublishStatus='PUBLISH')))
      ORDER BY a.NewsCategoryCode;";
    $qry = $this->db->query($sql);
    $data = $qry->getResultArray();
    $result = [];
    foreach($data as $value)
    {
      $n = $this->getNewsFromCategory($value['NewsCategoryCode']);
      if ($n)
      {
        $value['NewsCode'] = $n['NewsCode'];
        $value['NewsTitleTh'] = $n['NewsTitleTh'];
        $value['NewsTitleEn'] = $n['NewsTitleEn'];
        $value['ImgFileTh'] = $n['ImgFileTh'];
        $value['PublishStartTime'] = $n['PublishStartTime'];
        array_push($result,$value);
      }
    }
    return $result;
    
  }

  public function getNewsFromCategory($code)
  {
    $sql = "SELECT TOP 1 t1.EditTime
      ,t1.NewsCategoryCode
      ,t2.NewsCode
      ,t2.NewsTitleTh
      ,t2.NewsTitleEn
      ,t2.ImgFileTh
      ,t2.PublishStartTime
      FROM dbo.MT_NewsLineCategory t1
      INNER JOIN dbo.MT_News t2 ON t1.HeadCode=t2.NewsCode
      WHERE (t1.IsCheck = 1) AND 
      (t1.NewsCategoryCode = :p1:) AND 
      (t2.PublishStatus = 'PUBLISH')
      ORDER BY t1.EditTime DESC";
    $qry = $this->db->query($sql,['p1' => $code]);
    return $qry->getRowArray();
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
