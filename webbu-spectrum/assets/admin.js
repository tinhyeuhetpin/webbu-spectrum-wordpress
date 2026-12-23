document.addEventListener('click',e=>{
 const b=e.target
 if(!b.matches('.pick,.clear-media'))return
 const td=b.closest('td'),input=td.querySelector('input'),preview=td.querySelector('span')
 if(b.matches('.clear-media')){input.value='';preview.replaceChildren();return}
 const frame=wp.media({multiple:false,library:{type:input.id==='movie'?'video':'image'}})
 frame.on('select',()=>{
 const a=frame.state().get('selection').first().toJSON()
 input.value=a.id
 preview.textContent=a.filename
 if(a.type==='image'){let i=new Image(140);i.src=a.url;preview.replaceChildren(i)}
 })
 frame.open()
})
