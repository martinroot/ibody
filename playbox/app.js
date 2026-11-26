'use strict';
const PER_PAGE = 20;
const state = { data:null, filter:'', category:null, search:'', tag:'All', page:1, fav:false, tab:'explore' };
const $ = s => document.querySelector(s);
const $$ = s => [...document.querySelectorAll(s)];
const esc = s => String(s||'').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

function badgeClass(b){
  const n=b.toLowerCase();
  if(n.includes('new')) return 'new';
  if(n.includes('vip')) return 'vip';
  if(n.includes('trial')) return 'trial';
  if(n.includes('picture')) return 'picture';
  if(n.includes('blend')) return 'blend';
  if(n.includes('audio')) return 'audio';
  if(n.includes('4k')) return 'fourk';
  return '';
}
function filtered(){
  let a = state.data.items;
  if(state.category) a = a.filter(x => (x.cats||[]).includes(state.category));
  const f=state.filter;
  if(f==='With Sound') a=a.filter(x => x.badges.some(b=>/audio|sound/i.test(b)) || x.src==='With Audio');
  else if(f==='Picture') a=a.filter(x => x.kind==='picture' || x.badges.some(b=>/picture/i.test(b)));
  else if(f==='VIP Creators') a=a.filter(x => x.badges.some(b=>/vip/i.test(b)));
  else if(f==='4K') a=a.filter(x => x.badges.some(b=>/4k/i.test(b)) || x.src==='4K');
  else if(f==='New') a=a.filter(x => x.badges.some(b=>/new/i.test(b)) || x.src==='New');
  else if(f && f!=='All') a=a.filter(x => (x.cats||[]).includes(f));
  if(state.tag!=='All') a=a.filter(x => x.name.toLowerCase().includes(state.tag.toLowerCase()));
  if(state.fav) a=a.filter(x => localStorage.getItem('fav:'+x.id)==='1');
  if(state.search){
    const q=state.search.toLowerCase();
    a=a.filter(x => (x.name+' '+x.user).toLowerCase().includes(q));
  }
  return a;
}
function cardHTML(x, i){
  const badges=(x.badges||[]).slice(0,2).map(b=>`<span class="badge ${badgeClass(b)}">${esc(b==='AUDIO + VIDEO'?'WITH SOUND':b)}</span>`).join('');
  return `<article class="card" data-id="${x.id}">
    <img class="poster" loading="lazy" src="${x.poster}" alt="${esc(x.name)}">
    <div class="mini"><img loading="lazy" src="${x.poster}" alt=""><span class="num">${i%5+1}</span></div>
    <div class="shade"></div>
    <div class="body"><div class="title">${esc(x.name)}</div><div class="user">@${esc(x.user)}</div><div class="badges">${badges}</div></div>
  </article>`;
}
function promoHTML(){
  return `<div class="promo-card" id="promoCard"><h2>Custom<br>Image to Video</h2>
    <p>Create <b>longer</b> videos with<br><b>audio</b> from your prompts</p>
    <div class="demo"><span class="play">▶</span></div></div>`;
}
function renderGrid(){
  const items=filtered();
  const pages=Math.max(1,Math.ceil(items.length/PER_PAGE));
  if(state.page>pages) state.page=pages;
  const pageItems=items.slice((state.page-1)*PER_PAGE,state.page*PER_PAGE);
  const cols=[[],[],[],[],[]];
  pageItems.forEach((x,i)=>cols[i%5].push(cardHTML(x,i)));
  cols[0].splice(1,0,promoHTML());
  $('#grid').innerHTML=cols.map(c=>`<div class="col">${c.join('')}</div>`).join('');
  const nums=new Set([1,pages,state.page,state.page-1,state.page+1,2,3,4].filter(n=>n>=1&&n<=pages));
  const list=[...nums].sort((a,b)=>a-b);
  let html=`<button data-page="${state.page-1}" ${state.page===1?'disabled':''}>‹</button>`;
  let prev=0;
  for(const n of list){ if(prev&&n-prev>1) html+=`<button disabled>…</button>`; html+=`<button data-page="${n}" class="${n===state.page?'active':''}">${n}</button>`; prev=n; }
  html+=`<button data-page="${state.page+1}" ${state.page===pages?'disabled':''}>›</button>`;
  $('#pager').innerHTML=html;
}
function renderChips(){
  $('#chips').innerHTML=state.data.filters.map(f=>`<button class="chip ${state.filter===f?'active':''}" data-filter="${esc(f)}">${esc(f==='With Audio'?'With Sound':f)}</button>`).join('');
}
function renderCats(){
  $('#catMenu').innerHTML=['All',...state.data.categories.map(c=>c.name)].map(n=>`<button data-cat="${esc(n==='All'?'':n)}">${esc(n)}</button>`).join('');
  $('#catBtn').innerHTML=`${esc(state.category||'All')} <span class="caret">▾</span>`;
}
function renderTagFilters(){
  $('#tagFilters').innerHTML='<b>Filter By</b>'+state.data.tagFilters.map(t=>`<button class="chip ${state.tag===t?'active':''}" data-tag="${esc(t)}">${esc(t)}</button>`).join('');
}
function renderCollection(){
  const top=[...new Set(state.data.items.map(x=>x.user))].slice(0,18);
  const creators=top.map(u=>{const x=state.data.items.find(i=>i.user===u);return `<div class="creator"><img src="${x.poster}" alt=""><div>@${esc(u)}</div></div>`}).join('');
  $('#view-collection').innerHTML=`<div class="section-head">Collection</div><div class="creator-strip">${creators}</div><div class="grid">${state.data.items.slice(0,40).map((x,i)=>cardHTML(x,i)).join('')}</div>`;
}
function renderTrain(){
  $('#view-train').innerHTML=`<div class="train-hero"><h1>Train your own model</h1><p>300 Credits! For 1st Training. Turn your photos into a custom AI video model in minutes.</p></div>
  <div class="section-head">Popular templates</div><div class="grid">${state.data.items.filter(x=>x.kind==='picture').slice(0,20).map((x,i)=>cardHTML(x,i)).join('')}</div>`;
}
function openPlayer(id){
  const x=state.data.items.find(i=>i.id===id); if(!x) return;
  $('#player').hidden=false;
  $('#video').src=x.video||'';
  $('#video').poster=x.poster;
  $('#playerTitle').textContent=x.name;
  $('#playerUser').textContent='@'+x.user;
  $('#likeBtn').textContent=(localStorage.getItem('fav:'+x.id)==='1'?'♥ Liked':'♡ Like');
  $('#likeBtn').dataset.id=x.id;
  if(x.video) $('#video').play().catch(()=>{});
}
function closePlayer(){ $('#video').pause(); $('#video').src=''; $('#player').hidden=true; }
function toast(msg){ const t=document.createElement('div'); t.className='toast'; t.textContent=msg; document.body.append(t); setTimeout(()=>t.remove(),1800); }
function bind(){
  document.addEventListener('click',e=>{
    const t=e.target;
    const tab=t.closest('[data-tab]');
    if(tab){ e.preventDefault(); state.tab=tab.dataset.tab; $$('.tab').forEach(b=>b.classList.toggle('active',b.dataset.tab===state.tab)); $$('.view').forEach(v=>v.classList.toggle('active',v.id==='view-'+state.tab)); return; }
    const fc=t.closest('[data-filter]');
    if(fc){ state.filter=state.filter===fc.dataset.filter?'':fc.dataset.filter; state.page=1; renderChips(); renderGrid(); return; }
    const cc=t.closest('[data-cat]');
    if(cc){ state.category=cc.dataset.cat||null; state.page=1; $('#catBtn').parentElement.classList.remove('open'); renderCats(); renderGrid(); return; }
    const tg=t.closest('[data-tag]');
    if(tg){ state.tag=tg.dataset.tag; state.page=1; renderTagFilters(); renderGrid(); return; }
    const pg=t.closest('[data-page]');
    if(pg&&!pg.disabled){ state.page=+pg.dataset.page; renderGrid(); $('#grid').scrollIntoView({behavior:'smooth'}); return; }
    const card=t.closest('.card');
    if(card){ openPlayer(card.dataset.id); return; }
    if(t.closest('#promoCard')){ state.tab='train'; $$('.tab').forEach(b=>b.classList.toggle('active',b.dataset.tab==='train')); $$('.view').forEach(v=>v.classList.toggle('active',v.id==='view-train')); return; }
    if(t.closest('[data-close]')){ closePlayer(); return; }
    const info=t.closest('[data-info]');
    if(info){ e.preventDefault(); toast(info.dataset.info); return; }
    if(t.id==='catBtn'){ const d=$('#catBtn').parentElement; d.classList.toggle('open'); return; }
    if(!t.closest('.dropdown')) $('#catBtn').parentElement.classList.remove('open');
  });
  $('#searchToggle').onclick=()=>{ const r=$('#searchrow'); r.hidden=!r.hidden; if(!r.hidden) $('#searchInput').focus(); };
  $('#favToggle').onclick=()=>{ state.fav=!state.fav; state.page=1; $('#favToggle').classList.toggle('on',state.fav); renderGrid(); };
  $('#searchInput').oninput=e=>{ state.search=e.target.value.trim(); state.page=1; renderGrid(); };
  $('#likeBtn').onclick=e=>{ const id=e.target.dataset.id; const on=localStorage.getItem('fav:'+id)==='1'; if(on) localStorage.removeItem('fav:'+id); else localStorage.setItem('fav:'+id,'1'); e.target.textContent=on?'♡ Like':'♥ Liked'; toast(on?'Removed from favorites':'Added to favorites'); };
  $('#gateContinue').onclick=()=>{ localStorage.setItem('ageok','1'); $('#gate').hidden=true; };
  document.addEventListener('keydown',e=>{ if(e.key==='Escape') closePlayer(); });
}
async function init(){
  const res=await fetch('data.json'); state.data=await res.json();
  bind(); renderChips(); renderCats(); renderTagFilters(); renderGrid(); renderCollection(); renderTrain();
  if(localStorage.getItem('ageok')!=='1') $('#gate').hidden=false;
}
init();
