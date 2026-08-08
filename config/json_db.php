<?php
class JsonDB {
    private $cachePath = CACHE_PATH;
    private $driveManager;

    public function __construct($driveManager) { $this->driveManager = $driveManager; }

    public function read($table) {
        $file = $this->cachePath . $table . '.json';
        if (!file_exists($file)) return ['records' => [], 'meta' => []];
        $data = json_decode(file_get_contents($file), true);
        return is_array($data) ? $data : ['records' => [], 'meta' => []];
    }

    public function write($table, $data) {
        $file = $this->cachePath . $table . '.json';
        $lockFile = $file . '.lock';
        $fp = fopen($lockFile, 'w');
        if (flock($fp, LOCK_EX)) {
            $data['meta']['last_updated'] = date('Y-m-d H:i:s');
            $data['meta']['updated_by'] = $_SESSION['user_id'] ?? 'system';
            file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
            flock($fp, LOCK_UN);
        }
        fclose($fp);
        // Sync to drive logic goes here
        return true;
    }

    public function insert($table, $record) {
        $data = $this->read($table);
        $record['id'] = $this->generateUUID();
        $record['created_at'] = date('Y-m-d H:i:s');
        $data['records'][] = $record;
        $this->write($table, $data);
        return $record['id'];
    }

    private function generateUUID() {
        return sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000, mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
        );
    }
}
 $db = new JsonDB($gDrive);