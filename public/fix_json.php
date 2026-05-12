<?php
$migrationsPath = __DIR__ . '/../database/migrations/';

// Fix 1: Remplace ->json( par ->text(
$files = glob($migrationsPath . '*.php');
$count = 0;
foreach ($files as $file) {
    $content = file_get_contents($file);
    if (strpos($content, '->json(') !== false) {
        $newContent = str_replace('->json(', '->text(', $content);
        file_put_contents($file, $newContent);
        echo "✅ JSON corrigé: " . basename($file) . "<br>";
        $count++;
    }
}

// Fix 2: Corrige le fichier languages (renameColumn incompatible)
$langFile = $migrationsPath . '2025_02_13_165106_add_name_and_is_default_to_languages_table.php';
if (file_exists($langFile)) {
    $newContent = '<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $col = DB::select("SHOW COLUMNS FROM `languages` LIKE \'code\'");
        if (!empty($col)) {
            DB::statement("ALTER TABLE `languages` CHANGE `code` `language` VARCHAR(191) NOT NULL");
        }
        $col2 = DB::select("SHOW COLUMNS FROM `languages` LIKE \'name\'");
        if (empty($col2)) {
            DB::statement("ALTER TABLE `languages` ADD `name` VARCHAR(191) NULL");
        }
        $col3 = DB::select("SHOW COLUMNS FROM `languages` LIKE \'is_default\'");
        if (empty($col3)) {
            DB::statement("ALTER TABLE `languages` ADD `is_default` TINYINT(1) NOT NULL DEFAULT 0");
        }
    }
    public function down(): void {}
};';
    file_put_contents($langFile, $newContent);
    echo "✅ Languages corrigé<br>";
    $count++;
}

echo "<br><strong style='color:green'>$count fichier(s) corrigé(s) !</strong>";