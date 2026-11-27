<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Utils_Model;

class MT_Template_Model extends Model
{
    protected $DBGroup = 'default';
    protected $schema = 'dbo';
    protected $table = 'MT_Template';
    protected $primaryKey = 'TemplateID';
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $useTimestamps = true;

    public function getList()
    {
      $col = "oid,TemplateID,TemplateName,IsCurrent";
      $builder = $this->db->table($this->table);      
      $builder->select($col)->orderBy($this->primaryKey);
      $qry = $builder->get();
      $out1 = $qry->getResultArray();

      $col = "oid,LayoutID,LayoutName,LayoutNameTh,LayoutImg,Seq";
      $builder2 = $this->db->table("MT_TemplateLayout");      
      $builder2->select($col)->orderBy("seq");
      $qry = $builder2->get();
      $out2 = $qry->getResultArray();

      $result = ['template'=>$out1, 'layout'=>$out2];
      return $result;
    }    

    public function getView($key)
    {
        $builder = $this->db->table($this->table);
        $query = $builder->getWhere([$this->primaryKey => $key]);
        return $query->getRowArray();
    }    

    public function getFront()
    {
      $sql = "SELECT TOP 1 t1.Oid AS id
        ,t1.TemplateID AS currentID
        ,t1.CreateTime AS createdAt
        FROM dbo.MT_Template t1
        WHERE t1.IsCurrent = 1
        ORDER BY t1.TemplateID;";
      $query = $this->db->query($sql);
      $data = $query->getRowArray();
      //$data['sort_element'] = [1,2,3,4,5,6,7,8,9,10];
      $data['sort_element'] = $this->getSortElement();
      return $data;      
    }

    public function getSortElement()
    {
      $builder = $this->db->table('MT_TemplateLayout');
      $builder->select('LayoutID')->orderBy('Seq');
      $qry = $builder->get();
      $out = $qry->getResultArray(); 
      $result = [];
      for($x=0; $x<count($out); $x++){
        //$result += $qry[$x]['LayoutID'];
        array_push($result,$out[$x]['LayoutID']);
      }
      return $result;
    }

  
    public function getUpdateLayout($data)
    {
      $u_model = new Utils_Model();
      // $template = $data['template'];
      $save_result = 0;


      // $builder = $this->db->table($this->table);
      // foreach($template AS $value)
      // {
      //   $value = $u_model->getSetArrayForSave($value,$this->table,$this->primaryKey);
      //   if (isset($value['oid'])) { unset($value['oid']); }
      //   if (isset($value['TemplateName'])) { unset($value['TemplateName']); }

      //   $key = $value['TemplateID'];        
      //   $chk_result = $builder->update($value, [$this->primaryKey => $key]);
      //   if ($chk_result) { $save_result =+ 1;}
      // }

      $layout = $data['layout'];
      $builder = $this->db->table('MT_TemplateLayout');
      foreach($layout AS $value)
      {
        $value = $u_model->getSetArrayForSave($value,'MT_TemplateLayout','LayoutID');
        if (isset($value['oid'])) { unset($value['oid']); }
        if (isset($value['LayoutName'])) { unset($value['LayoutName']); }
        if (isset($value['LayoutNameTh'])) { unset($value['LayoutNameTh']); }
        if (isset($value['LayoutImg'])) { unset($value['LayoutImg']); }

        $key = $value['LayoutID'];
        $chk_result = $builder->update($value, ['LayoutID' => $key]);
        if ($chk_result) { $save_result =+ 1;}
      }
      
      return $save_result;
    } 

    public function getUpdate($key, $data)
    {
        $u_model = new Utils_Model();
        $data = $u_model->getSetArrayForSave($data,$this->table,$this->primaryKey);        
        $builder = $this->db->table($this->table);
        return $builder->update($data, [$this->primaryKey => $key]);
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