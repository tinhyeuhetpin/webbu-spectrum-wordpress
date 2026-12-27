document.querySelectorAll('.ml-gallery').forEach(gallery=>{
 const main=gallery.querySelector('[data-main]')
 const buttons=gallery.querySelectorAll('[data-large]')
 buttons.forEach(button=>button.addEventListener('click',()=>{
  const image=button.querySelector('template').content.querySelector('img')
  if(!main||!image)return
  main.replaceChildren(image.cloneNode(true))
  main.href=button.dataset.large
  buttons.forEach(item=>item.setAttribute('aria-pressed',String(item===button)))
 }))
})

document.querySelectorAll('.ml-abstract').forEach(box=>{
 const p=box.querySelector('p'),btn=box.querySelector('button'),more=btn.textContent
 function measure(){
  if(btn.getAttribute('aria-expanded')==='true')return
  p.classList.add('ml-fold')
  btn.hidden=p.scrollHeight<=p.clientHeight+1
  if(btn.hidden)p.classList.remove('ml-fold')
 }
 btn.onclick=()=>{
  const open=btn.getAttribute('aria-expanded')!=='true'
  btn.setAttribute('aria-expanded',String(open))
  btn.textContent=open?btn.dataset.less:more
  p.classList.toggle('ml-fold',!open)
  if(!open&&box.getBoundingClientRect().top<0)box.scrollIntoView({block:'center'})
 }
 measure()
 if(window.ResizeObserver)new ResizeObserver(measure).observe(box)
})

if(window.ResizeObserver){
 const observe=new ResizeObserver(entries=>{
  for(const {target} of entries){
   const box=target.closest('.ml-scroll')
   if(!box)continue
   const wide=box.scrollWidth>box.clientWidth+1
   box.tabIndex=wide?0:-1
   let note=box.previousElementSibling
   if(!note?.classList.contains('ml-swipe')){
    if(!wide)continue
    note=document.createElement('span')
    note.className='ml-swipe'
    note.textContent=document.documentElement.lang.startsWith('ko')?'좌우로 밀어 표 전체를 확인하세요.':'Vuốt ngang để xem đầy đủ bảng.'
    box.before(note)
   }
   note.hidden=!wide
  }
 })
 document.querySelectorAll('.ml-product .ml-copy table').forEach(t=>{observe.observe(t);observe.observe(t.parentElement)})
}
