jQuery(function($){
 const root=document.querySelector('.ml-order')
 if(!root||!window.mlOrder)return
 const by=id=>document.getElementById('ml-'+id)
 const body=root.querySelector('tbody'),sync=by('sync'),status=by('status')
 const rows=Array.from(body.rows),initial=sync.checked
 const ordered=()=>Array.from(body.rows)
 const visible=()=>ordered().filter(row=>!row.hidden)
 const dirty=()=>initial!==sync.checked||ordered().some((row,i)=>row!==rows[i])
 let slots=[],busy=false,leaving=false
 function refresh(){
  const all=ordered()
  slots=[]
  const query=by('search').value.trim().toLowerCase(),term=by('category').value
  all.forEach((row,i)=>{
   row.hidden=!!((term&&!row.dataset.categories.split(',').includes(term))||!(row.cells[3].querySelector('strong').textContent+' '+row.cells[4].textContent).toLowerCase().includes(query))
   row.querySelector('input').value=i+1
   if(!row.hidden)slots.push(i)
  })
  by('total').textContent=slots.length+' / '+rows.length+' sản phẩm'
  status.textContent=dirty()?'Có thay đổi chưa lưu':''
  by('undo').disabled=!dirty()
 }
 function merge(all,items){
  slots.forEach((slot,i)=>all[slot]=items[i])
  body.replaceChildren(...all)
  refresh()
 }
 function move(row,position,focus){
  const list=visible(),from=list.indexOf(row)
  if(from<0)return
  const to=Math.min(list.length-1,Math.max(0,position))
  list.splice(from,1)
  list.splice(to,0,row)
  merge(ordered(),list)
  focus.focus({preventScroll:true})
  row.scrollIntoView({block:'center'})
 }
 let before
 $(body).sortable({handle:'.ml-grip',items:'> tr:not([hidden])',axis:'y',placeholder:'ml-placeholder',forcePlaceholderSize:true,scroll:true,scrollSensitivity:80,
  start(){before=ordered().filter(row=>row.dataset.id)},stop(){merge(before,visible())}})
 body.addEventListener('click',e=>{
  const b=e.target.closest('[data-move]')
  if(!b||busy)return
  const row=b.closest('tr'),list=visible(),at=list.indexOf(row)
  move(row,{first:0,last:list.length-1,up:at-1,down:at+1}[b.dataset.move],b)
 })
 body.addEventListener('change',e=>{
  const field=e.target
  if(busy||field.type!=='number')return
  const to=slots.indexOf(field.valueAsNumber-1)
  if(to<0){refresh();status.textContent='Chọn số vị trí đang hiện hoặc bỏ bộ lọc.';return}
  move(field.closest('tr'),to,field)
 })
 body.addEventListener('keydown',e=>{if(e.key==='Enter'&&e.target.type==='number')e.target.blur()})
 by('search').oninput=by('category').onchange=sync.onchange=refresh
 by('undo').onclick=()=>{body.replaceChildren(...rows);sync.checked=initial;refresh()}
 by('lang').onchange=e=>{
  const url=new URL(location.href)
  url.searchParams.set('language',e.target.value)
  e.target.value=mlOrder.language
  location.assign(url)
 }
 window.addEventListener('beforeunload',e=>{if(!leaving&&dirty()){e.preventDefault();e.returnValue=''}})
 async function save(restore){
  if(busy||restore&&!confirm('Khôi phục các ngôn ngữ ghi trên nút và bỏ thay đổi chưa lưu?'))return
  busy=true
  root.inert=true
  status.textContent='Đang lưu…'
  try{
   const data=new URLSearchParams({...mlOrder,action:'ml_save_order',ids:JSON.stringify(ordered().map(r=>Number(r.dataset.id))),sync:sync.checked?'1':'0',restore:restore?'1':'0'})
   const response=await fetch(ajaxurl,{method:'POST',body:data})
   const result=await response.json()
   if(!result.success)throw Error(result.data?.message||'Phiên hết hạn. Hãy tải lại.')
   leaving=true
   sessionStorage.setItem('ml-order-message',result.data.message)
   location.reload()
  }catch(error){status.textContent=error.message;busy=false;root.inert=false}
 }
 by('submit').onclick=()=>save(false)
 if(by('restore'))by('restore').onclick=()=>save(true)
 refresh()
 status.textContent=sessionStorage.getItem('ml-order-message')||''
 sessionStorage.removeItem('ml-order-message')
})
