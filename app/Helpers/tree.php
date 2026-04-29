<?php

use Illuminate\Support\Facades\DB;

if (!function_exists('accountGroupTree')) {

    function accountGroupTree($parent = 0, $spacing = '-', $category_tree_array = [], $sp = 1)
    {

        $categories = DB::table('ledgers')
            ->select('id','name','parent_guid','is_default','nature')
            ->where('parent_guid', $parent)
            ->where('is_ledger', 0)
            ->orderBy('id')
            ->get();

        foreach ($categories as $row) {

            $name = $sp ? $spacing.$row->name : $row->name;

            $category_tree_array[] = [
                "id" => $row->id,
                "ledger" => $row->name,
                "default_ledger" => $row->is_default,
                "parent_guid" => $row->parent_guid,
                "nature" => $row->nature,
                "name" => $name
            ];

            $category_tree_array = accountGroupTree(
                $row->id,
                '&nbsp;&nbsp;&nbsp;' . $spacing . '&nbsp;&nbsp;',
                $category_tree_array,
                $sp
            );
        }

        return $category_tree_array;
    }
}


if (!function_exists('accountGroupTreeExcept')) {

    function accountGroupTreeExcept($parent = 0, $spacing = '-', $category_tree_array = [], $sp = 1)
    {

        $categories = DB::table('ledgers')
            ->select('id','name','parent_guid','is_default','nature')
            ->where('parent_guid', $parent)
            ->whereNotIn('id',[14,18,21])
            ->where('is_ledger',0)
            ->orderBy('id')
            ->get();

        foreach ($categories as $row) {

            $name = $sp ? $spacing.$row->name : $row->name;

            $category_tree_array[] = [
                "id"=>$row->id,
                "ledger"=>$row->name,
                "default_ledger"=>$row->is_default,
                "parent_guid"=>$row->parent_guid,
                "nature"=>$row->nature,
                "name"=>$name
            ];

            $category_tree_array = accountGroupTreeExcept(
                $row->id,
                '&nbsp;&nbsp;&nbsp;'.$spacing.'&nbsp;&nbsp;',
                $category_tree_array,
                $sp
            );
        }

        return $category_tree_array;
    }
}


if (!function_exists('accountGroupTreeLedger')) {

    function accountGroupTreeLedger($parent = 0, $spacing = '-', $category_tree_array = [], $sp = 1)
    {

        $categories = DB::table('ledgers')
            ->select('id','name','parent_guid','is_default','nature')
            ->where('parent_guid', $parent)
            ->orderBy('id')
            ->get();

        foreach ($categories as $row) {

            $name = $sp ? $spacing.$row->name : $row->name;

            $category_tree_array[] = [
                "id"=>$row->id,
                "ledger"=>$row->name,
                "default_ledger"=>$row->is_default,
                "parent_guid"=>$row->parent_guid,
                "nature"=>$row->nature,
                "name"=>$name
            ];

            $category_tree_array = accountGroupTreeLedger(
                $row->id,
                '&nbsp;&nbsp;&nbsp;'.$spacing.'&nbsp;&nbsp;',
                $category_tree_array,
                $sp
            );
        }

        return $category_tree_array;
    }
}

if (!function_exists('accountGroupTreeLedgerExcel')) {

    function accountGroupTreeLedgerExcel($parent = 0, $spacing = '-', $category_tree_array = [], $sp = 1)
    {

        $categories = DB::table('ledgers')
            ->select('id','name','parent_guid','is_default','nature','code','is_ledger')
            ->where('parent_guid', $parent)
            ->orderBy('id')
            ->get();

        foreach ($categories as $row) {

            $category_tree_array[] = [
                "id"=>$row->id,
                "ledger"=>$row->name,
                "default_ledger"=>$row->is_default,
                "parent_guid"=>$row->parent_guid,
                "nature"=>$row->nature,
                "name"=>$row->name,
                "group_code"=>$row->code,
                "is_ledger"=>$row->is_ledger
            ];

            $category_tree_array = accountGroupTreeLedgerExcel(
                $row->id,
                $spacing,
                $category_tree_array,
                $sp
            );
        }

        return $category_tree_array;
    }
}

if (!function_exists('accountGroupTreeOnly')) {

    function accountGroupTreeOnly($parent = 0, $spacing = '-', $category_tree_array = [], $sp = 1)
    {

        $query = DB::table('ledgers')
            ->select('id','name','parent_guid','is_default','nature')
            ->where('parent_guid', $parent)
            ->where('is_ledger', 0);

        if ($parent == 0) {
            $query->whereIn('id', [
                1,2,3,5,6,7,8,9,10,11,12,13,17,4,15,16,19,20,21,22,23,26,29,30,32,31
            ]);
        }

        $categories = $query->orderBy('id')->get();

        foreach ($categories as $row) {

            $name = $sp ? $spacing.$row->name : $row->name;

            $category_tree_array[] = [
                "id" => $row->id,
                "ledger" => $row->name,
                "default_ledger" => $row->is_default,
                "parent_guid" => $row->parent_guid,
                "nature" => $row->nature,
                "name" => $name
            ];

            $category_tree_array = accountGroupTreeOnly(
                $row->id,
                '&nbsp;&nbsp;&nbsp;' . $spacing . '&nbsp;&nbsp;',
                $category_tree_array,
                $sp
            );
        }

        return $category_tree_array;
    }
}
if (!function_exists('accountGroupTreeExcel')) {

    function accountGroupTreeExcel($parent = 0, $spacing = '-', $category_tree_array = [], $sp = 1)
    {

        $categories = DB::table('ledgers')
            ->select('code','id','name','parent_guid','is_default','nature')
            ->where('parent_guid', $parent)
            ->where('is_ledger', 0)
            ->orderBy('id')
            ->get();

        foreach ($categories as $row) {

            $category_tree_array[] = [
                "id" => $row->id,
                "ledger" => $row->name,
                "default_ledger" => $row->is_default,
                "parent_guid" => $row->parent_guid,
                "nature" => $row->nature,
                "name" => $row->name,
                "group_code" => $row->code
            ];

            $category_tree_array = accountGroupTreeExcel(
                $row->id,
                $spacing,
                $category_tree_array,
                $sp
            );
        }

        return $category_tree_array;
    }
}