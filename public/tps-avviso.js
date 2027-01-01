// Avviso informativo (solo strumenti tecnici). Id e nome file neutri: le liste dei blocca-banner (es. EasyList Cookie,
// filtri integrati in Brave/Opera/Edge) nascondono gli elementi chiamati cookie-banner subito dopo il caricamento.
(()=>{ 'use strict';
const key='upk_cookie_notice_v1';
const banner=document.getElementById('upk-info');
if(!banner)return;
const closeButton=document.getElementById('upk-info-close');
const ack=document.getElementById('upk-info-ok');
let previous=null;
let saved=0;
try{saved=Number(window.localStorage.getItem(key))||0;}catch{}
banner.hidden=saved>0&&saved<=Date.now()&&Date.now()-saved<183*86400000;
function close(){try{window.localStorage.setItem(key,String(Date.now()));}catch{}banner.hidden=true;if(previous&&previous.isConnected)previous.focus();previous=null;}
function reopen(event){previous=event.currentTarget;banner.hidden=false;closeButton?.focus();}
closeButton?.addEventListener('click',close);
ack?.addEventListener('click',close);
document.querySelectorAll('#cookie-settings,[data-cookie-reopen]').forEach(button=>button.addEventListener('click',reopen));
banner.addEventListener('keydown',event=>{if(event.key==='Escape')close();});
})();
// Provenienza lead first-touch: se l'URL di atterraggio porta parametri UTM o ID
// campagna/inserzione (link sponsorizzati), li conserva nella sessione di
// navigazione (sessionStorage, nessuno strumento di profilazione) così il modulo
// contatti li allega alla richiesta anche se il visitatore cambia pagina prima
// di inviarla. La prima provenienza vince: non viene sovrascritta.
(()=>{ 'use strict';
const key='trs_lead_provenance_v1';
const fields=['utm_source','utm_medium','utm_campaign','utm_content','utm_term','campaign_id','adset_id','ad_id'];
try{
  if(window.sessionStorage.getItem(key))return;
  const qs=new URLSearchParams(window.location.search);
  const prov={};
  fields.forEach(f=>{const v=qs.get(f);if(v)prov[f]=v.slice(0,200);});
  if(!Object.keys(prov).length)return;
  prov.landing_page=window.location.pathname.slice(0,200);
  window.sessionStorage.setItem(key,JSON.stringify(prov));
}catch{}
})();

// Google Analytics 4 (facoltativo, si attiva dal pannello): /api/ga4.php risponde vuoto se è spento.
// Il consenso e il tag arrivano da lì; in staging e nelle anteprime non si carica.
(()=>{ 'use strict';
if(!document.getElementById('upk-info')||document.querySelector('.env-banner')||window.self!==window.top)return;
const s=document.createElement('script');s.src='/api/ga4.php';s.async=true;document.head.append(s);
})();
