// Only loaded by the product editor. Parse inside an inert template, never in the live document.
(()=>{
'use strict'
const large='Bảng quá lớn. Hãy chia thành các bảng nhỏ hơn rồi dán lại.'
const missing='Dữ liệu sao chép chưa giữ được cấu trúc bảng. Vui lòng sao chép trực tiếp từ bảng nguồn hoặc sử dụng Excel.'
const el=name=>document.createElement(name)
function tsv(text){
 const rows=[]
 let row=[],value='',quoted=false
 for(let i=0;i<text.length;i++){
  const c=text[i]
  if(c==='"'&&quoted&&text[i+1]==='"'){value+='"';i++}
  else if(c==='"'&&(quoted||!value))quoted=!quoted
  else if(!quoted&&(c==='\t'||c==='\n')){
   row.push(value);value=''
   if(c==='\n'){rows.push(row);row=[]}
  }else value+=c
 }
 if(quoted)throw Error(missing)
 row.push(value);rows.push(row)
 if(!rows.every(r=>r.length===rows[0].length)||rows[0].length<2)throw Error(missing)
 const table=el('table')
 for(const cells of rows){
  const line=table.insertRow()
  for(const text of cells){
   const cell=line.insertCell()
   text.split('\n').forEach((value,i)=>{if(i)cell.append(el('br'));cell.append(value)})
  }
 }
 return table
}
function inline(node,out,depth=0){
 if(depth>48)throw Error(large)
 for(const child of node.childNodes){
  if(child.nodeType===3){out.append(child.textContent);continue}
  const tag=child.localName
  if(!tag||['script','style','svg','math','img','iframe','object','template','noscript','audio','video','form','link','input'].includes(tag))continue
  if(tag==='table')throw Error('Hãy sao chép riêng từng bảng, không lồng bảng.')
  if(['p','div','li'].includes(tag)&&out.textContent.trim()&&out.lastChild?.localName!=='br')out.append(el('br'))
  const clean=({b:'strong',i:'em'})[tag]||tag
  if(['strong','em','sub','sup','br'].includes(clean)){
   const sub=el(clean);out.append(sub);inline(child,sub,depth+1)
  }else inline(child,out,depth+1)
 }
}
function cleanTable(src,limits){
 const table=el('table')
 if(src.caption)inline(src.caption,table.createCaption())
 for(const row of src.rows){
  if(++limits.rows>1000)throw Error(large)
  const section=row.parentElement.localName
  const group=section==='thead'?table.createTHead():section==='tfoot'?table.createTFoot():table.tBodies[0]||table.createTBody()
  const tr=group.insertRow()
  for(const cell of row.cells){
   if(++limits.cells>8000||cell.colSpan>100||cell.rowSpan>1000)throw Error(large)
   const td=el(cell.localName)
   for(const attr of ['rowspan','colspan']){
    const span=cell.getAttribute(attr)
    if(span&&/^\d+$/.test(span)&&(Number(span)>1||attr==='rowspan'&&span==='0'))td.setAttribute(attr,span)
   }
   if(['col','row','colgroup','rowgroup'].includes(cell.scope))td.scope=cell.scope
   inline(cell,td)
   tr.append(td)
  }
 }
 if(!table.rows.length||!table.querySelector('th,td'))throw Error(missing)
 table.className='ml-technical'
 return table
}
function read(data){
 const html=data.getData('text/html'),text=data.getData('text/plain').replace(/\r\n?/g,'\n').replace(/\n$/,'')
 if(!/<table[\s>]/i.test(html)&&!text.includes('\t'))return []
 if(html.length>1500000||text.length>750000)throw Error(large)
 const tpl=el('template')
 tpl.innerHTML=html
 const sources=[...tpl.content.querySelectorAll('table')]
 if(sources.length>30)throw Error(large)
 if(!sources.length&&text.includes('\t')){
  if(text.split('\t').length>8001||text.split('\n').length>1001)throw Error(large)
  sources.push(tsv(text))
 }
 const limits={cells:0,rows:0}
 return sources.map(t=>cleanTable(t,limits))
}
function asBlock(table){
 const schema=wp.blocks.getBlockType('core/table')?.attributes?.body?.query?.cells?.query
 if(table.querySelector('[rowspan],[colspan]')&&(!schema?.rowspan||!schema?.colspan))throw Error('WordPress hiện tại chưa hỗ trợ ô gộp. Vui lòng cập nhật WordPress trước khi dán.')
 const rows=group=>Array.from(group?.rows||[],tr=>({cells:Array.from(tr.cells,td=>{
  const cell={tag:td.localName,content:td.innerHTML}
  for(const name of ['rowspan','colspan','scope'])if(td.hasAttribute(name))cell[name]=td.getAttribute(name)
  return cell
 })}))
 return wp.blocks.createBlock('core/table',{className:'ml-technical',hasFixedLayout:false,
  head:rows(table.tHead),body:rows(table.tBodies[0]),foot:rows(table.tFoot),caption:table.caption?.innerHTML||''})
}
const gutenberg=!!window.wp?.blocks&&!!document.getElementById('editor')
let classic,bookmark,selection
function remember(){
 if(gutenberg){
  const state=wp.data.select('core/block-editor')
  selection={id:state.getSelectedBlockClientId(),start:state.getSelectionStart(),end:state.getSelectionEnd()}
 }else if(classic)bookmark=classic.selection.getBookmark()
}
function insert(tables){
 if(!gutenberg){
  if(!classic||classic.isHidden())throw Error('Hãy chọn chế độ Trực quan.')
  classic.focus()
  if(bookmark)classic.selection.moveToBookmark(bookmark)
  classic.insertContent(tables.map(t=>t.outerHTML).join(''))
  return
 }
 const store='core/block-editor',state=wp.data.select(store),actions=wp.data.dispatch(store)
 const {id,start,end}=selection,block=state.getBlock(id),root=id?state.getBlockRootClientId(id):''
 if(!state.canInsertBlockType('core/table',root))throw Error('Hãy đặt con trỏ trong một đoạn văn ở nội dung chính.')
 const blocks=tables.map(asBlock)
 if(block?.name==='core/paragraph'&&start.clientId===id&&end.clientId===id&&Number.isInteger(start.offset)&&Number.isInteger(end.offset)){
  const rich=wp.richText.create({html:String(block.attributes.content||'')})
  const part=(a,b)=>wp.blocks.createBlock('core/paragraph',{...block.attributes,content:wp.richText.toHTMLString({value:wp.richText.slice(rich,a,b)})})
  const a=Math.min(start.offset,end.offset),b=Math.max(start.offset,end.offset)
  if(a>0)blocks.unshift(part(0,a))
  if(b<rich.text.length)blocks.push(part(b))
  actions.replaceBlocks([id],blocks)
 }else if(block?.name==='core/paragraph'&&!String(block.attributes.content||''))actions.replaceBlocks([id],blocks)
 else actions.insertBlocks(blocks,id?state.getBlockIndex(id,root)+1:undefined,root)
}
const dialog=el('dialog')
dialog.className='ml-paste-dialog'
dialog.innerHTML='<h2>Dán bảng thông số</h2><p>Sao chép bảng từ website, Excel hoặc Word rồi nhấn Ctrl + V trong ô bên dưới.</p><textarea aria-label="Dán bảng" placeholder="Ctrl + V để xem trước"></textarea><p role="status"></p><div class="ml-preview"></div><p><button type="button" class="button button-primary" disabled>Chèn vào nội dung</button> <button type="button" class="button">Hủy</button></p>'
document.body.append(dialog)
const preview=dialog.querySelector('.ml-preview'),status=dialog.querySelector('[role=status]'),[add,cancel]=dialog.querySelectorAll('button')
let pending=[]
function reset(){pending=[];preview.replaceChildren();add.disabled=true;status.textContent=''}
cancel.onclick=()=>dialog.close()
dialog.onclose=reset
add.onclick=()=>{try{insert(pending);dialog.close()}catch(e){status.textContent=e.message}}
function paste(event){
 const modal=event.target===dialog.querySelector('textarea')
 if(!modal&&!event.target.closest?.('[contenteditable=true],.block-editor-writing-flow'))return
 if(!event.clipboardData)return
 try{
  const tables=read(event.clipboardData)
  if(!tables.length&&!modal)return
  event.preventDefault();event.stopImmediatePropagation()
  if(!modal){remember();insert(tables);return}
  reset()
  if(!tables.length)throw Error(missing)
  pending=tables
  preview.append(...tables)
  status.textContent=tables.length+' bảng · '+tables.reduce((n,t)=>n+t.rows.length,0)+' hàng'
  add.disabled=false
 }catch(e){
  event.preventDefault();event.stopImmediatePropagation()
  if(modal){reset();status.textContent=e.message}else window.alert(e.message)
 }
}
dialog.addEventListener('paste',paste)
const button=el('button')
button.type='button';button.className='button ml-paste-button';button.textContent='Dán bảng thông số'
button.onmousedown=e=>e.preventDefault()
button.onclick=()=>{remember();dialog.showModal();dialog.querySelector('textarea').focus()}
const fields=el('button')
fields.type='button';fields.className='button ml-fields-button';fields.textContent='Thông tin sản phẩm'
fields.onclick=()=>{
 const panel=document.querySelector('.edit-post-meta-boxes-main__presenter button[aria-expanded]')
 if(panel?.getAttribute('aria-expanded')==='false')panel.click()
 requestAnimationFrame(()=>document.querySelector('[data-name="wbc_summary"] textarea')?.focus())
}
const wired=new WeakSet()
function wire(doc){
 if(!doc||wired.has(doc))return
 doc.addEventListener('paste',paste,true);wired.add(doc)
}
function mount(){
 const bar=document.querySelector('.editor-header__toolbar')||document.querySelector('#wp-content-media-buttons')
 if(bar&&!button.isConnected)bar.append(button)
 if(bar&&gutenberg&&!fields.isConnected&&document.querySelector('[data-name="wbc_summary"]'))bar.append(fields)
 const frame=document.querySelector('iframe[name="editor-canvas"]')
 if(frame&&!wired.has(frame)){
  wired.add(frame)
  frame.addEventListener('load',()=>wire(frame.contentDocument))
  wire(frame.contentDocument)
 }
}
if(gutenberg){
 document.addEventListener('paste',e=>{
  if(e.target.closest?.('.block-editor-writing-flow'))paste(e)
 },true)
 new MutationObserver(mount).observe(document.getElementById('editor'),{childList:true,subtree:true})
}else{
 const init=editor=>{if(editor?.id==='content'){classic=editor;wire(editor.getDoc())}}
 window.jQuery?.(document).on('tinymce-editor-init',(_,editor)=>init(editor))
 if(window.tinymce?.get('content')?.initialized)init(tinymce.get('content'))
}
mount()
})()
