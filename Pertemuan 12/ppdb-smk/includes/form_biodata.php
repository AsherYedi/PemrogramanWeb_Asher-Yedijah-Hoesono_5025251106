<?php
// Isian formulir biodata (tanpa tag <form>). Variabel: $data (nilai awal) dan $jurusan.
$data = $data ?? [];
?>
<label for="nama">Nama lengkap</label>
<input id="nama" name="nama" maxlength="64" required value="<?= e($data['nama'] ?? '') ?>">

<label for="alamat">Alamat</label>
<textarea id="alamat" name="alamat" maxlength="255" required><?= e($data['alamat'] ?? '') ?></textarea>

<label for="jenis_kelamin">Jenis kelamin</label>
<select id="jenis_kelamin" name="jenis_kelamin" required>
    <?php foreach (JENIS_KELAMIN as $o): ?>
        <option<?= ($data['jenis_kelamin'] ?? '') === $o ? ' selected' : '' ?>><?= e($o) ?></option>
    <?php endforeach; ?>
</select>

<label for="agama">Agama</label>
<select id="agama" name="agama" required>
    <?php foreach (AGAMA as $o): ?>
        <option<?= ($data['agama'] ?? '') === $o ? ' selected' : '' ?>><?= e($o) ?></option>
    <?php endforeach; ?>
</select>

<label for="sekolah_asal">Sekolah asal</label>
<input id="sekolah_asal" name="sekolah_asal" maxlength="64" required value="<?= e($data['sekolah_asal'] ?? '') ?>">

<label for="foto">Pas foto 3 × 4 (JPEG/PNG, maks. 1 MB)</label>
<?php if (!empty($data['foto']) && !empty($data['id'])): ?>
    <img class="foto" src="<?= e(url('lihat-foto.php?id=' . (int)$data['id'])) ?>" alt="Pas foto saat ini">
<?php endif; ?>
<input id="foto" name="foto" type="file" accept="image/jpeg,image/png"<?= empty($data['foto']) ? ' required' : '' ?>>

<label for="jurusan_id">Pilihan jurusan</label>
<select id="jurusan_id" name="jurusan_id" required>
    <?php foreach ($jurusan as $j): ?>
        <option value="<?= (int)$j['id'] ?>"<?= (int)($data['jurusan_id'] ?? 0) === (int)$j['id'] ? ' selected' : '' ?>><?= e($j['nama']) ?></option>
    <?php endforeach; ?>
</select>
