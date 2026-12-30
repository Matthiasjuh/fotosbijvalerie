{
/* hamburgermenu (drie streepjes) op elk scherm */
const mt=document.getElementById('mt'),menu=document.getElementById('menu'),hd=document.getElementById('hd');
const setMenu=open=>{
 mt.setAttribute('aria-expanded',open);mt.setAttribute('aria-label',open?'Menu sluiten':'Menu openen');
 document.body.classList.toggle('noscroll',open);document.body.classList.toggle('menu-open',open);
 if(open){menu.hidden=false;requestAnimationFrame(()=>menu.classList.add('open'));menu.querySelector('a').focus()}
 else{menu.classList.remove('open');setTimeout(()=>{if(!menu.classList.contains('open'))menu.hidden=true},300)}
};
if(mt&&menu){
 mt.addEventListener('click',()=>setMenu(mt.getAttribute('aria-expanded')!=='true'));
 addEventListener('keydown',e=>{if(e.key==='Escape'&&mt.getAttribute('aria-expanded')==='true'){setMenu(false);mt.focus()}});
}
addEventListener('scroll',()=>hd&&hd.classList.toggle('sc',scrollY>10),{passive:true});
const io=new IntersectionObserver(es=>es.forEach(x=>{if(x.isIntersecting){x.target.classList.add('in');io.unobserve(x.target)}}),{threshold:.06});
document.querySelectorAll('.rv').forEach(s=>io.observe(s));
/* portfolio-filter + vergroting */
const fl=document.getElementById('filters'),grid=document.getElementById('grid');
if(fl&&grid){fl.addEventListener('click',e=>{const b=e.target.closest('button');if(!b)return;fl.querySelectorAll('button').forEach(x=>x.setAttribute('aria-pressed',x===b));const c=b.dataset.c;grid.querySelectorAll('button').forEach(x=>{x.hidden=!(c==='Alles'||x.dataset.c===c)})});
const lb=document.getElementById('lb'),lbi=document.getElementById('lbi');
grid.addEventListener('click',e=>{const b=e.target.closest('button');if(!b)return;lbi.src=b.dataset.src;lbi.alt=b.querySelector('img').alt;try{lb.showModal()}catch(_){lb.setAttribute('open','')}});
lb.addEventListener('click',e=>{if(e.target===lb||e.target.classList.contains('x'))lb.close()});}
}
