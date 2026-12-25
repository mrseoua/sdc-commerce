/* V80: pure geometric calculation with independent tests; no network or price data. */
(function(){
'use strict';
const valid=(n,min,max)=>typeof n==='number'&&Number.isFinite(n)&&n>=min&&n<=max;
const ceilBlocks=n=>Math.max(1,Math.ceil(n- Math.min(1e-9,n*1e-10)));
function calculate(v){
    const fail=message=>({ok:false,message});
    if(!v||!['length','area'].includes(v.mode))return fail('Оберіть спосіб розрахунку.');
    let gross;
    if(v.mode==='area'){if(!valid(v.area,.01,10000000))return fail('Введіть коректну загальну площу стін.');gross=v.area;}
    else {if(!valid(v.length,.01,100000)||!valid(v.height,.01,100))return fail('Введіть коректну довжину та висоту стін.');gross=v.length*v.height;}
    if(!valid(v.other,0,10000000)||!Array.isArray(v.openings)||v.openings.length>30)return fail('Перевірте площу ділянок без блоків.');
    let openings=0;
    for(const o of v.openings){
        if(!valid(o.width,.01,1000)||!valid(o.height,.01,100)||!valid(o.count,1,10000)||!Number.isInteger(o.count))return fail('Заповніть ширину, висоту та цілу кількість кожного прорізу.');
        openings+=o.width*o.height*o.count;
    }
    const net=gross-openings-v.other;
    if(!(net>0.00000001))return fail('Площа прорізів та інших ділянок має бути меншою за площу стін.');
    if(!valid(v.blockLength,20,2000)||!valid(v.blockHeight,20,2000)||!valid(v.blockThickness,20,2000))return fail('Введіть три коректні розміри блока в міліметрах.');
    if(!valid(v.reserve,0,50))return fail('Запас має бути від 0 до 50%.');
    if(!valid(v.jointV,0,20)||!valid(v.jointH,0,20))return fail('Шви мають бути від 0 до 20 мм.');
    if(v.pallet!==null&&(!valid(v.pallet,1,10000)||!Number.isInteger(v.pallet)))return fail('Вкажіть цілу кількість блоків на піддоні або залиште поле порожнім.');
    const face=(v.blockLength+v.jointV)*(v.blockHeight+v.jointH)/1e6;
    const blockVolume=v.blockLength*v.blockHeight*v.blockThickness/1e9;
    const theoretical=net/face;
    const base=ceilBlocks(theoretical);
    const order=ceilBlocks(theoretical*(1+v.reserve/100));
    const pallets=v.pallet===null?null:Math.ceil(order/v.pallet);
    return {ok:true,gross,openings,net,wallVolume:net*v.blockThickness/1000,base,order,orderVolume:order*blockVolume,pallets,packed:pallets===null?null:pallets*v.pallet};
}
if(typeof module==='object'&&module.exports)module.exports={calculate};
if(typeof document==='undefined')return;
const calc=document.querySelector('[data-gas-calculator]');
if(!calc)return;
const form=calc.querySelector('[data-calc-form]'),fields=calc.querySelector('[data-calc-fields]'),openingList=calc.querySelector('[data-calc-openings]'),preset=calc.querySelector('[data-calc-preset]');
const get=k=>calc.querySelector('[data-calc-input="'+k+'"]');
const mode=()=>form.querySelector('input[name="sdc_calc_mode"]:checked')?.value||'area';
const val=el=>el.valueAsNumber;
const status=calc.querySelector('[data-calc-status]'),copy=calc.querySelector('[data-calc-copy]'),add=calc.querySelector('[data-calc-add]'),joint=calc.querySelector('[data-calc-joint]'),custom=calc.querySelector('[data-calc-custom]');
const fmt=new Intl.NumberFormat('uk-UA',{maximumFractionDigits:3}),fmtInt=new Intl.NumberFormat('uk-UA',{maximumFractionDigits:0});
const keys=['order','net','wallVolume','base','orderVolume','pallets','packed'];
const integerKeys=new Set(['base','order','pallets','packed']);
let last=null;
function read(){
    const inputs=['length','height','area','other','blockLength','blockHeight','blockThickness','reserve','jointV','jointH'];
    return {...Object.fromEntries(inputs.map(k=>[k,val(get(k))])),mode:mode(),pallet:get('pallet').value===''?null:val(get('pallet')),openings:[...openingList.querySelectorAll('[data-calc-opening]')].map(row=>Object.fromEntries(['width','height','count'].map(k=>[k,val(row.querySelector('[data-opening="'+k+'"]'))])))};
}
function update(){
    const v=read(),r=calculate(v);last=r.ok?{v,r}:null;
    for(const key of keys){const target=calc.querySelector('[data-calc-out="'+key+'"]');target.textContent=r.ok&&r[key]!==null?(integerKeys.has(key)?fmtInt:fmt).format(r[key]):'—';}
    for(const row of calc.querySelectorAll('[data-calc-pallet-result]'))row.hidden=!r.ok||r.pallets===null;
    copy.disabled=!r.ok;
    const text=r.ok?'Розраховано за вашими параметрами.':r.message;
    if(status.textContent!==text)status.textContent=text;
    calc.dataset.calcValid=String(r.ok);
}
function syncMode(){
    for(const panel of calc.querySelectorAll('[data-calc-mode]')){const active=panel.dataset.calcMode===mode();panel.hidden=!active;for(const input of panel.querySelectorAll('input'))input.disabled=!active;}
}
function syncPreset(){
    if(custom)custom.hidden=!!preset?.value;
    if(!preset||!preset.value)return;
    const dims=preset.value.split('x').map(Number);
    if(dims.length===3&&dims.every(n=>valid(n,20,2000))){['blockLength','blockHeight','blockThickness'].forEach((k,i)=>get(k).value=String(dims[i]));}
}
function syncCustom(){
    if(!preset)return;
    const match=[get('blockLength').value,get('blockHeight').value,get('blockThickness').value].join('x');
    preset.value=[...preset.options].some(o=>o.value===match)?match:'';
}
function syncJoint(){
    if(!joint)return;
    const v=get('jointV').value,h=get('jointH').value;
    joint.value=v===h?v:'';
    joint.placeholder=v===h?'0':'Різні';
}
function edited(e){
    delete calc.dataset.calcSubmitted;
    if(e.target.name==='sdc_calc_mode')syncMode();
    if(e.target===joint){
        get('jointV').value=joint.value;get('jointH').value=joint.value;
    }else if(e.target===get('jointV')||e.target===get('jointH'))syncJoint();
    if(e.target.matches('[data-calc-input^="block"]'))syncCustom();
    update();
}
form.addEventListener('input',edited);
form.addEventListener('change',e=>{if(e.target.name==='sdc_calc_mode')syncMode();if(e.target===preset)syncPreset();update();});
form.addEventListener('submit',e=>{
    e.preventDefault();update();
    if(last){calc.dataset.calcSubmitted='true';status.textContent='Розрахунок готовий. З урахуванням запасу '+fmt.format(last.v.reserve)+'%.';}
    else {
        const invalid=[...form.querySelectorAll('input:not(:disabled)')].find(input=>!input.validity.valid&&input!==joint);
        if(invalid){const detail=invalid.closest('details');if(detail)detail.open=true;if(custom?.contains(invalid))custom.hidden=false;invalid.focus();}
    }
});
add.addEventListener('click',()=>{
    if(openingList.children.length>=30)return;
    const row=calc.querySelector('[data-calc-opening-template]').content.cloneNode(true);
    openingList.appendChild(row);openingList.lastElementChild.querySelector('input').focus();
    add.disabled=openingList.children.length>=30;update();
});
openingList.addEventListener('click',e=>{const button=e.target.closest('[data-calc-remove]');if(button){button.closest('[data-calc-opening]').remove();add.disabled=false;add.focus();update();}});
copy.addEventListener('click',async()=>{
    if(!last)return;
    const {v,r}=last;
    const lines=['SDC — розрахунок газобетону','Розмір блока: '+[v.blockLength,v.blockHeight,v.blockThickness].join(' × ')+' мм','Чиста площа: '+fmt.format(r.net)+' м²','Об’єм кладки: '+fmt.format(r.wallVolume)+' м³','Запас: '+fmt.format(v.reserve)+'%','Блоків до замовлення: '+fmtInt.format(r.order)+' шт.','Об’єм блоків: '+fmt.format(r.orderVolume)+' м³','Шви (вертикальний / горизонтальний): '+v.jointV+' / '+v.jointH+' мм'];
    if(r.pallets!==null)lines.push('Цілих піддонів: '+fmtInt.format(r.pallets)+' ('+fmtInt.format(r.packed)+' шт.)');
    lines.push('Геометрична оцінка; ціну та наявність уточнюйте.');
    try{await navigator.clipboard.writeText(lines.join('\n'));status.textContent='Розрахунок скопійовано.';}
    catch(e){status.textContent='Не вдалося скопіювати. Перепишіть результати з таблиці.';}
});
fields.disabled=false;syncMode();syncPreset();syncJoint();update();
})();
