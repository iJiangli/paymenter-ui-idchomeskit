"""Offline checks for untrusted preview isolation; does not run component code."""
import hashlib
import importlib.util
import json
from pathlib import Path

root = Path(__file__).resolve().parent.parent
spec = importlib.util.spec_from_file_location('catalog_import', root / 'scripts/import_catalog.py')
module = importlib.util.module_from_spec(spec)
spec.loader.exec_module(module)

for payload in ['<script>alert(1)</script>', '<iframe src="https://example.com"></iframe>', '<style>x{background:url(https://example.com)}</style>']:
    denied = False
    try:
        module.DemoSanitizer().feed(payload)
    except ValueError:
        denied = True
    assert denied, 'Unsafe payload accepted'
parser = module.DemoSanitizer()
parser.feed('<button type="submit" onclick="alert(1)" formaction="https://example.com">Demo</button><a href="https://example.com" target="_top">Link</a>')
safe = ''.join(parser.result)
assert 'onclick' not in safe and 'formaction' not in safe and 'https://' not in safe and 'target' not in safe
assert 'type="button"' in safe
items = json.loads((root / 'resources/catalog/candidates.json').read_text(encoding='utf-8'))
manifest = json.loads((root / 'third_party/galaxy/catalog-manifest.json').read_text(encoding='utf-8'))
assert len(items) == 30 and len(manifest['candidates']) == 30
assert sum(x['group'] == 'A' for x in items) == 20
assert sum(x['group'] == 'B' for x in items) == 10
for item in items:
    assert '<script' not in item['srcdoc'].lower()
    assert "script-src &#x27;none&#x27;" in item['srcdoc']
    assert "form-action &#x27;none&#x27;" in item['srcdoc']
    name = item['id'] + '__' + item['path'].replace('/', '__') + '.txt'
    assert hashlib.sha256((root / 'third_party/galaxy/catalog-originals' / name).read_bytes()).hexdigest() == item['source_sha256']
by_id = {x['id']: x for x in items}
assert by_id['A17']['category'] == '加载'
assert by_id['A18']['category'] == '背景纹理'
assert by_id['A05']['level'] == '仅展示'
print('CATALOG_SANITIZER_CSP_PROVENANCE_AND_CORRECTIONS_OK')
