<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;


class Module extends Model
{

    protected $table = 'tbl_modules';
    public  $timestamps = false;



    // start of getTopMenus
    public function getTopMenus($main_menu_name,$menu_name)
    {

        return  Module::join('tbl_menus', 'modules.id', '=', 'menus.module_id')
            ->where('name', $main_menu_name)
            ->where('menu_name', '<>', $menu_name)
            ->where('show_hide', 1)
            ->get()
            ->toArray();

    }// end of getTopMenus
}
