"""Build an isolated candidate catalog from an untrusted selection report.

Usage: python import_catalog.py REPORT.html VERIFIED_UPSTREAM.json
UPSTREAM is a list of {id,path,url,source}, fetched at the fixed commit.
Nothing from the report or the upstream components is executed.
"""
import hashlib
import html
from html.parser import HTMLParser
import json
from pathlib import Path
import re
import sys

ROOT = Path(__file__).resolve().parent.parent
PIN = 'adbd2adde0a299a3956ea288fb444ec01891ca41'


def text(fragment):
    return html.unescape(re.sub(r'<[^>]*>', '', fragment)).strip()


class DemoSanitizer(HTMLParser):
    allowed = set('div span p a button input label form textarea select option section article header footer main h1 h2 h3 h4 h5 h6 ul ol li strong b em i small svg path rect circle ellipse line polyline polygon g defs lineargradient radialgradient stop clippath mask title br hr img progress meter details summary'.split())
    void = {'input', 'br', 'hr', 'img'}

    def __init__(self):
        super().__init__(convert_charrefs=True)
        self.result = []
        self.in_style = False

    def handle_starttag(self, tag, attrs):
        if tag == 'style':
            self.in_style = True
            self.result.append('<style>')
            return
        if tag not in self.allowed:
            raise ValueError('Unexpected source tag: ' + tag)
        clean = []
        for key, value in attrs:
            if key.startswith('on') or key in {'src', 'srcset', 'action', 'formaction', 'target', 'xlink:href', 'autofocus', 'form'}:
                continue
            if value and re.search(r'javascript:|data:text/html|https?://|@import', value, re.I):
                continue
            if key == 'href':
                value = '#'
            if tag == 'button' and key == 'type':
                continue
            if tag == 'input' and key == 'type' and value in {'submit', 'image', 'reset'}:
                value = 'button'
            clean.append(key if value is None else key + '="' + html.escape(value, quote=True) + '"')
        if tag == 'button':
            clean.append('type="button"')
        if tag in {'input', 'textarea', 'form'}:
            clean.append('autocomplete="off"')
        self.result.append('<' + tag + (' ' + ' '.join(clean) if clean else '') + '>')

    def handle_startendtag(self, tag, attrs):
        self.handle_starttag(tag, attrs)
        if tag not in self.void:
            self.handle_endtag(tag)

    def handle_endtag(self, tag):
        if tag == 'style':
            self.in_style = False
        if tag == 'style' or tag in self.allowed - self.void:
            self.result.append('</' + tag + '>')

    def handle_data(self, data):
        if self.in_style:
            if re.search(r'@import|url\s*\(|expression\s*\(|https?://', data, re.I):
                raise ValueError('Unexpected CSS dependency')
            self.result.append(data)
        else:
            self.result.append(html.escape(data))


def run(report_path, upstream_path):
    report = Path(report_path).read_bytes().decode('utf-8')
    upstream = {x['id']: x for x in json.loads(Path(upstream_path).read_text(encoding='utf-8'))}
    blocks = re.findall(r'<article class="card"([^>]*)>([\s\S]*?)</article>', report)
    if len(blocks) != 30:
        raise ValueError('Expected exactly 30 report candidates')
    catalog = []
    manifest = []
    originals = ROOT / 'third_party/galaxy/catalog-originals'
    originals.mkdir(parents=True, exist_ok=True)
    reviews = {
        'A04': ('悬停旋转装饰按钮', '按钮', '仅展示', '悬停即显示旋转图形，不是真实请求加载状态；字号与倾斜变化不适合高密度后台。'),
        'A05': ('模拟下载动画按钮', '加载演示', '仅展示', '点击后按固定时长播放成功动画，未关联下载结果，不能用于真实任务进度或成功反馈。'),
        'A15': ('不定进度加载条', '加载', '备选', '动画循环从 0% 到 100% 再回到 0%，不是有实际百分比的进度条。'),
        'A17': ('双圆循环加载动画', '加载', '仅展示', '实际为两个持续旋转的圆形，并非对勾或成功反馈；不应表示保存成功。'),
        'A18': ('斜纹背景图案', '背景纹理', '仅展示', '实际为重复背景纹理，没有提示文本或状态语义，适合前台装饰，不是 alert 组件。'),
        'A19': ('悬停菜单图标', '导航演示', '备选', '仅有图标外观和悬停效果，不包含菜单展开、焦点管理或导航逻辑。'),
        'B03': ('职位／信息摘要卡', '信息展示', '备选', '原始内容是职位信息卡，可借鉴布局，但不是现成的 VPS 商品展示或购买组件。'),
        'B08': ('可悬停信息卡', '信息展示', '备选', '卡片的图标与内容展示没有实际保存、跳转功能；需结合真实内容重新适配。'),
    }
    for attrs, body in blocks:
        ident = re.search(r'<span class="id">([^<]+)', body)[1]
        source = upstream[ident]
        expected_url = 'https://github.com/uiverse-io/galaxy/blob/' + PIN + '/' + source['path']
        if source['url'] != expected_url or expected_url not in body:
            raise ValueError('Source mismatch for ' + ident)
        meta = dict((text(k), text(v)) for k, v in re.findall(r'<dt>(.*?)</dt><dd>(.*?)</dd>', body, re.S))
        title = text(re.search(r'<h3>(.*?)</h3>', body, re.S)[1])
        category = html.unescape(re.search(r'data-cat="([^"]+)"', attrs)[1])
        level = html.unescape(re.search(r'data-level="([^"]+)"', attrs)[1])
        cost = text(re.search(r'<span class="pill cost-[^"]+">(.*?)</span>', body)[1])
        group = re.search(r'data-group="([^"]+)"', attrs)[1]
        review = '候选原始样式尚未封装为正式 Blade 组件；需检查前缀、移动端、深色、长文本及键盘操作。'
        if ident in reviews:
            title, category, level, review = reviews[ident]
            meta['用途'] = review
            meta['适配'] = '需重新定义用途、命名空间和可访问性；原始效果不包含真实状态、进度或业务交互。'
        if ident in {'A13', 'A20'}:
            level = '备选'
            review = '仅悬停显示的提示需要补充键盘焦点及触屏替代交互，不能承载唯一的重要说明。'
        safe = DemoSanitizer()
        safe.feed(source['source'])
        safe.close()
        bg = '#1b1f24' if ident in {'A07', 'A15', 'A16', 'A19', 'B07'} else '#f4f5f3'
        csp = "default-src 'none'; style-src 'unsafe-inline'; script-src 'none'; img-src data:; form-action 'none'; base-uri 'none'"
        srcdoc = '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="referrer" content="no-referrer"><meta http-equiv="Content-Security-Policy" content="' + html.escape(csp, quote=True) + '"><style>html{min-height:100%}body{position:relative;margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;box-sizing:border-box;padding:24px;background:' + bg + ';font:14px/1.5 system-ui,sans-serif}*,*::before,*::after{box-sizing:border-box}</style></head><body>' + ''.join(safe.result) + '<style>@media(prefers-reduced-motion:reduce){*,*::before,*::after{animation:none!important;transition:none!important}}</style></body></html>'
        author = meta.get('作者', source['path'].split('/')[-1].split('_')[0])
        filename = ident + '__' + source['path'].replace('/', '__') + '.txt'
        (originals / filename).write_bytes(source['source'].encode('utf-8'))
        digest = hashlib.sha256(source['source'].encode()).hexdigest()
        entry = dict(id=ident, group=group, title=title, category=category, level=level, cost=cost, author=author, source_url=expected_url, path=source['path'], source_sha256=digest, dependency=meta.get('依赖', ''), proposed_use=meta.get('用途', ''), unsuitable=meta.get('不宜', ''), adaptation=meta.get('适配', ''), review=review, corrected=ident in reviews, srcdoc=srcdoc, tall=group == 'B' and ident != 'B09')
        catalog.append(entry)
        manifest.append({k: entry[k] for k in ['id', 'author', 'path', 'source_url', 'source_sha256']})
    out = ROOT / 'resources/catalog'
    out.mkdir(parents=True, exist_ok=True)
    (out / 'candidates.json').write_text(json.dumps(catalog, ensure_ascii=False, indent=2) + '\n', encoding='utf-8')
    (ROOT / 'third_party/galaxy/catalog-manifest.json').write_text(json.dumps({'commit': PIN, 'report_sha256': hashlib.sha256(report.encode()).hexdigest(), 'status': 'source verified; sandboxed candidates, not production components; browser verification not claimed', 'candidates': manifest}, ensure_ascii=False, indent=2) + '\n', encoding='utf-8')
    print('BUILT', len(catalog), 'SOURCE_VERIFIED', len(manifest), 'CORRECTED', len(reviews))


if __name__ == '__main__':
    run(sys.argv[1], sys.argv[2])
