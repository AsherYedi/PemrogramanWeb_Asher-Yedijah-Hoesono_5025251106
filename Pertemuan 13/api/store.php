<?php
// Penyimpanan MySQL untuk deployment, JSON hanya untuk latihan lokal.
class Store {
    private ?PDO $db = null;
    private array $data = [];
    private $file = null;
    public function __construct() {
        if (getenv('DB_HOST')) {
            $options = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false];
            if ($ca = getenv('DB_SSL_CA')) {
                if (str_contains($ca, 'BEGIN CERTIFICATE')) { $path = tempnam(sys_get_temp_dir(), 'ca'); file_put_contents($path, $ca); $ca = $path; register_shutdown_function(fn()=>unlink($path)); }
                $options[PDO::MYSQL_ATTR_SSL_CA] = $ca;
                $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = true;
            }
            $this->db = new PDO('mysql:host='.getenv('DB_HOST').';port='.(getenv('DB_PORT') ?: 3306).';dbname='.getenv('DB_NAME').';charset=utf8mb4', getenv('DB_USER'), getenv('DB_PASSWORD') ?: '', $options);
        } else {
            if (getenv('VERCEL') || getenv('APP_REQUIRE_DB')) throw new RuntimeException('Atur DB_HOST, DB_NAME, DB_USER, dan DB_PASSWORD terlebih dahulu.');
            $path = getenv('LOCAL_DATA_FILE') ?: sys_get_temp_dir().'/ppdb-'.hash('sha256', __DIR__).'.json';
            $this->file = fopen($path, 'c+');
            if (!$this->file || !flock($this->file, LOCK_EX)) throw new RuntimeException('Penyimpanan lokal tidak tersedia.');
            $this->data = json_decode(stream_get_contents($this->file), true) ?: [];
        }
    }
    public function __destruct() { if ($this->file) { flock($this->file, LOCK_UN); fclose($this->file); } }
    private function save(): void { rewind($this->file); ftruncate($this->file, 0); fwrite($this->file, json_encode($this->data, JSON_THROW_ON_ERROR)); fflush($this->file); }
    private function table(string $t): string { if (!in_array($t, ['calon_siswa','users','jurusan','sessions'], true)) throw new LogicException('Tabel tidak dikenal'); return $t; }
    public function all(string $t, array $where = []): array {
        $t = $this->table($t);
        if ($this->db) { $sql = 'SELECT * FROM '.$t; if ($where) $sql .= ' WHERE '.implode(' AND ', array_map(fn($k)=>"`$k` = ?", array_keys($where))); $q = $this->db->prepare($sql); $q->execute(array_values($where)); return $q->fetchAll(); }
        return array_values(array_filter($this->data[$t] ?? [], function($r) use($where) { foreach ($where as $k=>$v) if ((string)($r[$k] ?? '') !== (string)$v) return false; return true; }));
    }
    public function one(string $t, array $where): ?array { return $this->all($t, $where)[0] ?? null; }
    public function insert(string $t, array $values): int {
        $t = $this->table($t);
        if ($this->db) { $q = $this->db->prepare('INSERT INTO '.$t.' (`'.implode('`,`',array_keys($values)).'`) VALUES ('.implode(',', array_fill(0,count($values),'?')).')'); $q->execute(array_values($values)); return (int)$this->db->lastInsertId(); }
        $id = ($this->data['_seq'][$t] ?? 0)+1; $this->data['_seq'][$t]=$id; $this->data[$t][]=['id'=>$id]+$values; $this->save(); return $id;
    }
    public function update(string $t, int $id, array $values): void {
        $t=$this->table($t); if (!$values) return;
        if ($this->db) { $q=$this->db->prepare('UPDATE '.$t.' SET '.implode(',',array_map(fn($k)=>"`$k` = ?",array_keys($values))).' WHERE id = ?'); $q->execute([...array_values($values),$id]); return; }
        foreach ($this->data[$t] ?? [] as $i=>$r) if ($r['id']===$id) $this->data[$t][$i]=array_replace($r,$values); $this->save();
    }
    public function delete(string $t,int $id): void {
        $t=$this->table($t); if ($this->db) { $q=$this->db->prepare('DELETE FROM '.$t.' WHERE id = ?'); $q->execute([$id]); return; }
        $this->data[$t]=array_values(array_filter($this->data[$t] ?? [],fn($r)=>$r['id']!==$id)); $this->save();
    }
}
