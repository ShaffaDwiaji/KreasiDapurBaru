<?php

namespace App\Helpers;

class EncryptionHelper
{
    // Enkripsi
    // Vigenere Cipher
    public static function vigenereEncrypt($text, $key)
    {
        $text = strtolower($text);
        $key = strtolower($key);
        $result = '';
        $keyLength = strlen($key);

        for ($i = 0; $i < strlen($text); $i++) {
            $char = $text[$i];
            if (ctype_alpha($char)) {
                $shift = ord($key[$i % $keyLength]) - ord('a');
                $encChar = chr(((ord($char) - ord('a') + $shift) % 26) + ord('a'));
                $result .= $encChar;
            } else {
                $result .= $char;
            }
        }
        return $result;
    }

    // Columnar Transposition
    public static function columnarEncrypt($text, $key)
    {
        $keyLength = strlen($key);
        $textLength = strlen($text);
        $numRows = ceil($textLength / $keyLength);

        // buat matrix
        $matrix = array_fill(0, $numRows, array_fill(0, $keyLength, ''));

        $k = 0;
        for ($i = 0; $i < $numRows; $i++) {
            for ($j = 0; $j < $keyLength; $j++) {
                if ($k < $textLength) {
                    $matrix[$i][$j] = $text[$k++];
                } else {
                    $matrix[$i][$j] = '_'; // padding
                }
            }
        }

        // urutkan kolom berdasarkan abjad key
        $order = range(0, $keyLength - 1);
        usort($order, function ($a, $b) use ($key) {
            return strcmp($key[$a], $key[$b]);
        });

        // baca kolom berdasarkan urutan
        $cipher = '';
        foreach ($order as $col) {
            for ($row = 0; $row < $numRows; $row++) {
                $cipher .= $matrix[$row][$col];
            }
        }

        return $cipher;
    }

    // Caesar Cipher
    public static function caesarEncrypt($text, $shift)
    {
        $result = '';
        $shift = $shift % 26;
        for ($i = 0; $i < strlen($text); $i++) {
            $char = $text[$i];
            if (ctype_alpha($char)) {
                $base = ctype_upper($char) ? ord('A') : ord('a');
                $result .= chr((ord($char) - $base + $shift) % 26 + $base);
            } else {
                $result .= $char;
            }
        }
        return $result;
    }

    // Fungsi gabungan: Vigenere -> Columnar -> Caesar
    public static function encryptPassword($password, $username)
    {
        $step1 = self::vigenereEncrypt($password, $username);
        $step2 = self::columnarEncrypt($step1, $username);
        $step3 = self::caesarEncrypt($step2, strlen($username));
        return $step3;
    }

    
    // Dekripsi
        // 1. Vigenere Decrypt
    public static function vigenereDecrypt($text, $key)
    {
        $text = strtolower($text);
        $key = strtolower($key);
        $result = '';
        $keyLength = strlen($key);

        for ($i = 0; $i < strlen($text); $i++) {
            $char = $text[$i];
            if (ctype_alpha($char)) {
                $shift = ord($key[$i % $keyLength]) - ord('a');
                $decChar = chr(((ord($char) - ord('a') - $shift + 26) % 26) + ord('a'));
                $result .= $decChar;
            } else {
                $result .= $char;
            }
        }
        return $result;
    }

    // 2. Columnar Transposition Decrypt
    public static function columnarDecrypt($cipher, $key)
    {
        $keyLength = strlen($key);
        $textLength = strlen($cipher);
        $numRows = ceil($textLength / $keyLength);

        // urutkan kolom berdasarkan abjad key
        $order = range(0, $keyLength - 1);
        usort($order, function ($a, $b) use ($key) {
            return strcmp($key[$a], $key[$b]);
        });

        // buat matrix kosong
        $matrix = array_fill(0, $numRows, array_fill(0, $keyLength, ''));

        // isi matrix kolom per kolom sesuai urutan
        $k = 0;
        foreach ($order as $col) {
            for ($row = 0; $row < $numRows; $row++) {
                if ($k < $textLength) {
                    $matrix[$row][$col] = $cipher[$k++];
                }
            }
        }

        // baca row per row
        $plaintext = '';
        for ($i = 0; $i < $numRows; $i++) {
            for ($j = 0; $j < $keyLength; $j++) {
                if ($matrix[$i][$j] !== '_') { // hilangkan padding
                    $plaintext .= $matrix[$i][$j];
                }
            }
        }

        return $plaintext;
    }

    // 3. Caesar Decrypt
    public static function caesarDecrypt($text, $shift)
    {
        $result = '';
        $shift = $shift % 26;
        for ($i = 0; $i < strlen($text); $i++) {
            $char = $text[$i];
            if (ctype_alpha($char)) {
                $base = ctype_upper($char) ? ord('A') : ord('a');
                $result .= chr((ord($char) - $base - $shift + 26) % 26 + $base);
            } else {
                $result .= $char;
            }
        }
        return $result;
    }

    // Fungsi gabungan dekripsi: Caesar -> Columnar -> Vigenere
    public static function decryptPassword($encryptedPassword, $username)
    {
        $step1 = self::caesarDecrypt($encryptedPassword, strlen($username));
        $step2 = self::columnarDecrypt($step1, $username);
        $step3 = self::vigenereDecrypt($step2, $username);
        return $step3;
    }
}
