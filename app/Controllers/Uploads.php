<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Uploads extends BaseController
{
    public function index()
    {
        // CKEditor sends file as 'upload'
        $file = $this->request->getFile('upload');

        if (!$file || !$file->isValid()) {
            return $this->response->setJSON([
                "uploaded" => 0,
                "error" => ["message" => "Upload failed or no file sent."]
            ]);
        }

        try {
            // Read file content and convert to Data URI for the helper
            $type = $file->getClientMimeType();
            $path = $file->getTempName();
            $data = file_get_contents($path);
            $base64 = 'data:' . $type . ';base64,' . base64_encode($data);

            // Use the existing helper to ensure consistency with permission/paths
            // Folder 'editor' to keep them separate from other uploads
            $result = upload_file_function($base64, 'editor');

            if (isset($result['status']) && $result['status'] == true) {
                // Return standard CKEditor success response
                return $this->response->setJSON([
                    "uploaded" => 1,
                    "fileName" => basename($result['data']['file_path']),
                    "url" => $result['data']['file_path']
                ]);
            } else {
                return $this->response->setJSON([
                    "uploaded" => 0,
                    "error" => ["message" => isset($result['message']) ? $result['message'] : 'Unknown error']
                ]);
            }

        } catch (\Throwable $e) {
            return $this->response->setJSON([
                "uploaded" => 0,
                "error" => ["message" => $e->getMessage()]
            ]);
        }
    }
}
