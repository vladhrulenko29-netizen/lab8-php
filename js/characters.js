$(function(){
const REMOTE='http://lab.vntu.org/api-server/lab7.php',PROXY='proxy.php';
let items=[],state={field:null,asc:true};
function norm(r){if(typeof r==='string')r=JSON.parse(r);if(Array.isArray(r))return r;if(r&&Array.isArray(r.data))return r.data;if(r&&Array.isArray(r.characters))return r.characters;if(r&&typeof r==='object')return Object.values(r);return [];}
function esc(v){return $('<div>').text(v==null?'':String(v)).html();}
function render(){const $t=$('#charactersTable tbody').empty();if(!items.length){$t.append('<tr><td colspan="4">Дані відсутні.</td></tr>');return;}$.each(items,function(i,x){$t.append('<tr><td>'+(i+1)+'</td><td>'+esc(x.name||x.Name)+'</td><td>'+esc(x.affiliation||x.Affiliation)+'</td><td>'+esc(x.rank||x.title||x.location||x.description)+'</td></tr>');});}
function sortBy(f){if(state.field===f)state.asc=!state.asc;else{state.field=f;state.asc=true;}items.sort((a,b)=>{const A=String(a[f]||'').toLowerCase(),B=String(b[f]||'').toLowerCase();return A<B?(state.asc?-1:1):A>B?(state.asc?1:-1):0;});render();$('#tableStatus').text('Відсортовано за "'+f+'" ('+(state.asc?'A-Z':'Z-A')+').').attr('class','status-box success');}
function load(url,fb){$('#tableStatus').text('Завантаження даних...').attr('class','status-box');$.ajax({url:url,method:'GET',dataType:'json',cache:false,timeout:8000,success:function(r){items=norm(r);render();$('#tableStatus').text('Завантажено записів: '+items.length+' ('+(url===REMOTE?'прямий запит':'proxy.php')+').').attr('class','status-box success');},error:function(){if(fb)load(PROXY,false);else{$('#tableStatus').text('Помилка отримання даних.').attr('class','status-box error');$('#charactersTable tbody').html('<tr><td colspan="4">Помилка завантаження.</td></tr>');}}});}
$('#refreshTableBtn').on('click',()=>load(REMOTE,true));
$('#sortNameBtn').on('click',()=>sortBy('name'));
$('#sortAffiliationBtn').on('click',()=>sortBy('affiliation'));
load(REMOTE,true);
});