<?php

namespace App\Models;

use Illuminate\Support\Facades\Schema;

trait DetectsForeignKeys
{
    /**
     * Mendeteksi nama kolom foreign key dari tabel yang merujuk ke tabel referensi
     */
    public static function detectForeignKey($table, $referencedTable)
    {
        $columns = Schema::getColumnListing($table);
        
        // Kemungkinan nama kolom foreign key
        $possibilities = [
            $referencedTable . '_id',  // users_id
            'id_' . $referencedTable,  // id_users
            str_singular($referencedTable) . '_id',  // user_id
            'id_' . str_singular($referencedTable),  // id_user
        ];
        
        foreach ($possibilities as $possibility) {
            if (in_array($possibility, $columns)) {
                return $possibility;
            }
        }
        
        // Default jika tidak ditemukan
        return str::singular($referencedTable) . '_id';
    }
}