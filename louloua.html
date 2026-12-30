<!DOCTYPE html>
<html lang="fr"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Bonne année 2027 - Louloua</title>
<style>*{margin:0;padding:0}html,body{height:100%;overflow:hidden;background:#05061a}canvas{position:fixed;inset:0;width:100%;height:100%;touch-action:manipulation}
</style>
</head><body>
<canvas id="c" aria-label="Spectacle du Nouvel An 2027 de la part de Louloua"></canvas>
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
function scene(){
  fond('#24105a','#ff7e6b');etoiles(.45);
  rond(W*.8,H*.56,38,'#ffd97a');
  [[.6,'#8b4a9c',70,.4],[.72,'#5e2f7e',60,1],[.84,'#2e1650',45,2]].forEach(([h,col,amp,v])=>{const p=[[0,H]];for(let i=0;i<=W+12;i+=12){const u=(i+t*v)*.012;p.push([i,H*h+Math.sin(u)*amp*.6+Math.sin(u*2.7)*amp*.3])}p.push([W,H]);forme(col,p)});
  // montgolfière avec l'exploratrice
  const px=W*.5+Math.sin(t*.012)*W*.28,py=H*.53+Math.sin(t*.035)*14,r=Math.min(W*.14,56);
  x.strokeStyle='#fff';x.lineWidth=1.5;[-1,1].forEach(k=>{x.beginPath();x.moveTo(px+k*r*.7,py+r*.7);x.lineTo(px+k*r*.3,py+r*1.7);x.stroke()});
  ['#ff4f87','#ffd166','#2ec4b6','#ffd166','#ff4f87'].forEach((col,i)=>ovale(px,py,r*(1-i*.2),r*1.1,0,col));
  rond(px,py+r*1.5,r*.17,'#2b1530');ovale(px+r*.2+Math.sin(t*.1)*3,py+r*1.5,r*.16,r*.07,.4,'#2b1530');
  x.fillStyle='#a8642f';x.fillRect(px-r*.35,py+r*1.65,r*.7,r*.42);
  // boussole qui tourne
  const bx=46,by=H*.47;x.strokeStyle='#fff';x.lineWidth=3;x.beginPath();x.arc(bx,by,26,0,6.29);x.stroke();
  const n=Math.sin(t*.025)*2;forme('#ff4f87',[[bx+Math.cos(n)*22,by+Math.sin(n)*22],[bx-Math.sin(n)*6,by+Math.cos(n)*6],[bx+Math.sin(n)*6,by-Math.cos(n)*6]]);
  forme('#fff',[[bx-Math.cos(n)*22,by-Math.sin(n)*22],[bx-Math.sin(n)*6,by+Math.cos(n)*6],[bx+Math.sin(n)*6,by-Math.cos(n)*6]]);
  x.shadowBlur=12;x.shadowColor='#fff37a';points.slice(0,35).forEach(p=>rond(p.x*W+Math.sin(t*.03+p.a)*25,H*(.62+p.y*.36)+Math.cos(t*.04+p.a)*14,1+p.r*2,'#fff37a'));x.shadowBlur=0;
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
    texte('2027',H*.23,Math.max(1,Math.min(W*.28,150)*z*pulse),'#ffb000');
    x.globalAlpha=Math.max(0,z);
    texte('Belle aventure !',H*.23+Math.min(W*.18,100),Math.min(W*.09,46),'#ffd166');
    texte('De la part de Louloua',H*.23+Math.min(W*.18,100)+44,16,'#ffffff');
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
