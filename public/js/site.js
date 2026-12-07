{
const mt=document.getElementById('mt'),menu=document.getElementById('menu'),hd=document.getElementById('hd');
if(mt){mt.addEventListener('click',()=>{const o=menu.classList.toggle('open');mt.setAttribute('aria-expanded',o)});
menu.addEventListener('click',e=>{if(e.target.tagName==='A'){menu.classList.remove('open');mt.setAttribute('aria-expanded','false')}});}
addEventListener('scroll',()=>hd&&hd.classList.toggle('sc',scrollY>10),{passive:true});
const io=new IntersectionObserver(es=>es.forEach(x=>{if(x.isIntersecting){x.target.classList.add('in');io.unobserve(x.target)}}),{threshold:.06});
document.querySelectorAll('.rv').forEach(s=>io.observe(s));
/* portfolio-filter + vergroting */
const fl=document.getElementById('filters'),grid=document.getElementById('grid');
if(fl&&grid){fl.addEventListener('click',e=>{const b=e.target.closest('button');if(!b)return;fl.querySelectorAll('button').forEach(x=>x.setAttribute('aria-pressed',x===b));const c=b.dataset.c;grid.querySelectorAll('button').forEach(x=>{x.hidden=!(c==='Alles'||x.dataset.c===c)})});
const lb=document.getElementById('lb'),lbi=document.getElementById('lbi');
grid.addEventListener('click',e=>{const b=e.target.closest('button');if(!b)return;lbi.src=b.dataset.src;lbi.alt=b.querySelector('img').alt;try{lb.showModal()}catch(_){lb.setAttribute('open','')}});
lb.addEventListener('click',e=>{if(e.target===lb||e.target.classList.contains('x'))lb.close()});}
/* knop "Boek deze shoot" vult het formulier */
const sel=document.getElementById('shoot');
document.addEventListener('click',e=>{const a=e.target.closest('[data-shoot]');if(a&&sel){const o=[...sel.options].find(o=>o.value===a.dataset.shoot);if(o)sel.value=o.value}});
const links=menu?[...menu.querySelectorAll('a:not(.btn)')]:[];
const so=new IntersectionObserver(es=>es.forEach(x=>{if(x.isIntersecting)links.forEach(a=>a.classList.toggle('on',a.hash==='#'+x.target.id))}),{rootMargin:'-45% 0px -50% 0px'});
document.querySelectorAll('section[id]').forEach(s=>so.observe(s));
/* bolletjes onder de veegbare rijen */
document.querySelectorAll('[data-dots]').forEach(r=>{const d=document.getElementById(r.dataset.dots);if(!d)return;const dots=[...d.children];
 r.addEventListener('scroll',()=>{const kids=[...r.children];let best=0,bd=1e9;const c=r.scrollLeft+r.clientWidth/2;kids.forEach((k,i)=>{const m=k.offsetLeft+k.offsetWidth/2,dd=Math.abs(m-c);if(dd<bd){bd=dd;best=i}});dots.forEach((x,i)=>x.classList.toggle('on',i===best))},{passive:true})});
}
