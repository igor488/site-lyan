from pathlib import Path
import re

base = Path(r'd:\Desktop\site lyan')
input_path = base / 'bkp_db_2026_06_01' / 'bombasrowabr_202606012045.sql'
output_path = base / 'bkp_db_2026_06_01' / 'bombasrowabr_202606012045_schema_only.sql'

text = input_path.read_text(encoding='utf-8', errors='ignore')

# Keep only CREATE TABLE statements and ignore INSERT/ALTER/LOCK/UNLOCK data blocks.
statements = re.findall(r'(?ms)^CREATE TABLE\b.*?;\s*', text)

if not statements:
    raise SystemExit('No CREATE TABLE statements found in the backup file.')

header = "-- Schema-only dump extracted from backup\n-- Source: {}\n-- Tables: {}\n\n".format(input_path.name, len(statements))
output_path.write_text(header + '\n'.join(statements), encoding='utf-8')
print(output_path)
print('Tables:', len(statements))
