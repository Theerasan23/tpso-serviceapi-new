<?php
function upload_file_function($data, $folder = "", $name = "")
{
    $base_file_path = '../uploads';
    $base_file_url = 'https://uploads.tpso.go.th';

    // --- SECURITY FIX: Check Origin/Referer ---
    $allowed_origins_str = getenv('ALLOWED_ORIGINS');
    if ($allowed_origins_str) {
        $allowed_origins = explode(',', $allowed_origins_str);
        $request_origin = $_SERVER['HTTP_ORIGIN'] ?? $_SERVER['HTTP_REFERER'] ?? '';

        // Parse origin/referer to get scheme://host
        $parsed = parse_url($request_origin);
        $origin_check = isset($parsed['scheme']) && isset($parsed['host']) ?
            $parsed['scheme'] . '://' . $parsed['host'] : '';

        $found = false;
        foreach ($allowed_origins as $allowed) {
            if (trim($allowed) === $origin_check) {
                $found = true;
                break;
            }
        }

        if (!$found) { 
            // For strict security, we block if not matched.
            return [
                'status' => false,
                'message' => 'Access Denied: Invalid Origin (' . htmlspecialchars($origin_check) . ')'
            ];
        }
    }
    // ------------------------------------------

    if (strpos($data, ',') === false || base64_decode(explode(',', $data)[1]) === false) {
        return [
            'status' => "0",
            'message' => 'Invalid file format'
        ];
    }

    $parts = explode(',', $data);
    $header_type = $parts[0]; // e.g., data:image/png;base64
    $fileData = base64_decode($parts[1]);

    if (strlen($fileData) == 0) {
        return [
            'status' => false,
            'message' => 'ไม่สามารถอัพโหลดไฟล์ที่มีน้ำหนัก 0 byte ได้'
        ];
    }

    // --- SECURITY FIX: Server-side MIME Type Validation ---
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime_type = $finfo->buffer($fileData);

    // Whitelist of ALLOWED MIME types mapped to their safe extensions
    $allowed_mimes = [
        // Images
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/bmp' => 'bmp',
        'image/tiff' => 'tiff',
        'image/webp' => 'webp',
        'image/vnd.microsoft.icon' => 'ico',
        // Documents
        'application/pdf' => 'pdf',
        'application/msword' => 'doc',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
        'application/vnd.ms-excel' => 'xls',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'xlsx',
        'application/vnd.ms-powerpoint' => 'ppt',
        'application/vnd.openxmlformats-officedocument.presentationml.presentation' => 'pptx',
        'text/plain' => 'txt',
        // Archives
        'application/zip' => 'zip',
        'application/x-rar-compressed' => 'rar',
        'application/x-7z-compressed' => '7z',
        // Audio/Video
        'audio/mpeg' => 'mp3',
        'audio/ogg' => 'ogg',
        'audio/wav' => 'wav',
        'video/mp4' => 'mp4',
        'video/webm' => 'webm',
        'video/x-matroska' => 'mkv',
        'video/x-msvideo' => 'avi',
        'video/x-ms-wmv' => 'wmv'
    ];

    if (!array_key_exists($mime_type, $allowed_mimes)) {
        return [
            'status' => false,
            'message' => 'ไม่รองรับประเภทไฟล์ (MIME Type: ' . $mime_type . ')'
        ];
    }

    $extension = $allowed_mimes[$mime_type];
    // -----------------------------------------------------

    $filename = time() . "_" . substr(bin2hex(random_bytes(50)), 0, 20) . '.' . $extension;
    $upload_path = $base_file_path . '/' . $folder . '/' . $extension;

    if (!is_dir($upload_path)) {
        mkdir($upload_path, 0777, true);
    }

    $file_path = $upload_path . '/' . $filename;
    $success = file_put_contents($file_path, $fileData);

    if ($success) {
        return [
            'status' => true,
            'data' => [
                'file_path' => $base_file_url . '/' . $folder . '/' . $extension . '/' . $filename,
                'file_name' => $name,
                'file_extension' => $extension,
                'file_size' => filesize($file_path),
                'file_type' => $mime_type,
                'file_id' => '',
            ],
            'message' => ''
        ];
    } else {
        return [
            'status' => false,
            'message' => 'เกิดข้อผิดพลาดในการอัพโหลดไฟล์'
        ];
    }
}


function upload_file_function1($data, $folder = "", $name = "")
{
    $base_file_path = '../uploads';
    $base_file_url = 'https://uploads.tpso.go.th';

    // --- SECURITY FIX: Check Origin/Referer ---
    $allowed_origins_str = getenv('ALLOWED_ORIGINS');
    if ($allowed_origins_str) {
        $allowed_origins = explode(',', $allowed_origins_str);
        $request_origin = $_SERVER['HTTP_ORIGIN'] ?? $_SERVER['HTTP_REFERER'] ?? '';

        // Parse origin/referer to get scheme://host
        $parsed = parse_url($request_origin);
        $origin_check = isset($parsed['scheme']) && isset($parsed['host']) ?
            $parsed['scheme'] . '://' . $parsed['host'] : '';

        $found = false;
        foreach ($allowed_origins as $allowed) {
            if (trim($allowed) === $origin_check) {
                $found = true;
                break;
            }
        }

        if (!$found) {
            // For strict security, we block if not matched.
            return [
                'status' => false,
                'message' => 'Access Denied: Invalid Origin (' . htmlspecialchars($origin_check) . ')'
            ];
        }
    }
    // ------------------------------------------

    if (strpos($data, ',') === false || base64_decode(explode(',', $data)[1]) === false) {
        return [
            'status' => "0",
            'message' => 'Invalid file format'
        ];
    }

    $parts = explode(',', $data);
    $header_type = $parts[0];
    $fileData = base64_decode($parts[1]);

    if (strlen($fileData) == 0) {
        return [
            'status' => false,
            'message' => 'ไม่สามารถอัพโหลดไฟล์ที่มีน้ำหนัก 0 byte ได้'
        ];
    }

    // --- SECURITY FIX: Server-side MIME Type Validation ---
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime_type = $finfo->buffer($fileData);

    // Whitelist of ALLOWED MIME types mapped to their safe extensions
    $allowed_mimes = [
        // Images
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/bmp' => 'bmp',
        'image/tiff' => 'tiff',
        'image/webp' => 'webp',
        'image/vnd.microsoft.icon' => 'ico',
        // Documents
        'application/pdf' => 'pdf',
        'application/msword' => 'doc',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
        'application/vnd.ms-excel' => 'xls',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'xlsx',
        'application/vnd.ms-powerpoint' => 'ppt',
        'application/vnd.openxmlformats-officedocument.presentationml.presentation' => 'pptx',
        'text/plain' => 'txt',
        // Archives
        'application/zip' => 'zip',
        'application/x-rar-compressed' => 'rar',
        'application/x-7z-compressed' => '7z',
        // Audio/Video
        'audio/mpeg' => 'mp3',
        'audio/ogg' => 'ogg',
        'audio/wav' => 'wav',
        'video/mp4' => 'mp4',
        'video/webm' => 'webm',
        'video/x-matroska' => 'mkv',
        'video/x-msvideo' => 'avi',
        'video/x-ms-wmv' => 'wmv'
    ];

    if (!array_key_exists($mime_type, $allowed_mimes)) {
        return [
            'status' => false,
            'message' => 'ไม่รองรับประเภทไฟล์ (MIME Type: ' . $mime_type . ')'
        ];
    }

    $extension = $allowed_mimes[$mime_type];
    // -----------------------------------------------------

    $timeyear = strtotime("+543 Years");
    $timemonth = date("m");
    $year = date("Y", $timeyear);
    if ($name == 'Cpig') {
        $filename = $name . $timemonth . $year . '_tg.' . $extension;
    } else if ($name == 'Cpil') {
        $filename = $name . $timemonth . $year . '_tl.' . $extension;
    } else if ($name == 'Cpiu') {
        $filename = $name . $timemonth . $year . '_tu.' . $extension;
    } else if ($name == 'css_q_') {
        $filename = $name . $timemonth . $year . '_tu.' . $extension;
    } else {
        $filename = $name . $year . $timemonth . '.' . $extension;
    }

    $upload_path = $base_file_path . '/' . $folder . '/' . $extension;

    if (!is_dir($upload_path)) {
        mkdir($upload_path, 0777, true);
    }

    $file_path = $upload_path . '/' . $filename;
    $success = file_put_contents($file_path, $fileData);

    if ($success) {
        return [
            'status' => true,
            'data' => [
                'file_path' => $base_file_url . '/' . $folder . '/' . $extension . '/' . $filename,
                'file_name' => $name,
                'file_extension' => $extension,
                'file_size' => filesize($file_path),
                'file_type' => $mime_type,
                'file_id' => '',
            ],
            'message' => ''
        ];
    } else {
        return [
            'status' => false,
            'message' => 'เกิดข้อผิดพลาดในการอัพโหลดไฟล์'
        ];
    }
}
