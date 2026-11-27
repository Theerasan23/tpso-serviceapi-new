<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Utils_Model;

class MT_Question_Model extends Model
{
    protected $DBGroup = 'default';
    protected $schema = 'dbo';
    protected $table = 'MT_Question';
    protected $primaryKey = 'QuestionCode';
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $useTimestamps = true;

    public function getList()
    {
        $builder = $this->db->table($this->table);
        $builder->orderBy($this->primaryKey);
        $qry = $builder->get();
        $out = $qry->getResultArray();        
        for ($i=0; $i<count($out); $i++)
        {
            $key = $out[$i]['QuestionCode'];
            $anwser = $this->getSelectAnswer($key);
            if ($anwser)
            {
                $out[$i]['Answer'] = $anwser;
            }            
        }
        return $out;

    }

    public function getNew()
    {
        $u_model = new Utils_Model;
        $result = $u_model->getNewRecord($this->table, $this->schema);
        $result[$this->primaryKey] = '(Auto)';
        // $result[$this->primaryKey] = $u_model->getGenCode($this->table);
        if (isset($result['AnswerQty']))
        {
            unset($result['AnswerQty']);
        }

        if (isset($result['RatingAvg']))
        {
            unset($result['RatingAvg']);
        }  
        // $result['AnswerQty'] = 0;
        // $result['RatingAvg'] = 0;
        $result['PublishStartTime'] = $u_model->getDateTime();
        $result['PublishEndTime'] = '2099-12-31 23:59:59';
        $result['PublishStatus'] = 'PUBLISH';
        return $result;
    }

    public function getInsert($data)
    {
        $u_model = new Utils_Model();
        if ($data[$this->primaryKey] == '(Auto)') {
            $data[$this->primaryKey] = $u_model->getGenCode($this->table);
        }
        $code = $data[$this->primaryKey];
        $anwser = [];
        if (isset($data['Anwser']))
        {
            $anwser = $data['Anwser'];
            unset($data['Anwser']);
        }

        if (isset($data['AnswerQty']))
        {
            unset($data['AnswerQty']);
        }

        if (isset($data['RatingAvg']))
        {
            unset($data['RatingAvg']);
        }        

        $data = $u_model->getSetArrayForSave($data,$this->table,$this->primaryKey);        
        $builder = $this->db->table($this->table);
        $save_result = $builder->insert($data);
        if ($save_result)
        {
            $sql = "DELETE FROM dbo.MT_QuestionAnswer WHERE QuestionCode = :p1:";
            $this->db->query($sql,['p1'=>$code]);

            $builder2 = $this->db->table("MT_QuestionAnswer");
            foreach($anwser AS $value)
            {
                $value =  $u_model->getSetArrayForSave($value,"MT_QuestionAnswer",null);
                $value['QuestionCode'] = $code;
                $builder2->insert($value);
            }
        }
        return $save_result;
    }

    public function getUpdate($key, $data)
    {
        $u_model = new Utils_Model();

        $anwser = [];
        if (isset($data['Answer']))
        {
            $anwser = $data['Answer'];
            unset($data['Answer']);
        }
        // print_r($anwser);

        $data = $u_model->getSetArrayForSave($data,$this->table,$this->primaryKey);        
        $builder = $this->db->table($this->table);
        $save_result = $builder->update($data, [$this->primaryKey => $key]);
        if ($save_result)
        {
            $sql = "DELETE FROM dbo.MT_QuestionAnswer WHERE QuestionCode = :p1:";
            $this->db->query($sql,['p1'=>$key]);

            $builder2 = $this->db->table("MT_QuestionAnswer");
            foreach($anwser AS $value)
            {
                $value =  $u_model->getSetArrayForSave($value,"MT_QuestionAnswer",null);
                $value['QuestionCode'] = $key;
                $builder2->insert($value);
            }
        }
        return $save_result;        
    }

    public function getDelete($key)
    {
        $builder2 = $this->db->table("MT_QuestionAnswer");
        $builder2->delete([$this->primaryKey => $key]);

        $builder = $this->db->table($this->table);
        return $builder->delete([$this->primaryKey => $key]);
    }

    public function getView($key)
    {
        $builder = $this->db->table($this->table);
        $query = $builder->getWhere([$this->primaryKey => $key]);
        $data = $query->getRowArray();
        $data['Answer'] = [];
        $anwser = $this->getSelectAnswer($key);
        if ($anwser)
        {
            // print_r($anwser);
            $data['Answer'] = $anwser;
        }
        return $data;
    }

    public function getNewAnswer()
    {
        $u_model = new Utils_Model;
        $result = $u_model->getNewRecord("MT_QuestionAnswer", $this->schema);
        // $result[$this->primaryKey] = $key;
        $result['Seq'] = 0;
        $result['AnswerQty'] = 0;
        $result['Rating'] = 0;
        return $result;
    }    

    private function getSelectAnswer($key)
    {
        $builder = $this->db->table("MT_QuestionAnswer");
        $builder->orderBy("seq");
        $query = $builder->getWhere([$this->primaryKey => $key]);
        return $query->getResultArray();
    }

    public function getViewFront()
    {
        $builder = $this->db->table("VW_MT_QuestionFront");
        $query = $builder->get();
        $data = $query->getRowArray();
        if ($data)
        {
            $key = $data['QuestionCode'];
            $data['Answer'] = [];
            $anwser = $this->getSelectAnswer($key);
            if ($anwser)
            {
                $data['Answer'] = $anwser;
            }
        }
        return $data;
    }  

    public function getViewFrontAll()
    {
        $builder = $this->db->table("VW_MT_QuestionFrontAll");
        $builder->orderBy('PublishStartTime');
        $query = $builder->get();
        $data = $query->getResultArray();
        if ($data)
        {
            for($i=0; $i<count($data); $i++)
            {
                $key = $data[$i]['QuestionCode'];
                $data[$i]['Answer'] = [];
                $anwser = $this->getSelectAnswer($key);
                if ($anwser)
                {
                    $data[$i]['Answer'] = $anwser;
                }
            }
        }
        return $data;
    }  

    public function getViewFrontOld()
    {
        $builder = $this->db->table("VW_MT_QuestionFrontOld");
        $builder->orderBy('PublishStartTime');
        $query = $builder->get();
        $data = $query->getResultArray();
        if ($data)
        {
            for($i=0; $i<count($data); $i++)
            {
                $key = $data[$i]['QuestionCode'];
                $data[$i]['Answer'] = [];
                $anwser = $this->getSelectAnswer($key);
                if ($anwser)
                {
                    $data[$i]['Answer'] = $anwser;
                }
            }
        }
        return $data;
    }      

    public function getViewFrontVote()
    {
        $builder = $this->db->table("VW_MT_QuestionFrontVote");
        $builder->orderBy('PublishStartTime');
        $query = $builder->get();
        $data = $query->getResultArray();
        if ($data)
        {
            for($i=0; $i<count($data); $i++)
            {
                $key = $data[$i]['QuestionCode'];
                $data[$i]['Answer'] = [];
                $anwser = $this->getSelectAnswer($key);
                if ($anwser)
                {
                    $data[$i]['Answer'] = $anwser;
                }
            }
        }
        return $data;
    }      
        
    
    
    public function getAnswerGuest($data)
    {        
        $u_model = new Utils_Model;
        // $data = $u_model->getSetArrayForSave($data,"MT_QuestionAnswerGuest");        
        $builder = $this->db->table("MT_QuestionAnswerGuest");        
        $save_result = $builder->insert($data);
        if ($save_result)
        {
            $sql = "EXEC dbo.SP_UpdateQuestion :p1:;";
            $this->db->query($sql,['p1' => $data['QuestionCode']]);
        }
        return $save_result;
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
