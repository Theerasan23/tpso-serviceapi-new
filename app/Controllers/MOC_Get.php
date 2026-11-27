<?php
namespace App\Controllers;

use CodeIgniter\API\ResponseTrait;
use CodeIgniter\Controller;

class MOC_Get extends Controller
{
    use ResponseTrait;

    var $current_year,
        $domain = 'http://dataapi.moc.go.th/';

    public function __construct()
    {
        $this->current_year = date('Y');
    }

    public function cpig(): void
    {
        $url = $this->domain .'cpig-indexes?region_id=5&index_id=0000000000000000&from_year=1977&to_year='. $this->current_year;
        $this->_save('cpig', $url);
    }
    public function cpig_core(): void
    {
        $url = $this->domain .'cpig-indexes?region_id=5&index_id=9300000000000000&from_year=1986&to_year='. $this->current_year;
        $this->_save('cpig_core', $url);
    }
    public function cpip(): void
    {
        $url = $this->domain .'cpip-indexes?province_code=11&index_id=0000000000000000&from_year=2003&to_year='. $this->current_year;
        $this->_save('cpip', $url);
    }
    public function k(): void
    {
        $url = $this->domain .'k-indexes?index_id=C&from_month=1&to_month=12&from_year=1986&to_year='. $this->current_year;
        $this->_save('k', $url);
    }
    
    public function csi(): void
    {
        $url = $this->domain .'csi-indexes?index_id=0000000000000000&from_year=1996&to_year='. $this->current_year;
        $this->_save('csi', $url);
    }
    public function ppicpa(): void
    {
        $url = $this->domain .'ppi-cpa-indexes?index_id=0000000000000000&from_year=2016&to_year='. $this->current_year;
        $this->_save('ppicpa', $url);
    }
    public function cci(): void
    {
        $url = $this->domain .'cci-indexes?from_month=1&to_month=12&from_year=1986&to_year='. $this->current_year;
        $this->_save('cci', $url);
    }
    public function exi(): void
    {
        $url = $this->domain .'exi-indexes?index_id=0000000000000000&from_year=2001&to_year='. $this->current_year;
        $this->_save('exi', $url);
    }
    public function imi(): void
    {
        $url = $this->domain .'imi-indexes?index_id=0000000000000000&from_year=2001&to_year='. $this->current_year;
        $this->_save('imi', $url);
    }

    private function _save($datatype, $url)
    {
        $client = \Config\Services::curlrequest();
        $response = $client->request('GET', $url);
        $jsondata = $response->getBody();

        if ($response->getStatusCode() == 200)
        {
            $data = json_decode($jsondata, TRUE);
            print_r($data);
            if (isset($data[0]['index_id']) OR isset($data[0]['index_all']))
            {
                $db = \Config\Database::connect();
                $builder = $db->table('moc_'. $datatype);

                foreach ($data as $item)
                {
                    if ($builder->where($item)->countAllResults() === 0)
                    {
                        $builder->insert($item);
                    }
                }
            }
        }
    }
}