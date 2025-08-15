<?php

namespace App\Imports;

use App\Models\Shipping_country;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class Shipping_countryImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */

    public function model(array $row)
    {
//        dd($row);
        return new Shipping_country([
            'country'     => $row['country'],
            'zone_column'    => $row['zone_column']
        ]);
    }
}
