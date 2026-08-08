<?php
class GoogleDriveManager {
    private $client;
    private $service;
    private $tokenPath;
    private $rootFolderIdPath;

    public function __construct() {
        $this->tokenPath = STORAGE_PATH . 'token.json';
        $this->rootFolderIdPath = CACHE_PATH . 'root_folder_id.txt';
        
        $this->client = new Google_Client();
        $this->client->setApplicationName('Pharmacy Management System');
        $this->client->setScopes([Google_Service_Drive::DRIVE_FILE]);
        
        $credPath = STORAGE_PATH . 'credentials.json';
        if (!file_exists($credPath)) {
            die("Error: credentials.json not found in /storage/ folder.");
        }
        $this->client->setAuthConfig($credPath);
        $this->client->setAccessType('offline');
        $this->client->setPrompt('select_account consent');
        
        if (file_exists($this->tokenPath)) {
            $accessToken = json_decode(file_get_contents($this->tokenPath), true);
            $this->client->setAccessToken($accessToken);
        }

        if ($this->client->isAccessTokenExpired()) {
            if ($this->client->getRefreshToken()) {
                $this->client->fetchAccessTokenWithRefreshToken($this->client->getRefreshToken());
                file_put_contents($this->tokenPath, json_encode($this->client->getAccessToken()));
            }
        }
        $this->service = new Google_Service_Drive($this->client);
    }

    public function isAuthenticated() { return !$this->client->isAccessTokenExpired(); }
    public function getAuthUrl() { return $this->client->createAuthUrl(); }
    
    public function authenticate($authCode) {
        $token = $this->client->fetchAccessTokenWithAuthCode($authCode);
        if (isset($token['error'])) return false;
        $this->client->setAccessToken($token);
        file_put_contents($this->tokenPath, json_encode($token));
        return true;
    }

    public function setupDrive() {
        $rootFolderId = $this->createFolder('PHARMACY_SYSTEM');
        file_put_contents($this->rootFolderIdPath, $rootFolderId);
        $dbFolderId = $this->createFolder('DATABASE', $rootFolderId);
        
        $files = ['medicines.json', 'sales.json', 'purchases.json', 'users.json', 'settings.json', 'audit_logs.json'];
        foreach($files as $file) {
            $this->uploadFile($file, json_encode(['records' => [], 'meta' => []]), $dbFolderId);
        }
        return true;
    }

    public function createFolder($name, $parentId = null) {
        $metadata = ['name' => $name, 'mimeType' => 'application/vnd.google-apps.folder'];
        if ($parentId) $metadata['parents'] = [$parentId];
        $folder = $this->service->files->create(new Google_Service_Drive_DriveFile($metadata), ['fields' => 'id']);
        return $folder->id;
    }

    public function uploadFile($name, $content, $folderId) {
        $fileMetadata = new Google_Service_Drive_DriveFile(['name' => $name, 'parents' => [$folderId]]);
        $this->service->files->create($fileMetadata, [
            'data' => $content, 'mimeType' => 'application/json', 'uploadType' => 'multipart', 'fields' => 'id'
        ]);
    }
}
 $gDrive = new GoogleDriveManager();