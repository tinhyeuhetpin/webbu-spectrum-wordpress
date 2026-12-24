(()=>{
 const sent=new Map()
 function count(event,place){
  const key=event+place,now=Date.now()
  if(now-(sent.get(key)||0)<1500)return
  sent.set(key,now)
  const {endpoint,id,language,nonce}=mlEvent
  const data=new URLSearchParams({action:'ml_event',id,language,nonce,event,place})
  if(!navigator.sendBeacon?.(endpoint,data))fetch(endpoint,{method:'POST',body:data,keepalive:true}).catch(()=>{})
 }
 document.addEventListener('click',e=>{
  const a=e.target.closest('a[href]')
  if(!a)return
  const event=a.dataset.mlDoc||({ 'tel:':'phone','mailto:':'email' })[a.protocol]||(a.hostname==='zalo.me'?'zalo':/\.pdf$/i.test(a.pathname)?'pdf':'')
  if(event)count(event,a.closest('.bar')?'bar':a.closest('.float')?'float':a.closest('footer')?'footer':'main')
 },{capture:true,passive:true})
 document.addEventListener('wpcf7mailsent',()=>count('form','main'))
})()
