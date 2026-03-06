<?php

$data = [];
for ($i = 1; $i <= 1000; $i++) {
    $data[] = 'zqltest公司' . str_pad($i + 130000, 7, '0', STR_PAD_LEFT);
}

// 输出到 JSON 文件
file_put_contents(__DIR__ . '/company_data.json', json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

// 输出到 CSV 文件
$fp = fopen(__DIR__ . '/company_data.csv', 'w');
fwrite($fp, "\xEF\xBB\xBF"); // UTF-8 BOM
fputcsv($fp, ['id', 'company_name']);
foreach ($data as $index => $name) {
    fputcsv($fp, [$index + 1, $name]);
}
fclose($fp);

// 输出到 SQL 文件（INSERT 语句）
$sql = "-- 公司数据 1000 条\n";
$sql .= "-- 请根据实际表结构调整表名和字段名\n\n";
$sql .= "CREATE TABLE IF NOT EXISTS `company` (\n";
$sql .= "  `id` int(11) NOT NULL AUTO_INCREMENT,\n";
$sql .= "  `name` varchar(255) NOT NULL DEFAULT '',\n";
$sql .= "  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,\n";
$sql .= "  PRIMARY KEY (`id`)\n";
$sql .= ") ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;\n\n";

$chunks = array_chunk($data, 100);
foreach ($chunks as $chunk) {
    $sql .= "INSERT INTO `company` (`name`) VALUES\n";
    $values = [];
    foreach ($chunk as $name) {
        $values[] = "('" . $name . "')";
    }
    $sql .= implode(",\n", $values) . ";\n\n";
}

file_put_contents(__DIR__ . '/company_data.sql', $sql);

echo "已生成 " . count($data) . " 条数据:\n";
echo "  - company_data.json\n";
echo "  - company_data.csv\n";
echo "  - company_data.sql\n";
echo "\n前5条示例:\n";
for ($i = 0; $i < 5; $i++) {
    echo "  " . $data[$i] . "\n";
}
echo "  ...\n";
echo "后5条示例:\n";
for ($i = 995; $i < 1000; $i++) {
    echo "  " . $data[$i] . "\n";
}
