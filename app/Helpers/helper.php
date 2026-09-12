<?php

use Illuminate\Support\Facades\Storage;

function snakeCaseToTitleCase($string)
    {
        return ucwords(str_replace('_', ' ', $string));
    }

function generate_file_url($file_path): ?string
{
    if (! is_string($file_path) || $file_path === '') {
        return null;
    }

    try {
        $disk = Storage::disk('public');
        try {
            if (! $disk->exists($file_path)) {
                return null;
            }
        } catch (\Throwable $e) {
            // Some hosts fail exists(); still return a public URL.
        }

        return url($disk->url($file_path));
    } catch (\Throwable $e) {
        return null;
    }
}

function EncryptDecrypt($action, $string){
    $output = false;$action=strtoupper($action);
    $encrypt_method = "AES-256-CBC";
    $secret_key = env('ENCRYPTION_KEY');
    $secret_iv = env('ENCRYPTION_IV');
    $key = hash('sha256', $secret_key);
    $iv = substr(hash('sha256', $secret_iv), 0, 16);
    if($action=='ENCRYPT'){
        $output = openssl_encrypt($string, $encrypt_method, $key, 0, $iv);
        $output = strrev(base64_encode($output));
    }
    elseif($action=='DECRYPT'){
        $output = openssl_decrypt(base64_decode(strrev($string)), $encrypt_method, $key, 0, $iv);;
    }
    return $output;
}

function index_layout(): string
{
    $layout = \App\Models\Setting::getValue('app_index_layout', 'list');

    return $layout === 'grid' ? 'grid' : 'list';
}
