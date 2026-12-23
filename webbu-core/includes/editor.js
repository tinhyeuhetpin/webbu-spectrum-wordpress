acf.addAction('ready',()=>{
 const root=document.querySelector('[data-name=wbc_blocks]')
 if(!root)return
 const btn=document.createElement('button')
 btn.type='button';btn.className='button';btn.textContent='Xem trước MaxLab'
 root.before(btn)
 btn.onclick=()=>{
  const form=document.createElement('form')
  form.target='_blank';form.method='post';form.action=mlEditor.url
  function append(name,value){
   const input=document.createElement('input')
   input.type='hidden';input.name=name;input.value=value;form.append(input)
  }
  append('ml_preview',mlEditor.nonce)
  for(const el of document.querySelectorAll('[name^="acf[field_wbc_root_"]')){
   if(!/^acf\[field_wbc_root_(blocks|slides)\]/.test(el.name)||el.disabled||el.closest('.acf-clone')||(['checkbox','radio'].includes(el.type)&&!el.checked))continue
   const key=el.name.replace(/^acf/,'ml_acf')
   if(el.multiple)Array.from(el.selectedOptions,o=>append(key,o.value))
   else append(key,el.value)
  }
  append('ml_complete','1')
  document.body.append(form);form.submit();form.remove()
 }
 const key=location.hash.match(/^#ml-([a-z]+)$/)?.[1]
 if(!key)return
 setTimeout(()=>{
  document.querySelector('.edit-post-meta-boxes-main__presenter button[aria-expanded=false]')?.click()
  const target=key==='hero'?document.querySelector('[data-name=wbc_slides]'):root.querySelector('.values>.layout[data-layout="'+key+'"]')
  if(!target)return
  target.closest('.postbox.closed')?.querySelector('.handlediv')?.click()
  if(target.classList.contains('-collapsed'))target.querySelector('[data-name=collapse-layout], [data-event=collapse-layout]')?.click()
  setTimeout(()=>{target.scrollIntoView({block:'start'});target.animate([{background:'#d1ebff'},{background:'transparent'}],2200)},500)
 },1200)
})
