<?php

namespace App\Controllers;

// require 'vendor/autoload.php';

use CodeIgniter\RESTful\ResourceController;
// use Google\Analytics\Data\V1beta\BetaAnalyticsDataClient;
use Google\Analytics\Data\V1beta\DateRange;
use Google\Analytics\Data\V1beta\Dimension;
use Google\Analytics\Data\V1beta\Metric;
use Google\Analytics\Data\V1beta\MetricType;
use Google\Analytics\Data\V1beta\RunRealtimeReportResponse;

class RPT_Analytics extends BaseController
{

  private $property_id;

  public function __construct()
  {
    header('Content-Type: application/json; charset=utf-8');
  }

  public function getAnalytics()
  {
    putenv('GOOGLE_APPLICATION_CREDENTIALS=D:\xampp816\htdocs\googleAnlytics\TPSO-Web-GG-Analytics-60704ba436b9.json');

    $client = new BetaAnalyticsDataClient();

    // รับข้อมูล JSON และแปลงเป็นอาร์เรย์แบบแอสโซซิเอชเท่านั้น
    $data = json_decode(file_get_contents('php://input'), true);

    if (isset($data['start_date']) && isset($data['end_date'])) {
      $startDateTime = $data['start_date'];
      $endDateTime = $data['end_date'];
  
      // แสดงผลช่วงเวลาที่รับค่ามา
      //echo "ช่วงเวลาที่รับค่า: " . $startDateTime . " - " . $endDateTime . PHP_EOL;
  
      $response = $client->runReport([
          'property' => 'properties/' . $this->property_id,
          'dimensions' => [new Dimension(['name' => 'city'])],
          'metrics' => [new Metric(['name' => 'activeUsers'])],
          'dateRanges' => [
              new DateRange([
                  'start_date' => $startDateTime,
                  'end_date' => $endDateTime,
              ]),
          ],
      ]);
  
      // แสดงผลรายงาน
      //echo "Report result: " . PHP_EOL;
  
      foreach ($response->getRows() as $row) {
          echo $row->getDimensionValues()[0]->getValue()
              . " " . $row->getMetricValues()[0]->getValue() . PHP_EOL;
      }

      return $response;
  } else {
      $response = $client->runRealtimeReport([
          'property' => 'properties/' . $this->property_id,
          'dimensions' => [new Dimension(['name' => 'city'])],
          'metrics' => [new Metric(['name' => 'activeUsers'])],
      ]);
  
      // แสดงผลรายงานเรียลไทม์
      //echo "Realtime Report result: " . PHP_EOL;
  
      foreach ($response->getRows() as $row) {
          echo $row->getDimensionValues()[0]->getValue()
              . " " . $row->getMetricValues()[0]->getValue() . PHP_EOL;
      }
    
      return $response;
  }    

  }
}