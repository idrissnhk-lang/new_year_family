<!DOCTYPE html>
<html lang="fr"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Bonne année 2027 - Koulsoum</title>
<style>*{margin:0;padding:0}html,body{height:100%;overflow:hidden;background:#05061a}canvas{position:fixed;inset:0;width:100%;height:100%;touch-action:manipulation}
</style>
</head><body>
<canvas id="c" aria-label="Spectacle du Nouvel An 2027 de la part de Koulsoum"></canvas>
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
function fleur(px,py,r,a){for(let i=0;i<5;i++){const k=a+i*1.2566;ovale(px+Math.cos(k)*r*.8,py+Math.sin(k)*r*.8,r*.8,r*.5,k,'#ffb7d5')}rond(px,py,r*.35,'#ffe066')}
function scene(){
  fond('#5b2a86','#ff9a8b');
  x.shadowBlur=60;x.shadowColor='#ffe9a8';rond(W/2,H*.66,Math.min(W,H)*.17,'#ffe9a8');x.shadowBlur=0;
  vague(H*.66,'#2bb3c0',7,.04);
  const q=(t%200)/70; // dauphin qui saute
  if(q<1){const px=W*(.3+q*.45),py=H*.76-Math.sin(q*3.14)*H*.2,an=(q-.5)*2;ovale(px,py,34,11,an,'#d9f6ff');ovale(px-Math.cos(an)*36,py-Math.sin(an)*36,5,15,an,'#d9f6ff');ovale(px,py-10,6,12,an-.5,'#d9f6ff')}
  vague(H*.75,'#1784a8',11,.055);vague(H*.86,'#0e5a86',9,.07);
  x.strokeStyle='#4a2233';x.lineCap='round';
  [[14,0,.36,.2,.33,.42,.43],[7,.16,.35,.24,.27,.34,.29],[6,.25,.39,.3,.47,.36,.52]].forEach(([l,a,b,c,e,f,g])=>{x.lineWidth=l;x.beginPath();x.moveTo(W*a,H*b);x.quadraticCurveTo(W*c,H*e,W*f,H*g);x.stroke()});
  points.slice(0,34).forEach((p,i)=>fleur(W*p.x*.45,H*(.34+p.y*.16)+Math.sin(t*.04+p.a)*3,7+p.r*8,p.a));
  points.forEach(p=>ovale((p.x*W+t*(.6+p.r))%W,(p.y*H+t*(.5+p.r))%H,6,3.5,p.a+t*.05,'#ffc6de'));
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
    if(!calme&&(t===180||t%38===0))explosion(W*(.12+al()*.76),H*(.15+al()*.4));
    const z=calme?1:Math.min(1,(t-180)/40),pulse=1+Math.sin(t*.06)*.03;
    texte('2027',H*.23,Math.max(1,Math.min(W*.28,150)*z*pulse),'#ff4fa3');
    x.globalAlpha=Math.max(0,z);
    texte('Que la joie fleurisse !',H*.23+Math.min(W*.18,100),Math.min(W*.09,46),'#ffd166');
    texte('De la part de Koulsoum',H*.23+Math.min(W*.18,100)+44,16,'#ffffff');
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
