<?php
$directory = new RecursiveDirectoryIterator('d:\wamp64\www\koperasi_simpan_pinjam\modules');
$iterator = new RecursiveIteratorIterator($directory);
$regex = new RegexIterator($iterator, '/^.+\.php$/i', RecursiveRegexIterator::GET_MATCH);

$replacements = [
    "CONCAT('A', LPAD(p.id_anggota, 3, '0'))" => "p.id_anggota",
    "CONCAT('A', LPAD(s.anggota_id, 3, '0'))" => "s.anggota_id",
    "CONCAT('P', LPAD(p.id_petugas, 3, '0'))" => "p.id_petugas"
];

foreach ($regex as $file) {
    $filePath = $file[0];
    $content = file_get_contents($filePath);
    $newContent = str_replace(array_keys($replacements), array_values($replacements), $content);
    if ($content !== $newContent) {
        file_put_contents($filePath, $newContent);
        echo "Updated: $filePath\n";
    }
}
echo "Done replacing CONCATs.\n";
?>
