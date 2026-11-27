<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Utils_Model;

class MT_Survey_Model extends Model
{
    protected $DBGroup = 'default';
    protected $schema = 'dbo';
    protected $table = 'MT_Survey';
    protected $primaryKey = 'SurveyCode';
    protected $tableLine = 'MT_SurveyAnswer';
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $useTimestamps = true;


    public function getList()
    {
        //SURVEY
        $sql = "SELECT * FROM dbo.VW_MT_Survey1 ORDER BY SurveyCode;";
        $query = $this->db->query($sql);
        $data = $query->getResultArray();
        for($i=0; $i<count($data); $i++)
        {
            $key = $data[$i]['SurveyCode'];
            $grp = $this->getListGroup($key);
            if ($grp){
                $data[$i]['group'] = $grp;
            }
        }
        return $data;
    }

    private function getListGroup($SurveyCode)
    {
        $sql = "SELECT * FROM dbo.VW_MT_Survey2 WHERE ParentCode=:p1:  ORDER BY GroupCode;";
        $query = $this->db->query($sql,['p1'=>$SurveyCode]);
        $data = $query->getResultArray();
        for($i=0; $i<count($data); $i++)
        {
            $key = $data[$i]['GroupCode'];
            $que = $this->getListQuestion($key);
            if ($que){
                $data[$i]['question'] = $que;
            }
        }
        return $data;
    }    

    private function getListQuestion($GroupCode)
    {
        $sql = "SELECT * FROM dbo.VW_MT_Survey3 WHERE ParentCode=:p1:  ORDER BY QuestionCode;";
        $query = $this->db->query($sql,['p1'=>$GroupCode]);
        $data = $query->getResultArray();
        for($i=0; $i<count($data); $i++)
        {
            $key = $data[$i]['QuestionCode'];
            $answer = $this->getLineAnswer($key);
            if ($answer){
                $data[$i]['answer'] = $answer;
            }

        }

        
        return $data;
    }

    private function getLineAnswer($key)
    {
        $sql = "SELECT LineOid,SurveyCode,Seq,AnswerText,AnswerCount,Score FROM dbo.MT_SurveyAnswer WHERE SurveyCode=:p1: ORDER BY Seq;";
        $query = $this->db->query($sql,['p1'=>$key]);
        return $query->getResultArray();
    } 

    public function getView($key)
    {
        //SURVEY
        $sql = "SELECT TOP 1 * FROM dbo.VW_MT_Survey1 WHERE SurveyCode = :p1: ORDER BY SurveyCode;";
        $query = $this->db->query($sql,['p1'=>$key]);
        $data = $query->getRowArray();
        $grp = $this->getListGroup($key);
        if ($grp){
            $data['group'] = $grp;
        }
        return $data;
    }

    public function getNew($surveyType=1,$parentCode=null)
    {
        $u_model = new Utils_Model;
        $result = [];
        if ($surveyType==1)
        {
            $result = $u_model->getNewRecord('VW_MT_Survey1', $this->schema);
            $result[$this->primaryKey] = $u_model->getGenCode($this->table);
            $result['SurveyType'] = 'SURVEY';
        }
        elseif ($surveyType==2)
        {
            $result = $u_model->getNewRecord('VW_MT_Survey2', $this->schema);
            $result['GroupCode'] = $u_model->getGenCode($this->table);
            $result['SurveyType'] = 'GROUP';
            $result['ParentCode'] = $parentCode;
        }
        elseif ($surveyType==3) {
            $result = $u_model->getNewRecord('VW_MT_Survey3', $this->schema);            
            $result['QuestionCode'] = $u_model->getGenCode($this->table);
            $result['SurveyType'] = 'QUESTION';
            $result['ParentCode'] = $parentCode;
            $result['AnswerType'] = "1";
            $result['IsRequire'] = 1;
        }
        elseif ($surveyType==4) {
            $result = $u_model->getNewRecord('MT_SurveyAnswer', $this->schema);
            $result['SurveyCode'] = $parentCode;
            $result['Seq'] = 0;
        }
        return $result;
    }

    private function SaveAnswer($data,$key)
    {
        $u_model = new Utils_Model();        
        $sql = "DELETE FROM dbo.MT_SurveyAnswer WHERE SurveyCode = :p1:";
        $this->db->query($sql,['p1'=>$key]);

        $builder = $this->db->table('MT_SurveyAnswer');
        $this->db->query($sql,['p1'=>$key]);
        foreach($data AS $value){
            $value['SurveyCode'] = $key;
            $value = $u_model->getSetArrayForSave($value,'MT_SurveyAnswer','LineOid');
            $builder->insert($value);
        }
        return $data;
    }

    private function SaveQuestion($data,$key)
    {
        $u_model = new Utils_Model();        
        $sql = "DELETE FROM dbo.MT_Survey WHERE ParentCode = :p1: AND SurveyType='QUESTION'";
        $this->db->query($sql,['p1'=>$key]);

        $builder = $this->db->table('MT_Survey');
        $this->db->query($sql,['p1'=>$key]);
        foreach($data AS $value){
            $value['SurveyCode'] = $value['QuestionCode'];
            $value['SurveyName'] = $value['QuestionName'];
            $value['SurveyText'] = $value['QuestionDetail'];
            $line = [];
            if (isset($value['answer']))
            {
                $line = $value['answer'];                
            }            
            $value = $u_model->getSetArrayForSave($value,'MT_Survey','SurveyCode');
            $builder->insert($value);
            if ($line){
                $this->SaveAnswer($line,$value['SurveyCode']);
            }                  
        }
        return $data;
    }    

    private function SaveGroup($data,$key)
    {
        $u_model = new Utils_Model();        
        $sql = "DELETE FROM dbo.MT_Survey WHERE ParentCode = :p1: AND SurveyType='GROUP'";
        $this->db->query($sql,['p1'=>$key]);

        $builder = $this->db->table('MT_Survey');
        foreach($data AS $value){
            $value['SurveyCode'] = $value['GroupCode'];
            $value['SurveyName'] = $value['GroupName'];
            $line = [];
            if (isset($value['question']))
            {
                $line = $value['question'];                
            }
            $value = $u_model->getSetArrayForSave($value,'MT_Survey','SurveyCode');
            $builder->insert($value);
            if ($line){
                $this->SaveQuestion($line,$value['SurveyCode']);
            }            
        }
        return $data;
    }        

    public function getInsert($data)
    {
        $u_model = new Utils_Model();
        if ($data[$this->primaryKey] == '(Auto)') {
            $data[$this->primaryKey] = $u_model->getGenCode($this->table);
        }

        $line = [];
        if (isset($data['group']))
        {
            $line = $data['group'];   
            unset($data['group']);
        }                    

        $data = $u_model->getSetArrayForSave($data,$this->table,$this->primaryKey);
        $key = $data[$this->primaryKey];
        $builder = $this->db->table($this->table);        
        $save_result = $builder->insert($data);
        
        if ($save_result){            
            // $sql = "DELETE FROM dbo.MT_Survey WHERE oid IN (SELECT oid from dbo.VW_MT_Survey where CTE_Order like :p1:)";
            // $this->db->query($sql,['p1'=> $key . "/%"]);
            // $sql = "DELETE FROM dbo.MT_SurveyAnswer WHERE SurveyCode IN (SELECT SurveyCode FROM dbo.MT_Survey)";
            // $this->db->query($sql);        
    
            if ($line){                
                $this->SaveGroup($line,$key);
            }
        }
        return $save_result;
    }

    public function getUpdate($key, $data)
    {
        $u_model = new Utils_Model();
        $line = [];
        if (isset($data['group']))
        {
            $line = $data['group'];
            unset($data['group']);                
        }

        $data = $u_model->getSetArrayForSave($data,$this->table,$this->primaryKey);
        $builder = $this->db->table($this->table);        
        $save_result = $builder->update($data, [$this->primaryKey => $key]);
        if ($save_result){
            // $sql = "DELETE FROM dbo.MT_Survey WHERE oid IN (SELECT oid from dbo.VW_MT_Survey where CTE_Order like :p1:)";
            // $this->db->query($sql,['p1'=> $key . "/%"]);
            // $sql = "DELETE FROM dbo.MT_SurveyAnswer WHERE SurveyCode IN (SELECT SurveyCode FROM dbo.MT_Survey)";
            // $this->db->query($sql);  


            if ($line){
                $this->SaveGroup($line,$key);
            }
        }
        return $save_result;       
    }

    public function getDelete($key)
    {
        $sql = "EXEC dbo.SP_DeleteSurvey :p1:;";
        return $this->db->query($sql,['p1'=>$key]);
    }

    public function getSaveAnswerGuest($data)
    {
        $u_model = new Utils_Model();
        $builder = $this->db->table('MT_SurveyAnswerGuest');
        $result = null;
        // $keycount = $u_model->getGuid();

        if (! is_array($data))
        {
            return $result;
        }

        $result = 0;

        // print_r($data);
        // return $result;

        foreach ($data AS $value)
        {
            // print_r($value);
            //หลายคำตอบ
            if (isset($value['AnswerCheck']))
            {

                if (is_array($value['AnswerCheck']))
                {
                    $arr = $value['AnswerCheck'];            
                    foreach ($arr AS $chk) 
                    {
                        $r = [
                            "QuestionCode" => $value["QuestionCode"],
                            "GuestEmail" => $value["GuestEmail"],
                            "GuestName" => $value["GuestName"],
                            "AnswerNum" => $chk];
                        $save_result = $builder->insert($r);
                        if ($save_result){
                            $sql = "EXEC dbo.SP_UpdateSurveyAnswer :p1:;";
                            $this->db->query($sql,['p1'=>$value['QuestionCode']]);                             
                            $result += 1;
                        }
                    }    
                }
                unset($value['AnswerCheck']);

            }
            else {
                if (isset($value['AnswerSeq']))
                {
                    $value['AnswerNum'] = $value['AnswerSeq'];
                    unset($value['AnswerSeq']);
                }

                if (isset($value['AnswerDateTime'] ))
                {
                    if ($value['AnswerDateTime'])
                    {
                        $value['AnswerDateTime'] = $u_model->getJSonDateTimeToDate($value['AnswerDateTime']);
                    }                    
                } 

                // print_r($value);                
                $save_result = $builder->insert($value);
                if ($save_result){
                    $sql = "EXEC dbo.SP_UpdateSurveyAnswer :p1:;";
                    $this->db->query($sql,['p1'=>$value['QuestionCode']]);                    
                    $result += 1;
                }
            }

        }

        //$result = $builder->insert($data);

        // if ($result)
        // {
        //     $sql = "EXEC dbo.SP_UpdateSurveyAnswer :p1:;";
        //     $this->db->query($sql,['p1'=>$data['QuestionCode']]);
        // }

        // echo $result;
        return $result;
    }

    public function getAnswerGuestEmail()
    {
        $sql = "SELECT DISTINCT GuestEmail 
            FROM dbo.MT_SurveyAnswerGuest
            WHERE isnull(IsSendEmail,0) = 0
            AND isnull(GuestEmail,'')<>''
            ORDER BY GuestEmail;";

        $qry = $this->db->query($sql);
        return $qry->getResultArray();
    }

    public function getAnswerGuestEmailUpd($email)
    {
        $sql = "UPDATE dbo.MT_SurveyAnswerGuest SET IsSendEmail=1,SendEmailTime=GETDATE() 
            WHERE GuestEmail=:p1: AND IsSendEmail=0";
        return $this->db->query($sql,['p1'=>$email]);
    }

    public function getAnswerGuestValue($SurveyCode)
    {
        // return $result;
        $sql = "SELECT DISTINCT GuestName,CreateTime,f1
            FROM dbo.VW_MT_SurveyAnswerGuest
            WHERE (SurveyCode = :p1:)
            ORDER BY GuestName,CreateTime";
        $qry = $this->db->query($sql,['p1' => $SurveyCode]);
        $data = $qry->getResultArray();
        for($i=0; $i<count($data); $i++)        
        {
            $s = $data[$i]['f1'] ;
            $data[$i]['ชื่อผู้ตอบ'] = $data[$i]['GuestName'];
            $data[$i]['เวลาที่ตอบ'] = $data[$i]['CreateTime'];
            

            $sql = "SELECT a.QuestionText,a.AnswerValue FROM dbo.VW_MT_SurveyAnswerGuest a
                WHERE (ISNULL(a.QuestionText,'') <> '') AND ( a.f1 = :p1:)
                ORDER BY a.QuestionText";
            $qry2 = $this->db->query($sql,['p1' => $s]);
            $data2 = $qry2->getResultArray();

            foreach($data2 AS $v){
                $data[$i][$v['QuestionText']] = $v['AnswerValue'];
            }

            unset($data[$i]['GuestName']);
            unset($data[$i]['CreateTime']);
            unset($data[$i]['f1']);

        }
        return $data;
    }

    public function getAnswerGuestValue2()
    {
        $sql = "SELECT * FROM dbo.VW_MT_SurveyAnswerGuest2 ORDER BY SurveyCode,SurveyGroupCode,QuestionCode,GuestEmail;";
        $query = $this->db->query($sql);
        return $query->getResultArray();       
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