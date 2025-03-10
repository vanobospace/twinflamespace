<?php

namespace App\Http\Controllers;

use App\Models\UkrainianArea;
use App\Models\UkrainianCity;
use App\Models\UkrainianNovaPoshtaCity;
use Daaner\NovaPoshta\Models\Address;

class NovaPoshtaController extends Controller
{
    public function updateAreas()
    {
        $adr = new Address();
        $area = $adr->getAreas();

        foreach ($area['result'] as $item) {
            UkrainianArea::updateOrCreate(['Description' => $item['Description']], $item);
        }
        return $area;
    }

    public function updateNovaPoshtaCities()
    {
        $adr = new Address();
        $adr->setLimit(10000);
        $cities = $adr->getCities();

        foreach ($cities['result'] as $item) {

            UkrainianNovaPoshtaCity::updateOrCreate(['CityID' => $item['CityID']], $item);
        }
        return $cities;
    }


    public function updateUkrainianCities()
    {

        $adr = new Address();
        for ($i = 120; $i <= 185; $i++) {
            dump($i);
            $adr->setPage($i);
            $cities = $adr->getSettlements();
            foreach ($cities['result'] as $item) {
                UkrainianCity::updateOrCreate(['Ref' => $item['Ref']], $item);
            }
        }

        dd('ok');
    }
}
