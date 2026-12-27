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
