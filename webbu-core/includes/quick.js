document.querySelector('#wp-admin-bar-ml-quick a')?.addEventListener('click',e=>{
 e.preventDefault()
 const old=document.querySelectorAll('.ml-edit-link')
 if(old.length){old.forEach(a=>a.remove());return}
 for(const el of document.querySelectorAll('main>section,footer,.bar')){
  const name=[...el.classList].find(c=>c!=='band')||'footer'
  const option=name==='footer'||name==='bar'
  if(option&&!mlQuick.options)continue
  const a=document.createElement('a')
  a.className='ml-edit-link'
  a.href=option?mlQuick.options+(name==='bar'?'appearance':'footer'):mlQuick.page+'#ml-'+name
  a.textContent='✎ Sửa '+(el.querySelector('h1,h2')?.textContent||name)
  a.style.cssText='display:block;position:relative;z-index:5;background:#102f4d;color:white;padding:6px 5%;font:14px sans-serif'
  el.before(a)
 }
})
