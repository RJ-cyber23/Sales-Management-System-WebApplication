<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class SalesReadModel extends Model
{
    public function ReadSalesModel()
    {
        $read="SELECT total_mark_up,
                    total_cost,
                    total_unit_price
                    FROM VS_Products_Grand_Total
                    GROUP BY total_mark_up,
                            total_cost,
                            total_unit_price
                    ";
        $data = DB::select($read);

        return !empty($data) ? $data[0]:null;
    }
}