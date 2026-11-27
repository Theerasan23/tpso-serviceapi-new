<?php
namespace App\Controllers;

use CodeIgniter\Controller;

class MOC_Srv extends Controller
{
    var $year;

    public function __construct()
    {
        $this->year = date('Y');
    }

    public function indexes($datatype)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('moc_'. $datatype);
        $builder = $builder->orderBy('year','DESC')->orderBy('month','ASC');
        $qry = $builder->get();
        $data = $qry->getResultArray();

        if (in_array($datatype, ['cpig', 'cpig-core', 'cpip', 'csi', 'exi', 'imi', 'ppicpa']))
        {
            $data = array_map(function($item) {
                $item['price_index'] = (float) $item['price_index'];
                $item['mon'] = (float) $item['mon'];
                $item['yoy'] = (float) $item['yoy'];
                $item['aoa'] = (float) $item['aoa'];
                return $item;
            }, $data);
        }
        elseif ($datatype == 'cci')
        {
            $data = array_map(function($item) {
                $item['index_all'] = (float) $item['index_all'];
                $item['index_current'] = (float) $item['index_current'];
                $item['index_future'] = (float) $item['index_future'];
                return $item;
            }, $data);
        }
        elseif ($datatype == 'k')
        {
            $data = array_map(function($item) {
                $item['price_index'] = (float) $item['price_index'];
                return $item;
            }, $data);
        }

        usort($data, function($a, $b) {
            return $a['year'] - $b['year'];
        });

        header('Content-type: application/json; charset=utf-8');
        return $this->response->setJson($data);
        // print json_encode($data);
    }
}