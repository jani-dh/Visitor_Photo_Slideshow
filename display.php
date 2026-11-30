<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Moments Wall | Live Display</title><link rel="stylesheet" href="style.css"></head>
<body class="screen-page">
<div class="screen-top"><div class="screen-brand"><span class="brand-mark">M</span> moments<span class="brand-light">wall</span></div><div class="live"><i></i> LIVE PHOTO WALL</div></div>
<main class="screen-stage"><div id="empty" class="empty-state"><div class="empty-art">✦</div><p class="eyebrow">THE WALL IS READY</p><h1>Make a moment.<br><em>Put it up there.</em></h1><p>Scan the event QR code or visit the upload page to share a photo.</p></div>
<div id="slide" class="slide hidden"><img id="photo" alt="Community photo"><div class="slide-caption"><span id="person"></span><span class="slide-counter" id="counter"></span></div></div></main>
<div class="screen-footer"><span>SHARED MOMENTS, BIG SCREEN</span><span>Upload a photo to join the slideshow</span></div>
<script>
let slides=[], index=0, lastSignature='', duration=10000, activeDuration=0, timer=null;
const photo=document.getElementById('photo'), slide=document.getElementById('slide'), empty=document.getElementById('empty');
function render(){
 if(!slides.length){slide.classList.add('hidden');empty.classList.remove('hidden');return;}
 empty.classList.add('hidden');slide.classList.remove('hidden');
 const item=slides[index % slides.length];
 photo.classList.add('fade-out');
 setTimeout(()=>{photo.src=item.src;document.getElementById('person').textContent='A MOMENT BY '+item.name.toUpperCase();document.getElementById('counter').textContent=(index%slides.length+1)+' / '+slides.length;photo.onload=()=>photo.classList.remove('fade-out');},220);
}
async function refresh(){
 try{
  const response=await fetch('api_photos.php',{cache:'no-store'}); const data=await response.json();
  const signature=data.slides.map(x=>x.id).join(',');
  if(signature!==lastSignature){slides=data.slides;lastSignature=signature;if(index>=slides.length)index=0;render();}
  duration=(data.duration||10)*1000;
  if(duration!==activeDuration){if(timer)clearInterval(timer);activeDuration=duration;timer=setInterval(()=>{if(slides.length){index=(index+1)%slides.length;render();}},duration);}
 }catch(e){console.warn('Slideshow refresh failed',e);}
}
refresh();setInterval(refresh,5000);
</script></body></html>
