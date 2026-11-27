<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Utils_Model;



class MT_KidKahNews_Model extends Model
{
  protected $DBGroup = 'default';
  protected $schema = 'dbo';
  protected $table = 'VW_MT_NewsKidKah';
  // protected $primaryKey = 'NewsCode';
  protected $returnType = 'array';
  protected $useSoftDeletes = false;
  protected $useTimestamps = true;


  public function getList($date1 = null, $date2 = null, $limit = null, $page = null)
  {

    //แสดง error
    ini_set('display_errors', 1);

    $result = [];
    if (is_null($date1)) {
      $date1 = '1901-01-01'; // กำหนดค่าเริ่มต้นสำหรับ date1
    }

    if (is_null($date2)) {
      $date2 = '2999-12-31'; // กำหนดค่าเริ่มต้นสำหรับ date2
    }

    if ($date1 > $date2) {
      $result["page_count"] = 0;
      return $result; // ถ้า date1 มากกว่า date2 ให้รีเทิร์น array ว่าง
    }

    $limit = is_null($limit) ? 1000000 : (int) $limit; // แปลงเป็นจำนวนเต็ม
    $page = is_null($page) ? 0 : (int) $page; // แปลงเป็นจำนวนเต็ม
    $offset = $limit * $page; // คำนวณ offset

    // ปรับปรุงคำสั่ง SQL โดยใช้การแทนที่ตัวแปรโดยตรง
    $sql = "SELECT NewsCode, publish_from, publish_to, news_title_th, news_detail_th, kk_cover, kk_owner, new_date FROM " . $this->schema . "." . $this->table
      . " WHERE publish_from BETWEEN '{$date1}' AND '{$date2}' ORDER BY NewsCode OFFSET {$offset} ROWS FETCH NEXT {$limit} ROWS ONLY;";
    $query = $this->db->query($sql); // ส่งคำสั่ง SQL ไปที่ฐานข้อมูล
    $result["data"] = $query->getResultArray(); // รับผลลัพธ์เป็น array

    //นับจำนวน
    $sql = "SELECT count(NewsCode)  AS cnt FROM " . $this->schema . "." . $this->table
    . " WHERE publish_from BETWEEN '{$date1}' AND '{$date2}' ";
    $query2 = $this->db->query($sql); // ส่งคำสั่ง SQL ไปที่ฐานข้อมูล
    $count_record = $query2->getRow()->cnt;
    $page_count = ceil($count_record / $limit); // คำนวณจำนวน Page ที่แสดง
    $result["page_count"] = $page_count;




    // // นับจำนวนแถวทั้งหมด   //SQLSERVER
    // $count_sql = "SELECT COUNT(*) AS cnt FROM " . $this->schema . "." . $this->table
    //   . " WHERE publish_from BETWEEN '{$date1}' AND '{$date2}';";
    // $count_query = $this->db->query($count_sql);
    // $count_result = $count_query->getRowArray();
    // $count = isset($count_result['cnt']) ? (int) $count_result['cnt'] : 0;

    // $result['count'] = $count;




    return $result;
  }






  public function _getList($date1 = null, $date2 = null)  // ของเก่า
  {
    exit();
    $result = [];
    if (is_null($date1)) {
      $date1 = '1901-01-01';  //date('Y-m-d'); //
    }

    if (is_null($date2)) {
      $date2 = '2999-12-31';  //date('Y-m-d'); //;
    }

    if ($date1 > $date2) {
      return $result;
    }

    // echo $date1;

    $sql = "SELECT NewsCode,publish_from,publish_to,news_title_th,news_detail_th,kk_cover,kk_owner,new_date FROM " . $this->schema . "." . $this->table
      . " WHERE publish_from BETWEEN :p1: AND :p2: ORDER BY NewsCode;";

    // echo $sql;      
    $query = $this->db->query($sql, ['p1' => $date1, 'p2' => $date2]);
    // $builder = $this->db->table($this->table);
    // $builder->orderBy($this->primaryKey);
    // $query = $builder->get();
    $result = $query->getResultArray();
    return $result;
  }


















  //   public function getView($key)
  //   {
  //     $builder = $this->db->table($this->table);
  //     $builder->limit(1);
  //     $query = $builder->getWhere([$this->primaryKey => $key]);   
  //     return $query->getRowArray();    
  //   }

  //   public function getNew()
  //   {
  //     $u_model = new Utils_Model;
  //     $result = $u_model->getNewRecord($this->table, $this->schema);
  //     return $result;
  //   }

  //   public function getInsert($data)
  //   {
  //     $builder = $this->db->table($this->table);
  //     return $builder->insert($data);
  //   }

  //   public function getUpdate($key, $data)
  //   {
  //     $builder = $this->db->table($this->table);
  //     return $builder->update($data, [$this->primaryKey => $key]);
  //   }

  //   public function getDelete($key)
  //   {
  //     $builder = $this->db->table($this->table);
  //     return $builder->delete([$this->primaryKey => $key]);
  //   }
  // 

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
