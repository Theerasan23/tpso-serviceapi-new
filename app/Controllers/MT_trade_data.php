<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class MT_trade_data extends ResourceController
{
    public function __construct()
    {
        header('Content-Type: application/json; charset=utf-8');
    }

    //GET
    public function index()
    {
        // Define the data directly in arrays
        $data = [
            "lists" => [
                [
                    "titleTh" => "การส่งออก",
                    "titleEn" => "Export",
                    "subTitleTh" => "*ข้อมูลเทียบกับปีก่อนหน้า",
                    "subTitleEn" => "*Data compared to the previous year",
                    "firstValue" => "25,720.6",
                    "firstDiff" => "+15.2%",
                    "disableSecond" => false,
                    "secondValue" => "171,010.6",
                    "secondDiff" => "+3.8%",
                    "icon" => "up",
                    "firstStatus" => "up",
                    "secondStatus" => "up",
                    "downColor" => "text-red-500",
                    "upColor" => "text-green-500",
                ],
                [
                    "titleTh" => "การนำเข้า",
                    "titleEn" => "Import",
                    "subTitleTh" => "*ข้อมูลเทียบกับปีก่อนหน้า",
                    "subTitleEn" => "*Data compared to the previous year",
                    "firstValue" => "27,093.8",
                    "firstDiff" => "+13.1%",
                    "disableSecond" => false,
                    "secondValue" => "177,626.5",
                    "secondDiff" => "+4.4%",
                    "icon" => "up",
                    "firstStatus" => "up",
                    "secondStatus" => "up",
                    "downColor" => "text-red-500",
                    "upColor" => "text-green-500",
                ],
                [
                    "titleTh" => "ดุลการค้า",
                    "titleEn" => "Trade Balance",
                    "subTitleTh" => "",
                    "subTitleEn" => "",
                    "firstValue" => "-1,373.2",
                    "firstDiff" => "",
                    "disableSecond" => false,
                    "secondValue" => "-6,615.9",
                    "secondDiff" => "",
                    "icon" => "down",
                    "firstStatus" => "down",
                    "secondStatus" => "down",
                    "downColor" => "text-red-500",
                    "upColor" => "text-green-500",
                ],
            ],
            "heading" => [
                [
                    "titleTh" => "หน่วย : ล้านดอลลาร์สหรัฐ",
                    "titleEn" => "Unit : Million US Dollars",
                ],
                [
                    "titleTh" => "เดือนกรกฎาคม 2567",
                    "titleEn" => "July 2024",
                ],
                [
                    "titleTh" => "ช่วงมกราคม - กรกฎาคม 2567",
                    "titleEn" => "January - July 2024",
                ],
            ],
        ];

        // Send the response as JSON
        return $this->respond($data);
    }
}
