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
