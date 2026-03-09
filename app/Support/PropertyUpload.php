<?php
namespace App\Support;

use Illuminate\Support\Str;

class PropertyUpload
{
    /**
     * Handle the upload of multiple images to your specific XAMPP path
     */
    public static function handleImages($files)
    {
        $imageNames = [];
        $uploadPath = 'C:\xampp\htdocs\treaksbe\serverphp\uploads';

        // Create directory if it doesn't exist
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        foreach ($files as $image) {
            // Generate a clean, unique filename
            $filename = time() . '_' . Str::random(5) . '.' . $image->getClientOriginalExtension();
            
            // Move to the local folder
            $image->move($uploadPath, $filename);
            
            $imageNames[] = $filename;
        }

        return $imageNames;
    }

    /**
     * Helper to format price for the view (e.g. 7500000 -> 75 Lacs)
     */
    public static function formatCurrency($price)
    {
        if ($price >= 10000000) {
            return number_format($price / 10000000, 2) . ' Cr';
        } elseif ($price >= 100000) {
            return number_format($price / 100000, 2) . ' Lacs';
        }
        return number_format($price);
    }
}