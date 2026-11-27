<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Utils_Model;

class MT_Faq_Model extends Model
{
    protected $DBGroup = 'default';
    protected $schema = 'dbo';
    protected $table = 'MT_Faq';
    protected $primaryKey = 'FaqCode';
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
        //     'FaqCode',
        //     'FaqName',
        //     'FaqDetail',
        //     'FaqAnswer',
        //     'Seq',
        //     'IsActive',
        //     'ParentCode',
        //     'FaqType',
        //     'PublishStartTime',
        //     'PublishEndTime',
        //     'PublishUserCode',
        //     'PublishStatus'
        // ];
        // $col = implode(',', $col);
        $tbl = 'VW_MT_Faq';
        $order = 'CTE_Order';
        $builder = $this->db->table($tbl);
        $builder->orderBy($order);
        $query = $builder->get();
        return $query->getResultArray();
    }

    public function getFront($code=null)
    {
        $tbl = 'VW_MT_FaqPublish';
        $order = 'CTE_Order';
        $sys_model = new SYS_Config_Model();
        $sys_data = $sys_model->getView("1"); 
        $order = $sys_data['FaqOrder'];

        $builder = $this->db->table($tbl);
        if (!is_null($code)) {
            $builder->where('FaqCode', $code);
          }        

        //เรียงตามวันที่เพิ่ม จากใหม่ไปเก่า
        if ($order==1)
        {
            $builder->orderBy('CTE_Order1','DESC');      
        }
        //เรียงตามวันที่เพิ่ม จากเก่าไปใหม่
        elseif ($order==2){
            $builder->orderBy('CTE_Order1');      
        }
        //เรียงตามวันที่เผยแพร่ จากใหม่ไปเก่า
        elseif ($order==3){
            $builder->orderBy('CTE_Order2','DESC');
        }    
        //เรียงตามวันที่เผยแพร่ จากเก่าไปใหม่
        elseif ($order==4){
            $builder->orderBy('CTE_Order2');
        }        
        //เรียงตามรหัส จากมากไปน้อย
        elseif ($order==5){
            $builder->orderBy('CTE_Order','DESC');
        }  
        //เรียงตามรหัส จากน้อยไปมากไป
        elseif ($order==6){
            $builder->orderBy('CTE_Order');
        }             

        $builder->orderBy($order);
        $query = $builder->get();
        return $this->createCteArray($query->getResultArray());    

    }

    private function createCteArray($arr)
    {
        $max_level = 0;
        foreach ($arr as $value) {
            if ($value["CTE_Level"] > $max_level) {
                $max_level =  $value["CTE_Level"];
            }
        }
        $level = $max_level;

        do {
            foreach ($arr as $value) {
                $cte_level = $value['CTE_Level'];
                $parentCode = $value['ParentCode'];

                if (($cte_level == $level) && ($level != 0)) {
                    $key = array_search($parentCode, array_column($arr, 'FaqCode'));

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
        foreach ($arr as $value) {
            $cte_level = $value['CTE_Level'];
            if ($cte_level == 0) {
                array_push($result, $value);
            }
        }

        unset($arr);
        return $result;
    }    

    public function getNew($isFagGroup=true,$isCategory=false)
    {
        $u_model = new Utils_Model;
        $result = $u_model->getNewRecord($this->table, $this->schema);
        $result[$this->primaryKey] = '(Auto)';
        $result['FaqGroup'] = $isFagGroup ? 'INDEX' : 'FAQ';
        $result['FaqType'] = $isCategory ? 'CATEGORY' : 'FAQ';
        return $result;
    }

    public function getInsert($data)
    {
        $u_model = new Utils_Model();
        if ($data[$this->primaryKey] == '(Auto)') {
            $data[$this->primaryKey] = $u_model->getGenCode($this->table);
        }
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
