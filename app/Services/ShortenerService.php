<?php
namespace App\Services;

class ShortenerService {
    // Character set Base62
    protected static $chars = "0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";

    public static function encode($id) {
        // Tambahkan offset agar code minimal 4-5 karakter

                $id = $id + 100000; 
        $code = "";
        while ($id > 0) {
            $code = self::$chars[$id % 62] . $code;
            $id = (int)($id / 62);
        }
        return $code;
    }
}
