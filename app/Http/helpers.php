<?php

use Carbon\Carbon;
use CodeHunger\Admin\Roles\Models\Role;
use CodeHunger\Admin\Roles\Models\RolePermission;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;




/**
 * this function will detect country based on
 * the ip address
 */
function detectCountry()
{
    $ip = $_SERVER['REMOTE_ADDR'];
    // Use JSON encoded string and converts
    // it into a PHP variable
    $ipdat = @json_decode(file_get_contents(
        "http://www.geoplugin.net/json.gp?ip=" . $ip
    ));

    return $ipdat->geoplugin_countryName;
}

/**
 * this function will get the ip address
 *
 * @return string
 */
function getVisIpAddr()
{

    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } else if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        return $_SERVER['REMOTE_ADDR'];
    }
}

/**
 * Check if the currently authenticated admin user has access to a given route or routes.
 *
 * This function checks the user's role and permissions to determine if they are authorized
 * to access the provided route(s). Admin users with the 'admin' role have unrestricted access.
 *
 * @param string|array $route The route name or an array of route names to check for access.
 * @return bool Returns true if access is granted, false otherwise.
 */
function checkAccess($route)
{
    $roleId = Auth::guard('admin')->user()->role_id;
    $userSlug = Role::whereIn('slug', ['admin'])->first();

    if ($userSlug->id == $roleId) {
        return true;
    }
    if (is_array($route)) {
        $flag = false;
        foreach ($route as $singleRoute) {
            $roleId = Auth::guard('admin')->user()->role_id;
            if (
                RolePermission::where([
                    'role_id' => $roleId,
                    'route_name' => $singleRoute,
                ])->first()
            ) {
                $flag = true;
            }
            if ($flag) {
                break;
            }
        }
        return $flag;
    } else {
        $roleId = Auth::guard('admin')->user()->role_id;
        if (
            RolePermission::where([
                'role_id' => $roleId,
                'route_name' => $route,
            ])->first()
        ) {
            return true;
        }
    }
}


/**
 * Uploads an image to the specified directory.
 *
 * @param \Illuminate\Http\UploadedFile $file The uploaded image file.
 * @param string $directory The target directory within the 'storage' folder.
 * @param string $imageExitsPath The path to an existing image to be deleted before uploading.
 *
 * @return string The path to the uploaded image within the 'storage' folder.
 */
function uploadImage($file, $directory, $imageExitsPath = false)
{

    if ($imageExitsPath && file_exists(public_path('storage/' . $imageExitsPath))) {
        unlink(public_path('storage/' . $imageExitsPath));
    }
    $extension = $file->getClientOriginalExtension();
    $imageName = time() . '-' . bin2hex(random_bytes(5)) . '.' . $extension;
    $filePath = $directory . '/' . $imageName;
    $file->move(public_path('storage/' . $directory), $imageName);

    return $filePath;
}


/**
 * Uploads and removes an image from storage.
 *
 * This function checks if an image exists at the given path and, if so,
 * removes it from the storage directory.
 *
 * @param string|null $imageExitsPath The path to the image relative to the storage directory.
 *                                  This can be null if no existing image path is provided.
 *
 * @return void
 */
function uploadImageRemove($imageExitsPath)
{
    if ($imageExitsPath && file_exists(public_path('storage/' . $imageExitsPath))) {
        unlink(public_path('storage/' . $imageExitsPath));
    }
}



function saveImageLive($image, $path, $imageExitsPath = null)
{
    if ($imageExitsPath) {
        $imagePath = parse_url($imageExitsPath, PHP_URL_PATH);
        $absolutePath = public_path(ltrim($imagePath, '/'));
        if (file_exists($absolutePath)) {
            unlink($absolutePath);
        }
    }

    $imageName = time() . bin2hex(random_bytes(5)) . '.' . $image->extension();
    $image->move(public_path($path), $imageName);
    return url($path . '/' . $imageName);
}


function removeImageLive($imageExitsPath)
{
    $imagePath = parse_url($imageExitsPath, PHP_URL_PATH);
    $absolutePath = public_path(ltrim($imagePath, '/'));
    if (file_exists($absolutePath)) {
        unlink($absolutePath);
    }
}


// quill editor related
function extractMediaUrls($html)
{
    $imgUrls = [];
    $videoUrls = [];
    $sourceUrls = [];
    $iframeUrls = [];

    // Match <img src="...">
    preg_match_all('/<img[^>]+src="([^">]+)"/i', $html, $imgMatches);
    $imgUrls = $imgMatches[1] ?? [];

    // Match <video src="...">
    preg_match_all('/<video[^>]+src="([^">]+)"/i', $html, $videoMatches);
    $videoUrls = $videoMatches[1] ?? [];

    // Match <source src="...">
    preg_match_all('/<source[^>]+src="([^">]+)"/i', $html, $sourceMatches);
    $sourceUrls = $sourceMatches[1] ?? [];

    // Match <iframe src="..."> (e.g. Quill videos)
    preg_match_all('/<iframe[^>]+src="([^">]+)"/i', $html, $iframeMatches);
    $iframeUrls = $iframeMatches[1] ?? [];

    return array_merge($imgUrls, $videoUrls, $sourceUrls, $iframeUrls);
}
// end quill editor related
