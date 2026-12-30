<!DOCTYPE html>
<html lang="fr"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Bonne année 2027 - Houzefa</title>
<style>*{margin:0;padding:0}html,body{height:100%;overflow:hidden;background:#05061a}canvas{position:fixed;inset:0;width:100%;height:100%;touch-action:manipulation}
</style>
</head><body>
<canvas id="c" aria-label="Spectacle du Nouvel An 2027 de la part de Houzefa"></canvas>
<script>
const c=document.getElementById('c'),x=c.getContext('2d');
const calme=matchMedia('(prefers-reduced-motion: reduce)').matches;
const al=Math.random;
let W,H,t=0,univers=0,parts=[];
const points=Array.from({length:140},()=>({x:al(),y:al(),r:al(),a:al()*6.28}));
function taille(){const d=Math.min(devicePixelRatio||1,2);W=innerWidth;H=innerHeight;c.width=W*d;c.height=H*d;x.setTransform(d,0,0,d,0,0)}
function fond(a,b){const g=x.createLinearGradient(0,0,0,H);g.addColorStop(0,a);g.addColorStop(1,b);x.fillStyle=g;x.fillRect(0,0,W,H)}
function rond(px,py,r,col){x.fillStyle=col;x.beginPath();x.arc(px,py,Math.max(0,r),0,6.29);x.fill()}
function explosion(px,py){
  const h=al()*360;
  for(let i=0;i<110;i++){const a=al()*6.28,v=Math.sqrt(al())*6;parts.push({x:px,y:py,vx:Math.cos(a)*v,vy:Math.sin(a)*v,vie:1,h:h+al()*40})}
}

function forme(col,pts){x.fillStyle=col;x.beginPath();pts.forEach(p=>x.lineTo(p[0],p[1]));x.fill()}
function vague(y,col,amp,v){const p=[[0,H]];for(let i=0;i<=W+10;i+=10)p.push([i,y+Math.sin(i*.022+t*v)*amp]);p.push([W,H]);forme(col,p)}
function ovale(px,py,rx,ry,a,col){x.fillStyle=col;x.beginPath();x.ellipse(px,py,rx,ry,a,0,6.29);x.fill()}
function etoiles(h){points.forEach(p=>rond(p.x*W,p.y*H*h,p.r*1.5,`rgba(255,255,255,${.45+.45*Math.sin(t*.05+p.a)})`))}
function lanterne(px,py,r){x.shadowBlur=25;x.shadowColor='#ffb347';ovale(px,py,r*.75,r,0,'#ffb347');x.shadowBlur=0;ovale(px,py+r*.55,r*.3,r*.22,0,'#fff3b0')}
function scene(){
  fond('#071437','#3d6fa8');etoiles(.55);
  ['#4dffc3','#7aa8ff','#d17bff'].forEach((col,k)=>{x.globalAlpha=.22;x.strokeStyle=col;x.lineWidth=34;x.beginPath();for(let i=0;i<=W+15;i+=15)x.lineTo(i,H*(.3+k*.06)+Math.sin(i*.01+t*.02+k*2)*36);x.stroke()});x.globalAlpha=1;
  const s=H*.7;
  forme('#27477a',[[0,s],[W*.3,H*.44],[W*.65,s]]);forme('#1b335c',[[W*.3,s],[W*.74,H*.48],[W*1.15,s]]);
  forme('#eaf4ff',[[W*.23,s-(s-H*.44)*.77],[W*.3,H*.44],[W*.37,s-(s-H*.44)*.77],[W*.3,H*.52]]);
  vague(s,'#1f5c86',3,.02);
  for(let i=0;i<14;i++){const y=s+12+i*(H-s)/15;x.fillStyle='rgba(190,230,255,.35)';x.fillRect(W*.5+Math.sin(t*.03+i)*26-30+i*2,y,60-i*3,2)}
  points.slice(0,16).forEach((p,i)=>{const py=H-(p.y*H+t*(.45+p.r*.6))%(H*1.1);lanterne(p.x*W+Math.sin(t*.015+p.a)*24,py,7+p.r*10)});
  const q=(t%240)/50;
  if(q<1){x.strokeStyle=`rgba(255,255,255,${1-q})`;x.lineWidth=3;x.beginPath();x.moveTo(W*.1+q*W*.6,H*.08+q*H*.15);x.lineTo(W*.1+q*W*.6-60,H*.08+q*H*.15-22);x.stroke()}
}
function texte(s,y,px,col){
  x.font=`900 ${px}px system-ui,sans-serif`;x.textAlign='center';x.textBaseline='middle';
  x.shadowBlur=20;x.shadowColor=col;x.fillStyle='#fff';x.fillText(s,W/2,y,W-24);x.shadowBlur=0;
}
function boucle(){
  t++;
  scene();
  const reste=calme?0:3-Math.floor(t/60);
  if(reste>0){
    const q=(t%60)/60;
    texte(reste,H*.3,120-q*50,'#ffd166');
    x.strokeStyle='#fff';x.lineWidth=4;x.beginPath();x.arc(W/2,H*.3,82,-1.57,-1.57+q*6.28);x.stroke();
  }else{
    if(!calme&&(t===180||t%80===0))explosion(W*(.12+al()*.76),H*(.15+al()*.4));
    const z=calme?1:Math.min(1,(t-180)/40),pulse=1+Math.sin(t*.06)*.03;
    texte('2027',H*.23,Math.max(1,Math.min(W*.28,150)*z*pulse),'#4dd8ff');
    x.globalAlpha=Math.max(0,z);
    texte('Douce et paisible année !',H*.23+Math.min(W*.18,100),Math.min(W*.09,46),'#ffd166');
    texte('De la part de Houzefa',H*.23+Math.min(W*.18,100)+44,16,'#ffffff');
    x.globalAlpha=1;
  }
  x.globalCompositeOperation='lighter';
  parts=parts.filter(p=>p.vie>0);
  parts.forEach(p=>{
    x.strokeStyle=`hsla(${p.h},100%,65%,${Math.max(0,p.vie)})`;x.lineWidth=2.5;
    x.beginPath();x.moveTo(p.x,p.y);p.x+=p.vx;p.y+=p.vy;p.vx*=.96;p.vy=p.vy*.96+.05;p.vie-=.014;x.lineTo(p.x-p.vx*3,p.y-p.vy*3);x.stroke();
  });
  x.globalCompositeOperation='source-over';
  requestAnimationFrame(boucle);
}
c.addEventListener('pointerdown',e=>explosion(e.clientX,e.clientY));
addEventListener('resize',taille);taille();boucle();
</script></body></html>
