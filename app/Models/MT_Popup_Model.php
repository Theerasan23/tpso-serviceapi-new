<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Utils_Model;

class MT_Popup_Model extends Model
{
    protected $DBGroup = 'default';
    protected $schema = 'dbo';
    protected $table = 'MT_Popup';
    protected $primaryKey = 'PopupCode';
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $useTimestamps = true;

    public function getList()
    {

      // $col = [
      //   'Oid',          
      //   'PopupCode',     
      //   'PopupName',
      //   'PopupDesign',
      //   'PopupContent',
      //   'PageDisplay',
      //   'PublishStartTime',
      //   'PublishEndTime',
      //   'PublishUserCode'
      // ];
      // $col = implode(',', $col);

      $builder = $this->db->table($this->table);
      // $builder->select($col);
      $builder->orderBy($this->primaryKey);
      $query = $builder->get();
      return $query->getResultArray();
    }    

    public function getFront()
    {
      $sql = "SELECT * FROM dbo.VW_MT_PopupFront ORDER BY IsCurrent DESC,PopupCode";
      $query = $this->db->query($sql);
      $data = $query->getResultArray();
      // for ($i=0; $i<count($data); $i++)
      // {
      //   if ($data[$i]['LinkURL'])
      //   {
      //     $data[$i]['LinkURL'] = str_replace(" ","",$data[$i]['LinkURL']);
      //     $link = explode(",",$data[$i]['LinkURL']);
      //     unset($data[$i]['LinkURL']);
      //     $data[$i]['LinkURL'] = $link;
      //   }
      // }
      return $data;      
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
      if ($data[$this->primaryKey] == '(Auto)')
      {
        $data[$this->primaryKey] = $u_model->getGenCode($this->table);
      }       
      $data = $u_model->getSetArrayForSave($data,$this->table,$this->primaryKey);
      if ($data['IsCurrent'] == 1){
        $sql = "UPDATE dbo.MT_Popup SET IsCurrent=0 WHERE PopupCode <> :p1:";
        $this->db->query($sql,['p1'=>$data[$this->primaryKey]]);
      }
      $builder = $this->db->table($this->table);
      return $builder->insert($data);
    }
  
    public function getUpdate($key, $data)
    {
      $u_model = new Utils_Model();
      $data = $u_model->getSetArrayForSave($data,$this->table,$this->primaryKey);      
      if ($data['IsCurrent'] == 1){
        $sql = "UPDATE dbo.MT_Popup SET IsCurrent=0 WHERE PopupCode <> :p1:";
        $this->db->query($sql,['p1'=>$data[$this->primaryKey]]);
      }      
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