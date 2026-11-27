<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Utils_Model;

class MT_Document_Model extends Model
{
    protected $DBGroup = 'default';
    protected $schema = 'dbo';
    protected $table = 'MT_Document';
    protected $primaryKey = 'DocumentCode';
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $useTimestamps = true;

    // public function getList($offset=0,$rows=10)
    public function getList()
    {
        // $offset = $offset * $rows; 
        $tbl = 'VW_MT_Document';
        $order = 'CTE_Order';
        $col = 'Oid,
          EditSeq,
          PublishStartTime,
          DocumentCode,
          DocumentName,
          DocumentNameEn,
          DocumentType,
          ParentCode,
          LinkURL,
          PublishStatus,
          DocumentTypeName,
          ApiStatus';        
        $builder = $this->db->table($tbl);
        $builder->select($col)->orderBy($order);  //->limit($rows,$offset);
        $query = $builder->get();
        return $query->getResultArray();
    }

    public function getNew($isCategory=false)
    {
        $u_model = new Utils_Model;
        $result = $u_model->getNewRecord($this->table, $this->schema);
        $result[$this->primaryKey] = '(Auto)';
        $result['DocumentType'] = $isCategory ? 'CATEGORY' : 'DOCUMENT';
        $result['IsActive'] = 1;
        return $result;
    }

    /**
     * คอลัมน์ที่เพิ่มทีหลัง (สำหรับ API share) ซึ่งยังไม่มี ColumnLabelTh ใน VW_SYS_TableColumn
     * getSetArrayForSave() จึงกรองทิ้งเงียบ ๆ ทำให้บันทึกไม่ได้ — ใส่กลับเข้าไปเองที่นี่
     */
    private function addUnlabeledColumns(array $filtered, array $raw): array
    {
        if (array_key_exists('ApiStatus', $raw)) {
            $status = strtoupper(trim((string) $raw['ApiStatus']));
            if (in_array($status, ['ON', 'OFF'], true)) {
                $filtered['ApiStatus'] = $status;
            }
        }

        if (array_key_exists('DocumentAuthor', $raw)) {
            $authors = $raw['DocumentAuthor'];
            if (is_array($authors)) {
                $authors = implode(',', $authors);
            }
            $authors = trim((string) $authors);
            $filtered['DocumentAuthor'] = ($authors === '' || strtolower($authors) === 'null') ? null : $authors;
        }

        return $filtered;
    }

    public function getInsert($data)
    {
      //getInsert
        $u_model = new Utils_Model();
        if ($data[$this->primaryKey] == '(Auto)') {
            $data[$this->primaryKey] = $u_model->getGenCode($this->table);
        }
        $raw  = $data;
        $data = $u_model->getSetArrayForSave($data,$this->table,$this->primaryKey);
        $data = $this->addUnlabeledColumns($data, $raw);
        $builder = $this->db->table($this->table);
        return $builder->insert($data);

    }


    public function getUpdate($key, $data)
    {
        $u_model = new Utils_Model();
        // กรองข้อมูลผ่าน Utils (ซึ่งตอนนี้เรารู้แล้วว่ามันอาจจะยอมให้ UserCode ผ่านมาได้)
        $filteredData = $u_model->getSetArrayForSave($data, $this->table, $this->primaryKey);

        if (!empty($filteredData)) {
            $data = $this->addUnlabeledColumns($filteredData, $data);
        }

        // ตรวจสอบขั้นสุดท้ายก่อนส่งไป SQL Server
        // หาก Error ยังแจ้งชื่อ Column ไหนอีก ให้มาเช็คที่นี่หรือใน Controller ครับ
        unset($data['UserCode']); 

        $builder = $this->db->table($this->table);
        return $builder->update($data, [$this->primaryKey => $key]);
    }

    /*
    public function getUpdate($key, $data)
    {
        $u_model = new Utils_Model();
        $data = $u_model->getSetArrayForSave($data,$this->table,$this->primaryKey);
        $builder = $this->db->table($this->table);
        return $builder->update($data, [$this->primaryKey => $key]);
    }
        */

    public function getDelete($key)
    {
        $builder = $this->db->table($this->table);
        return $builder->delete([$this->primaryKey => $key]);
    }

    public function getView($key)
    {
      $tbl = "VW_MT_DocumentShow";
      $builder = $this->db->table($tbl);
      $query = $builder->getWhere([$this->primaryKey => $key]);
      return $query->getRowArray();
    }

    public function getFront($find=null)
    {
        $sql = "SELECT * FROM dbo.FT_MTDocumentFront(:p1:) ORDER BY CTE_Order;";
        $query = $this->db->query($sql,['p1'=>$find]);
        $out = $query->getResultArray();

        /*
        $col = 'Oid,CreateTime,DocumentCode,DocumentName,Detail,ParentCode,ImgFile,AttachFile,IsActive,'
        . 'PublishStatus,PublishStartTime,PublishEndTime,CTE_Level,CTE_Order';
        $tbl = 'VW_MT_DocumentPublish';
        $order = 'CTE_Order';
        $builder = $this->db->table($tbl);
        $builder->select($col);
        $builder->orderBy($order);
        $query = $builder->get();
        */

        return $this->createCteArray($out);

    }

    // VW_MT_DocumentPublish    
    private function createCteArray($arr)
    {
      $max_level = 0;
      foreach ($arr as $value){
        if ($value["CTE_Level"] > $max_level){
          $max_level =  $value["CTE_Level"];
        }
      }
      $level = $max_level;
  
      do {
        foreach($arr as $value) {
          $cte_level = $value['CTE_Level'];
          $parentCode = $value['ParentCode'];
  
          if (($cte_level == $level) && ($level != 0)) {
            $key = array_search($parentCode, array_column($arr, 'DocumentCode'));
  
            if ($key >= 0) {
              if (isset($arr[$key]['Sub'])) {
                array_push($arr[$key]['Sub'], $value);
              } else {
                $arr[$key]['Sub'] = [$value];
              }
            }
          }        
        }
  
        $level -= 1;
      } while ($level > 0);
  
      $result = [];
      foreach($arr as $value){
        $cte_level = $value['CTE_Level'];
        if ($cte_level==0){
          array_push($result,$value);
        }
      }
  
      unset($arr);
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
