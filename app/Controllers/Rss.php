<?php

namespace App\Controllers;
    
use CodeIgniter\RESTful\ResourceController;

     

class Rss extends ResourceController
{
    public function __construct()
    {
        header('Content-Type: application/json; charset=utf-8');
        
        
    }

    public function index()
    {
        $data = [
            [
                "name" => "Sanook ข่าวประจำวัน",
                "link" => "http://rssfeeds.sanook.com/rss/feeds/sanook/news.index.xml",
            ],
            [
                "name" => "Sanook ข่าวการเมือง",
                "link" => "http://rssfeeds.sanook.com/rss/feeds/sanook/news.politic.xml",
            ],
            [
                "name" => "Sanook ข่าวอาชญากรรม",
                "link" => "http://rssfeeds.sanook.com/rss/feeds/sanook/news.crime.xml",
            ],
            [
                "name" => "Sanook ข่าวต่างประเทศ",
                "link" => "http://rssfeeds.sanook.com/rss/feeds/sanook/news.world.xml",
            ],
            [
                "name" => "ข่าวเศรษฐกิจ",
                "link" => "http://rssfeeds.sanook.com/rss/feeds/sanook/news.economic.xml",
            ],
            [
                "name" => "ข่าวบันเทิง",
                "link" => "http://rssfeeds.sanook.com/rss/feeds/sanook/news.entertain.xml",
            ],
        ];
        return $this->respond($data);
 
    }

 

    

}
