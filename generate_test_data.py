import datetime

prefix = 'zqltest公司'
start_num = 130001
count = 1000
now = datetime.datetime.now().strftime('%Y-%m-%d %H:%M:%S')

sql_lines = [
    "-- 自动生成的1000条测试数据",
    "-- 格式: zqltest公司0130001 ~ zqltest公司0131000",
    "",
    "CREATE TABLE IF NOT EXISTS `company` (",
    "  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,",
    "  `name` varchar(100) NOT NULL DEFAULT '' COMMENT '公司名称',",
    "  `create_time` datetime DEFAULT NULL COMMENT '创建时间',",
    "  PRIMARY KEY (`id`)",
    ") ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='公司测试数据';",
    "",
    "INSERT INTO `company` (`name`, `create_time`) VALUES",
]

csv_lines = ["id,name,create_time"]

values = []
for i in range(count):
    num = start_num + i
    name = f"{prefix}{num:07d}"
    values.append(f"('{name}', '{now}')")
    csv_lines.append(f"{i+1},{name},{now}")

sql_lines.append(",\n".join(values) + ";")

with open('test_data.sql', 'w', encoding='utf-8') as f:
    f.write("\n".join(sql_lines) + "\n")

with open('test_data.csv', 'w', encoding='utf-8') as f:
    f.write("\n".join(csv_lines) + "\n")

print(f"已生成 {count} 条测试数据:")
print(f"  SQL 文件: test_data.sql")
print(f"  CSV 文件: test_data.csv")
print()
print("前5条数据预览:")
for i in range(5):
    print(f"  {prefix}{(start_num + i):07d}")
print("  ...")
print(f"  {prefix}{(start_num + count - 1):07d}")
