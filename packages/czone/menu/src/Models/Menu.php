<?php

namespace Czone\Menu\Models;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected static  $_items = [];

    public static function addItems($new_items = [])
    {
        array_push(self::$_items, $new_items);

    }
    public static function getItems()
    {

        return self::$_items;

    }

    public static function checkAliasParentOrChild()
    {


    }
}