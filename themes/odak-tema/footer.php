</main>
<footer class="ftr">
	<div class="wrap ftr-in">
		<div class="stack">
			<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo odak_logo(); ?></a>
			<p><?php echo esc_html( odak_m( 'alt_metin' ) ); ?></p>
		</div>
		<nav aria-label="Alt menü"><h3>Site</h3><ul>
			<li><a href="<?php echo esc_url( odak_url( 'portfoy' ) ); ?>">Portföyümüz</a></li>
			<li><a href="<?php echo esc_url( odak_url( 'ekibimiz' ) ); ?>">Ekibimiz</a></li>
			<li><a href="<?php echo esc_url( odak_url( 'bulten' ) ); ?>">Emlak Bülteni</a></li>
			<li><a href="<?php echo esc_url( odak_url( 'hakkimizda' ) ); ?>">Hakkımızda</a></li>
			<li><a href="<?php echo esc_url( odak_url( 'iletisim' ) ); ?>">İletişim</a></li>
		</ul></nav>
		<div><h3>Bize ulaşın</h3><ul>
			<li><a href="<?php echo esc_url( odak_harita_link() ); ?>" target="_blank" rel="noopener"><?php echo nl2br( esc_html( odak_i( 'adres' ) ) ); ?></a></li>
			<li><a href="tel:<?php echo esc_attr( odak_tel_link() ); ?>"><?php echo esc_html( odak_i( 'telefon' ) ); ?></a></li>
			<li><a href="mailto:<?php echo esc_attr( odak_i( 'eposta' ) ); ?>"><?php echo esc_html( odak_i( 'eposta' ) ); ?></a></li>
			<li><a href="https://www.instagram.com/odakemlakmoda/" target="_blank" rel="noopener">Instagram · @odakemlakmoda</a></li>
			<li><a href="<?php echo esc_url( home_url( '/panel/' ) ); ?>" rel="nofollow">Danışman girişi</a></li>
		</ul></div>
	</div>
	<div class="wrap legal"><span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> Odak Emlak Danışmanlık. Tüm hakları saklıdır.</span><?php $giz = get_page_by_path( 'gizlilik' ); if ( $giz && 'publish' === $giz->post_status ) : ?><a href="<?php echo esc_url( get_permalink( $giz ) ); ?>">Gizlilik ve Çerez Politikası</a><?php endif; ?><a href="<?php echo esc_url( home_url( '/cikis/' ) ); ?>" rel="nofollow">Ticari iletiden çıkış</a></div>
</footer>
<script>
(function(){var b=document.getElementById('menuBtn'),n=document.getElementById('nav');
if(b){b.addEventListener('click',function(){var o=n.classList.toggle('open');b.setAttribute('aria-expanded',o)})}
document.addEventListener('click',function(e){
 var t=e.target.closest('.thumbs button');
 if(t){var m=document.getElementById('anaGorsel');m.src=t.getAttribute('data-full');m.removeAttribute('srcset');document.querySelectorAll('.thumbs button').forEach(function(x){x.classList.toggle('on',x===t)})}
 if(e.target.closest('#linkKopyala')){var s=document.getElementById('kopyaMsg');
  if(navigator.clipboard){navigator.clipboard.writeText(location.href).then(function(){s.textContent='Link kopyalandı.'},function(){s.textContent=location.href})}else{s.textContent=location.href}}
});
var sl=document.getElementById('heroSlayt');
if(sl&&sl.children.length>1&&!(window.matchMedia&&matchMedia('(prefers-reduced-motion: reduce)').matches)){var si=0;setInterval(function(){sl.children[si].classList.remove('on');si=(si+1)%sl.children.length;sl.children[si].classList.add('on')},4800)}
/* Harita: MapLibre + OpenFreeMap vektor karolari, markaya gore stil.
   Ekrana girene kadar baslatilmaz. */
var ODAK_POI_ULASIM=['railway','ferry_terminal','harbor'],ODAK_POI_EGITIM=['school','college','university'],
    ODAK_POI_YESIL=['park','garden','playground'],ODAK_POI_MARKET=['grocery'];
var ODAK_POI_FILTRE=['any',
 ['match',['get','class'],ODAK_POI_ULASIM,true,false],
 ['match',['get','class'],ODAK_POI_EGITIM,true,false],
 ['match',['get','class'],ODAK_POI_YESIL,true,false],
 ['all',['==',['get','class'],'hospital'],['==',['get','subclass'],'hospital']],
 ['all',['match',['get','class'],ODAK_POI_MARKET,true,false],['>=',['zoom'],16]]];
var ODAK_POI_RENK=['case',
 ['match',['get','class'],ODAK_POI_ULASIM,true,false],'#B9975B',
 ['match',['get','class'],ODAK_POI_YESIL,true,false],'#5E9A7B',
 '#8FA0D8'];
var ODAK_HARITA_STIL=function(){
 var yol=function(c,renk,w0,w1,id){return {id:id,type:'line',source:'ofm','source-layer':'transportation',
  filter:['all',['==',['geometry-type'],'LineString'],['match',['get','class'],c,true,false]],
  layout:{'line-cap':'round','line-join':'round'},
  paint:{'line-color':renk,'line-width':['interpolate',['exponential',1.5],['zoom'],10,w0,18,w1]}};};
 return {version:8,name:'Odak',glyphs:'https://tiles.openfreemap.org/fonts/{fontstack}/{range}.pbf',
  sources:{ofm:{type:'vector',url:'https://tiles.openfreemap.org/planet'}},
  layers:[
   {id:'zemin',type:'background',paint:{'background-color':'#0B1030'}},
   {id:'park',type:'fill',source:'ofm','source-layer':'park',paint:{'fill-color':'#122058','fill-opacity':.85}},
   {id:'yesil',type:'fill',source:'ofm','source-layer':'landcover',filter:['match',['get','class'],['wood','grass'],true,false],paint:{'fill-color':'#101845','fill-opacity':.55}},
   {id:'su',type:'fill',source:'ofm','source-layer':'water',paint:{'fill-color':'#040913'}},
   {id:'su-kenar',type:'line',source:'ofm','source-layer':'water',paint:{'line-color':'#2B3A78','line-width':['interpolate',['linear'],['zoom'],10,.4,17,1.4],'line-opacity':.9}},
   {id:'bina',type:'fill',source:'ofm','source-layer':'building',minzoom:14,paint:{'fill-color':'#151D4C','fill-opacity':['interpolate',['linear'],['zoom'],14,0,16,.9]}},
   yol(['minor','service','track'],'#222C64',.4,6,'y-kucuk'),
   yol(['tertiary','secondary'],'#31407F',.8,10,'y-orta'),
   yol(['primary'],'#3F4F99',1,13,'y-ana'),
   yol(['motorway','trunk'],'#4D5FB0',1.2,16,'y-otoyol'),
   /* Onemli yerler: ulasim, egitim, saglik, yesil alan, market.
      Kafe/restoran/ATM gibi binlerce kayit kasten disarida. */
   {id:'poi-nokta',type:'circle',source:'ofm','source-layer':'poi',minzoom:13.5,filter:ODAK_POI_FILTRE,
    paint:{'circle-radius':['interpolate',['linear'],['zoom'],14,2,17,3.6],'circle-color':ODAK_POI_RENK,'circle-stroke-color':'#0B1030','circle-stroke-width':1}},
   {id:'poi-ad',type:'symbol',source:'ofm','source-layer':'poi',minzoom:13.8,filter:ODAK_POI_FILTRE,
    layout:{'text-field':['get','name'],'text-font':['Noto Sans Regular'],'text-size':['interpolate',['linear'],['zoom'],14,9.5,17,11.5],
            'text-anchor':'top','text-offset':[0,.55],'text-max-width':8,'text-optional':true,'text-padding':4},
    paint:{'text-color':'#AAB3DA','text-halo-color':'#0B1030','text-halo-width':1.3}},
   {id:'sokak-ad',type:'symbol',source:'ofm','source-layer':'transportation_name',minzoom:13.5,
    filter:['!=',['get','class'],'ferry'],
    layout:{'text-field':['get','name'],'text-font':['Noto Sans Regular'],'symbol-placement':'line','text-size':['interpolate',['linear'],['zoom'],13.5,9.5,18,11.5],'text-letter-spacing':.06},
    paint:{'text-color':'#7E88B8','text-halo-color':'#0B1030','text-halo-width':1.2}},
   {id:'su-ad',type:'symbol',source:'ofm','source-layer':'water_name',
    layout:{'text-field':['get','name'],'text-font':['Noto Sans Italic'],'text-size':12,'text-letter-spacing':.14},
    paint:{'text-color':'#4C5890','text-halo-color':'#040913','text-halo-width':1}},
   {id:'yer',type:'symbol',source:'ofm','source-layer':'place',filter:['match',['get','class'],['suburb','neighbourhood','quarter','village','town','city'],true,false],
    layout:{'text-field':['get','name'],'text-font':['Noto Sans Bold'],'text-size':['interpolate',['linear'],['zoom'],11,10,16,14],'text-letter-spacing':.18,'text-transform':'uppercase'},
    paint:{'text-color':'#B9975B','text-halo-color':'#0B1030','text-halo-width':1.4}}
  ]};
};
var ODAK_IGNE='<svg class="odak-pin" viewBox="0 0 30 40" width="30" height="40" aria-hidden="true"><path d="M15 39C15 39 28 23.5 28 14A13 13 0 1 0 2 14c0 9.5 13 25 13 25z" fill="#B9975B" stroke="#fff" stroke-width="2"/><circle cx="15" cy="14" r="5" fill="#060B29"/></svg>';
/* Harita kütüphanesi 773 KB. Sayfa açılırken değil, harita ekranda
   görünmeye yaklaşınca indirilir. */
var ODAK_ML='https://cdnjs.cloudflare.com/ajax/libs/maplibre-gl/4.7.1/maplibre-gl.min';
var odakMlSoz=null;
function odakMlYukle(){
 if(odakMlSoz) return odakMlSoz;
 odakMlSoz=new Promise(function(tamam,hata){
  if(window.maplibregl){tamam();return;}
  var l=document.createElement('link'); l.rel='stylesheet'; l.href=ODAK_ML+'.css';
  document.head.appendChild(l);
  var s=document.createElement('script'); s.src=ODAK_ML+'.js'; s.async=true;
  s.onload=function(){tamam()}; s.onerror=function(){hata()};
  document.head.appendChild(s);
 });
 return odakMlSoz;
}
function odakHarita(h){
 if(h.dataset.kuruldu)return;
 var la=parseFloat(h.dataset.lat), ln=parseFloat(h.dataset.lng);
 if(isNaN(la)||isNaN(ln))return;
 h.dataset.kuruldu='1';
 odakMlYukle().then(function(){odakHaritaKur(h,la,ln)},function(){h.dataset.kuruldu=''});
}
function odakHaritaKur(h,la,ln){
 if(!window.maplibregl)return;
 var m=new maplibregl.Map({container:h,style:ODAK_HARITA_STIL(),center:[ln,la],
  zoom:parseFloat(h.dataset.zoom||'16'),scrollZoom:false,attributionControl:{compact:true}});
 m.addControl(new maplibregl.NavigationControl({showCompass:false}),'top-right');
 var sar=document.createElement('div'); sar.className='odak-isaret';
 sar.innerHTML=ODAK_IGNE+(h.dataset.ad?'<b>'+h.dataset.ad.replace(/[<>&]/g,'')+'</b>':'');
 if(h.dataset.link){sar.style.cursor='pointer'; sar.addEventListener('click',function(){window.open(h.dataset.link,'_blank','noopener')});}
 new maplibregl.Marker({element:sar,anchor:'bottom'}).setLngLat([ln,la]).addTo(m);
}
var haritalar=document.querySelectorAll('.odak-harita');
if(haritalar.length){
 if('IntersectionObserver' in window){
  var go=new IntersectionObserver(function(gs){gs.forEach(function(g){if(g.isIntersecting){odakHarita(g.target);go.unobserve(g.target);}})},{rootMargin:'250px'});
  haritalar.forEach(function(h){go.observe(h)});
 } else { window.addEventListener('load',function(){haritalar.forEach(odakHarita)}); }
}
})();
</script>
<?php wp_footer(); ?>
</body>
</html>
