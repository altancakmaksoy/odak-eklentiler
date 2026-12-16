(function(){
function yukle(src){return new Promise(function(ok,hata){var s=document.createElement('script');s.src=src;s.onload=ok;s.onerror=hata;document.head.appendChild(s);});}
function kisalt(el,satir){
  var cs=el.ownerDocument.defaultView.getComputedStyle(el);
  var lh=parseFloat(cs.lineHeight);if(isNaN(lh))lh=parseFloat(cs.fontSize)*1.2;
  var max=lh*satir+1;
  el.style.display='block';el.style.webkitLineClamp='unset';el.style.overflow='visible';el.style.maxHeight='none';
  if(el.scrollHeight<=max)return;
  var html=el.innerHTML,metin=el.textContent;
  if(el.children.length){ // ilk <b> gibi etiketleri koru: sadece son metin düğümünü kısalt
    var dugumler=[],w=el.ownerDocument.createTreeWalker(el,4);while(w.nextNode())dugumler.push(w.currentNode);
    var son=dugumler[dugumler.length-1],tam=son.textContent,lo=0,hi=tam.length;
    while(lo<hi){var m=(lo+hi+1)>>1;son.textContent=tam.slice(0,m).replace(/[\s·,.;:-]+$/,'')+'…';if(el.scrollHeight<=max)lo=m;else hi=m-1;}
    son.textContent=tam.slice(0,lo).replace(/[\s·,.;:-]+$/,'')+'…';return;
  }
  var a=0,b=metin.length;
  while(a<b){var k=(a+b+1)>>1;el.textContent=metin.slice(0,k).replace(/[\s,.;:-]+$/,'')+'…';if(el.scrollHeight<=max)a=k;else b=k-1;}
  el.textContent=metin.slice(0,a).replace(/[\s,.;:-]+$/,'')+'…';
}
var ilanUrl=location.origin+location.pathname;
var hazir=null,dosyaAdi='katalog.pdf';
function uret(){
  if(hazir)return hazir;
  hazir=(async function(){
    if(!window.html2canvas)await yukle('https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js');
    if(!window.jspdf)await yukle('https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js');
    if(document.fonts&&document.fonts.ready)await document.fonts.ready;
    var sayfa=document.querySelector('.sayfa');
    var tuval=await html2canvas(sayfa,{scale:3,useCORS:true,backgroundColor:'#ffffff',logging:false,windowWidth:1100,windowHeight:1400,scrollX:0,scrollY:0,
      onclone:function(d){
        d.documentElement.classList.add('odak-pdf');
        var s=d.querySelector('.sayfa');s.style.zoom='1';s.style.margin='0';s.style.boxShadow='none';
        var h=d.querySelector('.sayfa h1');if(h)kisalt(h,3);
        var ac=d.querySelector('.sayfa .ac');if(ac)kisalt(ac,4);
        var et=d.querySelector('.sayfa .et');if(et)kisalt(et,2);
      }});
    var pdf=new window.jspdf.jsPDF({unit:'mm',format:'a4',orientation:'portrait',compress:true});
    var jpgUrl=tuval.toDataURL('image/jpeg',0.92);pdf.addImage(jpgUrl,'JPEG',0,0,210,297);pdf.link(0,0,210,297,{url:ilanUrl});
    var no=((document.querySelector('.ust .no b')||{}).textContent||'').trim();
    var ad=((document.querySelector('.sayfa h1')||{}).textContent||'katalog').replace(/[’']/g,'').replace(/[^0-9A-Za-zÇĞİÖŞÜçğıöşü ]+/g,' ').trim().replace(/\s+/g,' ').slice(0,60);
    dosyaAdi='ODAK-'+(no?no+'-':'')+'Katalog.pdf';
    var jpg=await new Promise(function(ok){tuval.toBlob(ok,'image/jpeg',0.92);});return {pdf:pdf.output('blob'),jpg:jpg};
  })();
  hazir.catch(function(){hazir=null;});
  return hazir;
}
function indir(blob){
  var u=URL.createObjectURL(blob),a=document.createElement('a');a.href=u;a.download=dosyaAdi;document.body.appendChild(a);a.click();a.remove();
  setTimeout(function(){URL.revokeObjectURL(u);},60000);
}
function paylasabilir(){try{return !!(navigator.canShare&&navigator.canShare({files:[new File([new Blob(['x'])],'a.jpg',{type:'image/jpeg'})]}));}catch(e){return false;}}
var sonBlob=null;
async function tikla(btn,islem){
  var eski=btn.dataset.etiket;
  if(sonBlob){ // hazır: dokunuş anında işlem (iPhone paylaşımı için şart)
    if(islem==='paylas'){
      try{await navigator.share({files:[new File([sonBlob.jpg],dosyaAdi.replace(/\.pdf$/,'.jpg'),{type:'image/jpeg'})],text:ilanUrl});}
      catch(e){if(e&&e.name!=='AbortError')indir(sonBlob.pdf);}
    }else indir(sonBlob.pdf);
    return;
  }
  btn.disabled=true;btn.textContent='HAZIRLANIYOR…';
  try{
    sonBlob=await uret();
    btn.textContent=islem==='paylas'?'HAZIR — PAYLAŞ':'HAZIR — İNDİR';
  }catch(e){
    alert('PDF oluşturulamadı. Lütfen sayfayı yenileyip tekrar deneyin.');btn.textContent=eski;
  }finally{btn.disabled=false;}
}
document.addEventListener('DOMContentLoaded',function(){
  var bar=document.querySelector('.bar');if(!bar)return;
  var yaz=bar.querySelector('button');
  var grup=document.createElement('div');grup.className='odak-btnlar';
  function ekle(etiket,islem,sinif){var b=document.createElement('button');b.type='button';b.className=sinif;b.textContent=etiket;b.dataset.etiket=etiket;b.addEventListener('click',function(){tikla(b,islem);});grup.appendChild(b);return b;}
  if(paylasabilir())ekle('WHATSAPP’TA PAYLAŞ','paylas','odak-pay-btn');
  ekle('PDF İNDİR','indir','odak-pdf-btn');
  if(yaz){yaz.textContent='YAZDIR';yaz.classList.add('odak-yaz-btn');bar.insertBefore(grup,yaz);grup.appendChild(yaz);}else bar.appendChild(grup);
  var span=bar.querySelector('span');if(span)span.textContent=paylasabilir()?'WhatsApp’ta Paylaş katalogu görsel olarak gönderir; PDF için PDF İndir’e dokunun.':'Kataloğu indirmek için PDF İndir’e tıklayın.';
});
window.addEventListener('load',function(){setTimeout(function(){uret().then(function(b){sonBlob=b;document.querySelectorAll('.odak-btnlar button[data-etiket]').forEach(function(x){x.textContent=x.dataset.etiket;});}).catch(function(){});},300);});
})();
