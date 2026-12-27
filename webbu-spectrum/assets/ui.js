const controls=document.querySelectorAll('.ml-languages button[aria-expanded],header button[aria-expanded]')
function expand(button,open){
 button.setAttribute('aria-expanded',String(open))
 if(button.classList.contains('toggle'))button.nextElementSibling.classList.toggle('open',open)
 else button.nextElementSibling.hidden=!open
}
document.addEventListener('click',e=>{
 for(const button of controls){
 if(button.contains(e.target))expand(button,button.getAttribute('aria-expanded')!=='true')
 else if(!button.nextElementSibling.contains(e.target))expand(button,false)
 }
})
document.addEventListener('keydown',e=>{
 if(e.key==='Escape')for(const button of [...controls].reverse())if(button.getAttribute('aria-expanded')==='true'){
 expand(button,false);button.focus();break
 }
})
const up=document.querySelector('.float .up')
function scrollState(){if(up)up.hidden=scrollY<480}
scrollState();addEventListener('scroll',scrollState,{passive:true})
document.querySelectorAll('[data-slide]').forEach(b=>b.onclick=()=>document.querySelectorAll('.slide').forEach((s,i)=>{s.hidden=i!==Number(b.dataset.slide);const t=s.querySelector('template');if(!s.hidden&&t)t.replaceWith(t.content)}))
document.querySelectorAll('.player').forEach(b=>b.onclick=()=>{
 const y=b.dataset.youtube,el=document.createElement(y?'iframe':'video')
 el.title=b.getAttribute('aria-label')
 el.controls=true;el.allowFullscreen=true
 el.src=y?'https://www.youtube-nocookie.com/embed/'+y:b.dataset.mp4
 b.replaceWith(el);el.focus()
})

const consultation=document.querySelector('.ml-panel')
if(consultation&&'IntersectionObserver' in window){
 new IntersectionObserver(([entry])=>{
  document.body.classList.toggle('ml-form-visible',entry.isIntersecting)
 }).observe(consultation)
}

document.querySelectorAll('.ml-copy table,main article table').forEach(table=>{
 if(table.closest('.ml-scroll'))return
 const box=document.createElement('div')
 box.className='ml-scroll'
 box.tabIndex=0
 box.setAttribute('role','region')
 box.setAttribute('aria-label',document.documentElement.lang.startsWith('ko')?'표':'Bảng dữ liệu')
 table.before(box)
 box.append(table)
})
