// Exercise only our own filtering logic against an in-memory fixture, not a browser.
import {readFileSync} from 'node:fs';
import vm from 'node:vm';
import assert from 'node:assert/strict';
const items = JSON.parse(readFileSync(new URL('../resources/catalog/candidates.json', import.meta.url), 'utf8'));
function field() { return {value:'', handlers:{}, addEventListener(name, handler) {this.handlers[name]=handler;}}; }
const group=field(), category=field(), level=field(), search=field(), reset=field();
const count={textContent:''}, empty={hidden:true};
const cards=items.map(item=>({dataset:{group:item.group,category:item.category,level:item.level,search:[item.id,item.title,item.author,item.category,item.review].join(' ')},hidden:false}));
const controls={'[name="group"]':group,'[name="category"]':category,'[name="level"]':level,'[name="search"]':search,'[data-idchomesui-count]':count,'[data-idchomesui-empty]':empty,'[data-idchomesui-reset]':reset};
const root={querySelector(selector){return controls[selector];},querySelectorAll(){return cards;}};
vm.runInNewContext(readFileSync(new URL('../resources/js/catalog.js',import.meta.url),'utf8'),{document:{querySelector(){return root;}}});
assert.equal(count.textContent,'30');
group.value='A';group.handlers.change();assert.equal(count.textContent,'20');
group.value='B';group.handlers.change();assert.equal(count.textContent,'10');
reset.handlers.click();search.value='A18';search.handlers.input();assert.equal(count.textContent,'1');
assert.equal(cards.filter(x=>!x.hidden)[0].dataset.category,'背景纹理');
search.value='no-such-candidate';search.handlers.input();assert.equal(count.textContent,'0');assert.equal(empty.hidden,false);
reset.handlers.click();assert.equal(count.textContent,'30');assert.equal(empty.hidden,true);
console.log('CATALOG_FILTER_GROUP_SEARCH_EMPTY_AND_RESET_OK');
