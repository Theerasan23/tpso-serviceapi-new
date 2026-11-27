<?php

namespace App\Models;

use CodeIgniter\Model;

class Utils_Model extends Model 
{
  protected $DBGroup = 'default';
  protected $returnType = 'array';

  public function getGuid(){
    $sql = "SELECT NEWID() AS f_guid";
    $query = $this->db->query($sql);
    $data = $query->getRowArray();
    return $data['f_guid'];
  }

  public function getDateTime(){
    $sql = "SELECT CONVERT(VARCHAR(19),GETDATE(),121) AS f_dte";
    $query = $this->db->query($sql);
    $data = $query->getRowArray();
    return $data['f_dte'];
  }

  public function getDate(){
    $sql = "SELECT CONVERT(VARCHAR(10),GETDATE(),121) AS f_dte";
    $query = $this->db->query($sql);
    $data = $query->getRowArray();
    return $data['f_dte'];
  }  

  public function getNewRecord($tbl,$schema=null){
    $sql = "SELECT ColumnName FROM dbo.VW_SYS_TableColumn WHERE SchemaName=:p2: AND TableName = :p1: ORDER BY ColumnPosition";
    $query = $this->db->query($sql,['p1'=>$tbl,'p2'=>$schema]);
    $flds = $query->getResultArray();
    $dte = $this->getDateTime();
    $arr = [];
    // $data = $this->getOpenSysUtils();

    // $data['IsActive'] = true;
    // $data['PublishStartTime'] = date('Y-m-d H:i:s');
    // $data['PublishEndTime'] = '2999-12-31 23:59:59';
    // $data['PublishStatus'] = 'PUBLISH';
    foreach ($flds as $fld){
      $col_name = $fld['ColumnName'];
      if ($col_name == 'Oid'){
        $arr += ['Oid' => $this->getGuid()];
      }
      elseif ($col_name == 'TxnOid'){
        $arr += ['TxnOid' => $this->getGuid()];
      }       
      elseif ($col_name == 'LineOid'){
        $arr += ['LineOid' => $this->getGuid()];
      }      
      elseif ($col_name == 'CreateTime'){
        $arr += ['CreateTime' => $dte];
      }
      elseif ($col_name == 'EditTime'){
        $arr += ['EditTime' => $dte];
      } 
      elseif ($col_name == 'EditSeq'){
        $arr += ['EditSeq' => 0];
      }
      elseif ($col_name == 'IsActive'){
        $arr += ['IsActive' => 1];
      }
      elseif ($col_name == 'PublishStartTime'){
        $arr += ['PublishStartTime' => $dte];
      }
      elseif ($col_name == 'PublishEndTime'){
        $arr += ['PublishEndTime' => '2999-12-31 23:59:59'];
      }
      elseif ($col_name == 'PublishStatus'){
        $arr += ['PublishStatus' => 'PUBLISH'];
      }                                            
      else{
        $arr += [$col_name => null];
      }      
    }
    return $arr;
  }
  
  public function getLabel($tbl,$schema=null,$col=null){
    if (is_null($schema)){
      $schema='dbo';
    }

    $sql = "SELECT ColumnName,ColumnLabelTh,ColumnLabelEn,ColumnDataType FROM dbo.VW_SYS_TableColumn "
      . " WHERE SchemaName=:p2: AND TableName=:p1: AND (NOT ColumnLabelTh IS NULL)"
      . " ORDER BY ColumnPosition";
    // echo $sql;
    $query = $this->db->query($sql,['p1'=>$tbl,'p2'=>$schema]);
    //echo $tbl;
    $c = count($query->getResultArray());
    
    $result = [];
    $arr_label = null;    

    //แสดงทุก Column
    if (is_null($col)){
      // echo $c;
      $result = $query->getResultArray();    
    }

  
    else {   //แสดงบาง Column $col = "fed1,fed2,fed3"
      // $col = strtoupper($col);
      $col = str_replace(" ","",$col);
      $arr_col = explode(",", $col);
      $arr_label = $query->getResultArray();

      foreach($arr_col as $s){
        $key = array_search($s, array_column($arr_label, 'ColumnName'));
        
        if ($key>=0){
          $c = $arr_label[$key];
          array_push($result,$c);         
        }
      }


    }
      // print_r($result);
      return $result;    
  }
  
  public function getFlagTable($tbl,$schema=null){
    $flg = $schema . "." . $tbl;
    $sql = "SELECT FGCode,FGName FROM " . $flg . " ORDER BY Seq";
    $query = $this->db->query($sql);
    return $query->getResultArray();
  }    

  public function getMessage($key=null){
    $sql = 'SELECT * FROM dbo.FN_GetMessage(:p1:);';
    $query = $this->db->query($sql,['p1'=>$key]);
    return $query->getResultArray();
  }

  public function getGenCode($key){
    $sql = 'EXEC dbo.SP_GenCode :p1:';
    // echo $sql;
    $query = $this->db->query($sql,['p1'=>$key]);

    $sql2 = "SELECT TOP 1 LastCode FROM dbo.SYS_GenCodeLine WHERE SysCode = :p1: ORDER BY LastTime DESC;";
    $query2 = $this->db->query($sql2,['p1'=>$key]);

    $data = $query2->getRowArray();
    //echo count($data);
    if (count($data) > 0)
    {
      return $data['LastCode'];
    }
    else{
      return null;
    }
    
  }


  public function getJSonDateTimeToDate($pValue){
    $s = date( 'Y-m-d H:i:s' ,strtotime($pValue));
    $sql = 'SELECT dbo.FN_JSONConvertDateTime(:p1:) AS f_value;';
    $query = $this->db->query($sql,['p1'=>$s]); 
    $data = $query->getRowArray();
    return $data['f_value'];   

    //$datetime = new DateTime('2022-02-28 13:45:00');
    //$timestamp = $datetime->format('U');
    //echo $timestamp;

    //$s = date( 'Y/m/d H:i:s' ,strtotime($jsonDateTime));
    //$s = date( 'U' ,strtotime($jsonDateTime));
    //$datetime = new DateTime($s);
    //$timestamp = $datetime->format('U');
    //return $s;

  }

  public function getSetArrayForSave($pArr,$tbl=null,$primaryKey=null){
    $result = [];
    if (is_null($tbl)) {$tbl = '';}
    if (is_null($primaryKey)) {$primaryKey = '';}
    $colArr = $this->getLabel($tbl);   

    foreach($pArr as $key => $value){
      if (!is_object($value) || !is_array($value)) {        

        $found_key = array_search($key, array_column($colArr, 'ColumnName'));
        if ($found_key !== false) {          
          $colDataType = $colArr[$found_key]['ColumnDataType'];          

          if (strtolower($value) == 'null') {
            $value = null;
          }
          
          if ($key == 'CreateTime' || $key == 'PublishStartTime') 
          {
            if (is_null($value)) {
              $value = $this->getDateTime();
            }
            $value = $this->getJSonDateTimeToDate($value);
          }         
          elseif ($key == 'EditTime') {
            $value = $this->getDateTime();
            $value = $this->getJSonDateTimeToDate($value);
          } 
          elseif ($key == 'PublishEndTime') {
            if (is_null($value)) {
              $value = '2999-12-31 23:59:59';
            }
            $value = $this->getJSonDateTimeToDate($value);
          } 
          elseif ($key == 'Oid' && is_null($value)) {
            $value = $this->getGuid();
          } 
          elseif ($key == 'LineOid' && is_null($value)) {
            $value = $this->getGuid();
          } 
          elseif ($key == $primaryKey && $value == '(Auto)') {
            $value = $this->getGenCode($tbl);
          }  
          else {            
            
            if (is_null($value)){
              $value = null;
            }
            elseif ($value=="")
            {
              $value = null;
            }
            elseif ($colDataType == 'datetime'){
               $value = $this->getJSonDateTimeToDate($value);
            }
          }


          $result += [$key => $value];
        }
      }    
    }

    
    return $result;
  }

  //PUT
  public function getLogUserUpdate($ucode,$logtype,$table,$key=null,$rowname=null)
  {
    $sql = "EXEC dbo.SP_LOGUserUpd :p1:,:p2:,:p3:,:p4:,:p5:;";
    return $this->db->query($sql,['p1'=>$ucode,'p2'=>$logtype,'p3'=>$table,'p4'=>$key, 'p5'=>$rowname]);
  }  

}